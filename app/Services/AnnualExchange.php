<?php

namespace App\Services;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Encryption\Encrypter;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use JsonException;

class AnnualExchange
{
    public function __construct(private StudentYearNumberService $numbers, private CertificateSnapshot $snapshots) {}

    private function cipher(): Encrypter
    {
        $key = base64_decode((string) config('registry.key'), true);
        if ($key === false || strlen($key) !== 32) {
            throw ValidationException::withMessages(['file' => 'يرجى ضبط مفتاح تبادل الملفات MIC_EXCHANGE_KEY.']);
        }

        return new Encrypter($key, 'AES-256-CBC');
    }

    public function local(int $year)
    {
        return DB::table('student_year_numbers as n')->join('students as s', 's.id', '=', 'n.student_id')
            ->where('n.year', $year)->orderBy('n.year_number')
            ->get(['n.year_number', 's.id as source_id', 's.fullname']);
    }

    public function pendingHistory(int $year): bool
    {
        // A fresh start leaves old, unnumbered enrollments outside the register.
        return DB::table('stucourse')->whereNull('deleted_at')->whereNull('enrollment_year')
            ->whereYear('created_at', $year)
            ->whereRaw("TRIM(year_number) NOT IN ('', '0')")
            ->exists();
    }

    public function checkHistory(int $year): void
    {
        if ($this->pendingHistory($year)) {
            throw ValidationException::withMessages(['file' => "توجد أرقام سنوية قديمة لسنة $year تحتاج إلى مراجعة قبل تبادل الملفات."]);
        }
    }

    public function export(int $year): string
    {
        $this->checkHistory($year);
        $data = DB::transaction(function () use ($year) {
            $details = $year >= CertificateSnapshot::FIRST_TRANSFER_YEAR ? $this->snapshots->capture($year) : [];
            $students = $this->local($year)->map(fn ($row) => [
                'id' => (int) $row->source_id, 'name' => trim((string) $row->fullname),
            ])->all();

            return ['version' => $details ? 2 : 1, 'branch' => 'B', 'year' => $year, 'students' => $students] + $details;
        });
        $this->validate($data);
        $file = $this->cipher()->encryptString(json_encode($data, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
        if (strlen($file) > 10 * 1024 * 1024) {
            throw ValidationException::withMessages(['file' => 'حجم الملف يتجاوز 10 ميغابايت.']);
        }

        return $file;
    }

    private function validate(array $data): void
    {
        $seen = [];
        foreach ($data['students'] as $row) {
            if (! is_array($row) || ! is_int($row['id'] ?? null) || $row['id'] < 1
                || isset($seen[$row['id']]) || ! is_string($row['name'] ?? null)
                || trim($row['name']) === '' || mb_strlen($row['name']) > 800) {
                throw ValidationException::withMessages(['file' => 'بيانات الطالب ناقصة أو رقم الطالب مكرر في الملف.']);
            }
            $seen[$row['id']] = true;
        }
    }

    public function read(string $file, int $year): array
    {
        $this->checkHistory($year);
        try {
            $data = json_decode($this->cipher()->decryptString($file), true, 8, JSON_THROW_ON_ERROR);
        } catch (DecryptException|JsonException $e) {
            throw ValidationException::withMessages(['file' => 'تعذر فتح الملف. تحقق من سلامته وتطابق المفتاح بين المبنيين.']);
        }
        // Both the original register-only files and the new course files exist for 2026.
        $versions = match (true) {
            $year < CertificateSnapshot::FIRST_TRANSFER_YEAR => [1],
            $year === CertificateSnapshot::FIRST_TRANSFER_YEAR => [1, 2],
            default => [2],
        };
        if (! in_array($data['version'] ?? null, $versions, true)
            || ($data['branch'] ?? null) !== 'B'
            || ($data['year'] ?? null) !== $year || ! is_array($data['students'] ?? null)
            || ! array_is_list($data['students'])) {
            throw ValidationException::withMessages(['file' => 'اختر ملف المبنى B المطابق للسنة المحددة.']);
        }
        $this->validate($data);

        return $data;
    }

    public function changes(int $year, array $students, bool $lock = false): array
    {
        $query = DB::table('annual_imports')->where('year', $year)->where('branch', 'B');
        $known = ($lock ? $query->lockForUpdate() : $query)->pluck('fullname', 'source_id');
        $new = $conflicts = [];
        foreach ($students as $student) {
            $id = $student['id'];
            if (! $known->has($id)) {
                $new[] = $student;
            } elseif ($known[$id] !== $student['name']) {
                $conflicts[] = $student + ['previous' => $known[$id]];
            }
        }

        return compact('new', 'conflicts') + ['total' => count($students)];
    }

    public function import(int $year, string $file, int $user, array $approvedChanges, array $approvedRemovals = []): int
    {
        $data = $this->read($file, $year);
        $students = $data['students'];

        return DB::transaction(function () use ($year, $file, $students, $user, $approvedChanges, $approvedRemovals, $data) {
            $last = $this->numbers->lockYear($year);
            $snapshot = $data['version'] === 2 ? $this->snapshots->inspect($data, true) : null;
            if (($snapshot['removed'] ?? []) != $approvedRemovals) {
                throw ValidationException::withMessages(['file' => 'تغيّرت التسجيلات المستبعدة. أعد معاينة الملف قبل التأكيد.']);
            }
            $changes = $this->changes($year, $students, true);
            if ($changes['conflicts'] !== $approvedChanges) {
                throw ValidationException::withMessages(['file' => 'تغيّرت الأسماء المسجلة. راجع الملف قبل الاستيراد.']);
            }
            foreach ($approvedChanges as $change) {
                DB::table('annual_imports')->where('year', $year)->where('branch', 'B')
                    ->where('source_id', $change['id'])->update(['fullname' => $change['name']]);
            }
            $added = count($changes['new']);
            $batch = DB::table('annual_import_batches')->insertGetId([
                'year' => $year, 'user_id' => $user, 'file_hash' => hash('sha256', $file),
                'total' => count($students), 'added' => $added, 'renamed' => count($approvedChanges),
                'created_at' => now(), 'updated_at' => now(),
            ]);
            foreach (array_chunk($changes['new'], 500) as $chunk) {
                $rows = [];
                foreach ($chunk as $student) {
                    $rows[] = [
                        'batch_id' => $batch, 'year' => $year, 'branch' => 'B',
                        'source_id' => $student['id'], 'fullname' => $student['name'],
                        'year_number' => ++$last,
                    ];
                }
                DB::table('annual_imports')->insert($rows);
            }
            $this->numbers->advance($year, $last);
            if ($snapshot) {
                $this->snapshots->apply($snapshot);
            }

            return $added;
        }, 3);
    }
}
