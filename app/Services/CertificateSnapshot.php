<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CertificateSnapshot
{
    public const FIRST_TRANSFER_YEAR = 2026;

    // Keep B's existing local certificate screens available during the 2026 trial.
    public const FIRST_YEAR = 2027;

    private const PERSON = ['firstname', 'fathername', 'lastname', 'national_number', 'mothername',
        'date_of_birth', 'birth_date', 'nationality', 'mobile'];

    private const COURSE = ['coursenumber', 'course_name', 'department_name', 'teacher_name',
        'days_of_course', 'start_date', 'end_date', 'start_hour', 'end_hour'];

    public static function lock(int $year): int
    {
        DB::table('certificate_sync')->insertOrIgnore(['year' => $year]);

        return (int) DB::table('certificate_sync')->where('year', $year)->lockForUpdate()->value('revision');
    }

    private function advance(int $year, int $revision): void
    {
        DB::table('certificate_sync')->where('year', $year)
            ->update(['revision' => $revision, 'updated_at' => now()]);
    }

    // Called inside one transaction on B. No B page, annual or certificate numbers travel.
    public function capture(int $year): array
    {
        $revision = self::lock($year) + 1;
        $roster = DB::table('stucourse as e')->where('e.enrollment_year', $year)
            ->whereNull('e.deleted_at');
        $people = DB::table('students as s')
            ->whereIn('s.id', (clone $roster)->select('e.student_id'))
            ->leftJoin('extra_student as x', fn ($join) => $join->on('x.student_id', '=', 's.id')->whereNull('x.deleted_at'))
            ->get(['s.id', 's.firstname', 's.fathername', 's.lastname', 's.national_number',
                'x.mothername', 'x.date_of_birth', 'x.birth_date', 'x.nationality', 'x.mobile']);
        $courses = DB::table('courses as c')
            ->whereIn('c.id', (clone $roster)->select('e.course_id'))
            ->join('subjects as subject', 'subject.id', '=', 'c.subject_id')
            ->leftJoin('departments as d', 'd.id', '=', DB::raw('COALESCE(c.department_id, c.dep_id)'))
            ->leftJoin('teachers as t', 't.id', '=', 'c.teacher_id')
            ->get(['c.id', 'c.coursenumber', 'subject.name as course_name', 'd.name as department_name',
                'c.days_of_course', 'c.start_date', 'c.end_date', 'c.start_hour', 'c.end_hour',
                't.name', 't.lastname', 'c.teacher_name']);
        foreach ($courses as $course) {
            $course->teacher_name = trim($course->name.' '.$course->lastname) ?: $course->teacher_name;
            unset($course->name, $course->lastname);
        }
        $enrollments = $roster->get(['e.id', 'e.student_id', 'e.course_id', 'e.serial_number', 'e.coursegrade']);
        // PDO settings can return the same numeric keys as strings on a different server.
        foreach ([$people, $courses, $enrollments] as $records) {
            foreach ($records as $record) {
                $record->id = (int) $record->id;
            }
        }
        foreach ($enrollments as $enrollment) {
            $enrollment->student_id = (int) $enrollment->student_id;
            $enrollment->course_id = (int) $enrollment->course_id;
        }
        $this->advance($year, $revision);

        return ['revision' => $revision, 'people' => $people, 'courses' => $courses, 'enrollments' => $enrollments];
    }

    private function reject(string $message = 'بيانات الدورات غير صالحة. أعد تصدير الملف من المبنى B.'): never
    {
        throw ValidationException::withMessages(['file' => $message]);
    }

    private function indexRows(mixed $rows, array $fields): array
    {
        if (! is_array($rows) || ! array_is_list($rows)) {
            $this->reject();
        }
        $index = [];
        foreach ($rows as $row) {
            $id = $row['id'] ?? null;
            if (! is_int($id) || $id < 1 || isset($index[$id]) || ! empty(array_diff($fields, array_keys($row)))) {
                $this->reject();
            }
            foreach ($fields as $field) {
                $value = $row[$field];
                if ($value !== null && ! is_string($value) && ! is_int($value)) {
                    $this->reject();
                }
                $index[$id][$field] = $value;
            }
        }

        return $index;
    }

    public function inspect(array $data, bool $lock = false): array
    {
        $year = $data['year'];
        $revision = $data['revision'] ?? null;
        if ($year < self::FIRST_TRANSFER_YEAR || ! is_int($revision) || $revision < 1) {
            $this->reject();
        }
        if ($lock) {
            self::lock(0);
        }
        $previous = $lock ? self::lock($year) :
            (int) DB::table('certificate_sync')->where('year', $year)->value('revision');
        if ($revision <= $previous) {
            $this->reject('تم استيراد هذا الإصدار أو إصدار أحدث. صدّر ملفاً جديداً من المبنى B.');
        }

        $people = $this->indexRows($data['people'] ?? null, self::PERSON);
        $courses = $this->indexRows($data['courses'] ?? null, self::COURSE);
        $rows = $this->indexRows($data['enrollments'] ?? null, ['student_id', 'course_id', 'serial_number', 'coursegrade']);
        $registered = array_fill_keys(array_column($data['students'], 'id'), true);
        if (array_diff_key($people, $registered)) {
            $this->reject('هناك تسجيلات دون رقم سنوي محلي. راجع سجل السنة في المبنى B.');
        }
        foreach ($rows as $row) {
            if (! is_int($row['student_id']) || ! is_int($row['course_id'])
                || ! isset($people[$row['student_id']], $courses[$row['course_id']])) {
                $this->reject();
            }
        }
        foreach (array_chunk(array_keys($rows), 500) as $ids) {
            if (DB::table('branch_enrollments as e')
                ->join('branch_courses as c', 'c.id', '=', 'e.branch_course_id')
                ->whereIn('e.source_id', $ids)->where('c.year', '!=', $year)->exists()) {
                $this->reject('رقم تسجيل الدورة مستخدم في سنة أخرى. راجع سجلات المبنى B.');
            }
        }

        $old = DB::table('branch_enrollments as e')
            ->join('branch_courses as c', 'c.id', '=', 'e.branch_course_id')
            ->join('annual_imports as a', 'a.id', '=', 'e.annual_import_id')
            ->where('c.year', $year)
            ->get(['e.source_id', 'e.active', 'a.source_id as student_id', 'c.source_id as course_id',
                'a.fullname', 'c.course_name', 'c.page_number', 'e.certificate_number']);
        $removed = [];
        foreach ($old as $item) {
            $row = $rows[$item->source_id] ?? null;
            if ($row && ($row['student_id'] != $item->student_id || $row['course_id'] != $item->course_id)) {
                $this->reject('تغيّر ارتباط سجل سابق بالطالب أو الدورة. راجع بيانات المبنى B.');
            }
            if (! $row && $item->active) {
                $removed[] = $item;
            }
        }

        return compact('year', 'revision', 'people', 'courses', 'rows', 'removed');
    }

    public function apply(array $snapshot): void
    {
        $year = $snapshot['year'];
        $imports = DB::table('annual_imports')->where('branch', 'B')->where('year', $year)->pluck('id', 'source_id');
        $people = $courses = $enrollments = [];
        foreach ($snapshot['people'] as $id => $person) {
            $people[] = ['annual_import_id' => $imports[$id]] + $person;
        }
        foreach ($snapshot['courses'] as $id => $course) {
            $courses[] = ['year' => $year, 'source_id' => $id] + $course;
        }
        foreach (array_chunk($people, 300) as $chunk) {
            DB::table('branch_students')->upsert($chunk, ['annual_import_id'], self::PERSON);
        }
        foreach (array_chunk($courses, 300) as $chunk) {
            DB::table('branch_courses')->upsert($chunk, ['year', 'source_id'], self::COURSE);
        }
        $courseIds = DB::table('branch_courses')->where('year', $year)->pluck('id', 'source_id');
        foreach (array_chunk(array_column($snapshot['removed'], 'source_id'), 500) as $ids) {
            DB::table('branch_enrollments')->whereIn('source_id', $ids)->update(['active' => false]);
        }
        foreach ($snapshot['rows'] as $id => $row) {
            $enrollments[] = [
                'source_id' => $id, 'annual_import_id' => $imports[$row['student_id']],
                'branch_course_id' => $courseIds[$row['course_id']], 'active' => true,
                'serial_number' => $row['serial_number'], 'coursegrade' => $row['coursegrade'],
            ];
        }
        foreach (array_chunk($enrollments, 500) as $chunk) {
            DB::table('branch_enrollments')->upsert($chunk, ['source_id'], ['serial_number', 'coursegrade', 'active']);
        }
        $this->advance($year, $snapshot['revision']);
    }
}
