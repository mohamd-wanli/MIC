<?php

namespace App\Services;

use App\Models\Stucourse;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;

class BranchCertificates
{
    public static function allowed(): bool
    {
        return config('registry.branch') === 'A' && Gate::allows('central-certificates');
    }

    public static function query(): Builder
    {
        abort_unless(self::allowed(), 403);

        return DB::table('branch_enrollments as e')
            ->join('branch_courses as c', 'c.id', '=', 'e.branch_course_id')
            ->join('branch_students as p', 'p.annual_import_id', '=', 'e.annual_import_id')
            ->join('annual_imports as a', 'a.id', '=', 'e.annual_import_id')
            ->where('e.active', true)->where('a.branch', 'B')
            ->select([
                'p.*', 'a.source_id as student_id', 'a.fullname', 'a.year_number',
                'a.year as enrollment_year', 'a.branch', 'e.id as enrollment_id',
                'e.serial_number', 'e.coursegrade', 'e.certificate_number', 'e.input_date', 'e.group_number',
                'c.id as course_id', 'c.page_number', 'c.coursenumber', 'c.course_name',
                'c.course_name as subject_name', 'c.department_name', 'c.teacher_name',
                'c.teacher_name as teacherfull', 'c.teacher_name as teacherName',
                'c.start_date', 'c.end_date', 'c.start_date as course_start_date',
                'c.end_date as course_end_date', 'c.days_of_course', 'c.start_hour', 'c.end_hour',
                DB::raw('NULL as notes'),
            ]);
    }

    public static function group(int $number): Collection
    {
        $rows = DB::table('certificatestudent')
            ->where('certificatestudent.group_number', $number)
            ->join('students as s', 'certificatestudent.student_id', '=', 's.id')
            ->leftJoin('extra_student as x', 'x.student_id', '=', 's.id')
            ->join('stucourse', fn ($join) => Stucourse::joinCertificateGroup($join))
            ->whereNull('stucourse.deleted_at')
            ->join('courses as c', 'stucourse.course_id', '=', 'c.id')
            ->join('subjects as subject', 'c.subject_id', '=', 'subject.id')
            ->leftJoin('teachers as t', 't.id', '=', 'c.teacher_id')
            ->get([
                's.fullname', 's.fathername', 's.national_number', 'x.mothername', 'x.date_of_birth',
                'x.nationality', Schema::hasColumn('extra_student', 'notes') ? 'x.notes' : DB::raw('NULL as notes'),
                'certificatestudent.group_number', 'subject.name as subject_name', 'subject.name as course_name',
                'c.start_date', 'c.end_date', 'c.teacher_name', 't.name', 't.lastname',
                'stucourse.certificate_number', 'stucourse.page_number',
            ]);
        foreach ($rows as $row) {
            $row->teacherName = trim($row->name.' '.$row->lastname) ?: $row->teacher_name;
        }
        if (self::allowed()) {
            $rows = $rows->concat(self::query()->where('e.group_number', $number)->get());
        }

        return $rows->sortBy('fullname')->values();
    }

    // One page identifies one course across both buildings. Excel can also include earlier pages.
    public static function report(Request $request, bool $cumulative = false): Collection
    {
        $request->validate([
            'page_number' => 'required|integer|min:1|max:2147483647',
            'start_at' => 'nullable|date', 'end_at' => 'nullable|date',
            'teacher_name' => 'nullable|string|max:255',
        ]);
        $page = $request->integer('page_number');
        $operator = $cumulative ? '<=' : '=';
        $local = DB::table('stucourse as e')
            ->join('students as s', 's.id', '=', 'e.student_id')
            ->leftJoin('extra_student as x', 'x.student_id', '=', 's.id')
            ->join('courses as c', 'c.id', '=', 'e.course_id')
            ->join('subjects as subject', 'subject.id', '=', 'c.subject_id')
            ->leftJoin('teachers as t', 't.id', '=', 'c.teacher_id')
            ->leftJoin('departments as d', 'd.id', '=', 'c.department_id')
            ->whereNull('e.deleted_at')->where('e.page_number', $operator, $page)
            ->select([
                's.id as student_id', 's.fullname', 's.firstname', 's.lastname', 's.fathername',
                's.national_number', 'x.mothername', 'x.date_of_birth', 'x.birth_date',
                'x.nationality', 'x.mobile', 'e.page_number', 'e.year_number', 'e.enrollment_year',
                'e.course_id', 'subject.name as course_name', 'c.coursenumber', 'c.days_of_course',
                'c.start_date', 'c.end_date', 'c.start_hour', 'c.end_hour', 'c.teacher_name',
                'd.name as department_name', 't.name as teacher_first', 't.lastname as teacher_last',
            ]);
        if (config('registry.branch') === 'B') {
            $local->where(fn ($q) => $q->whereNull('e.enrollment_year')
                ->orWhere('e.enrollment_year', '<', CertificateSnapshot::FIRST_YEAR));
        }
        $queries = [$local];
        if (self::allowed()) {
            $queries[] = self::query()->where('c.page_number', $operator, $page);
        }
        $rows = collect();
        foreach ($queries as $index => $query) {
            if ($request->filled('start_at')) {
                $query->where('c.start_date', '>=', $request->start_at);
            }
            if ($request->filled('end_at')) {
                $query->where('c.end_date', '<=', $request->end_at);
            }
            if ($request->filled('teacher_name')) {
                $name = '%'.$request->teacher_name.'%';
                $query->where(function ($q) use ($name, $index) {
                    $q->where('c.teacher_name', 'like', $name);
                    if ($index === 0) {
                        $q->orWhere('t.name', 'like', $name)->orWhere('t.lastname', 'like', $name);
                    }
                });
            }
            foreach ($query->get() as $row) {
                if ($index === 0) {
                    $row->teacherfull = trim($row->teacher_first.' '.$row->teacher_last) ?: $row->teacher_name;
                    $row->branch = config('registry.branch');
                }
                $rows->push($row);
            }
        }

        return $rows->sortBy(fn ($row) => [(int) $row->page_number, (int) $row->year_number, $row->student_id])->values();
    }
}
