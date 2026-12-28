<?php

namespace App\Console\Commands;

use App\Services\StudentYearNumberService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ReconcileAnnualNumbers extends Command
{
    protected $signature = 'mic:reconcile {year} {--apply}';
    protected $description = 'Preview or restore annual history from local enrollment dates';

    public function handle(StudentYearNumberService $numbers): int
    {
        $year = (int) $this->argument('year');
        if ($year < 1900 || $year > now()->year) {
            $this->error('Invalid enrollment year.');
            return self::FAILURE;
        }

        try {
            DB::transaction(function () use ($numbers, $year) {
                $apply = $this->option('apply');
                $last = $apply ? $numbers->lockYear($year) :
                    (int) DB::table('year_number_counters')->where('year', $year)->value('last_number');
                $known = DB::table('student_year_numbers')->where('year', $year)
                    ->pluck('year_number', 'student_id')->all();
                $used = array_flip($known);
                foreach (DB::table('annual_imports')->where('year', $year)->pluck('year_number') as $n) {
                    $used[$n] = 'B';
                }
                $last = max($last, max(array_keys($used) ?: [0]));
                $rows = DB::table('stucourse')->whereNull('deleted_at')
                    ->where(fn ($q) => $q->where('enrollment_year', $year)
                        ->orWhere(fn ($q) => $q->whereNull('enrollment_year')->whereYear('created_at', $year)))
                    ->orderBy('id')->get(['id', 'student_id', 'year_number', 'enrollment_year']);

                $assigned = $known;
                foreach ($rows as $row) {
                    $raw = trim((string) $row->year_number);
                    if ($raw === '' || $raw === '0') {
                        continue;
                    }
                    $n = (int) $raw;
                    $id = $row->student_id;
                    if (!ctype_digit($raw) || $n < 1 || $n > 4294967295
                        || (isset($used[$n]) && $used[$n] != $id)
                        || (isset($assigned[$id]) && (int) $assigned[$id] !== $n)) {
                        throw new RuntimeException("Conflicting number at stucourse.id={$row->id}. Review before importing.");
                    }
                    $used[$n] = $id;
                    $assigned[$id] = $n;
                    $last = max($last, $n);
                }

                $missing = 0;
                foreach ($rows as $row) {
                    $id = $row->student_id;
                    if (!isset($assigned[$id])) {
                        $assigned[$id] = ++$last;
                        $missing++;
                    }
                    if ($apply && (!$row->enrollment_year || !$row->year_number)) {
                        DB::table('stucourse')->where('id', $row->id)->update([
                            'enrollment_year' => $year, 'year_number' => $assigned[$id],
                        ]);
                    }
                }
                $new = array_diff_key($assigned, $known);
                if ($apply) {
                    foreach ($new as $id => $n) {
                        DB::table('student_year_numbers')->insert([
                            'year' => $year, 'student_id' => $id, 'year_number' => $n,
                            'created_at' => now(), 'updated_at' => now(),
                        ]);
                    }
                    $numbers->advance($year, $last);
                }
                $this->info(($apply ? 'Applied' : 'Preview').' | registry additions: '.count($new)
                    ." | newly allocated: $missing | last: $last");
            });
        } catch (RuntimeException $e) {
            $this->error($e->getMessage());
            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
