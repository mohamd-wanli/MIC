<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Teacher;
use App\Models\Subject;
use App\Models\Department;
use App\Models\Payment;
use App\Models\Stucourse;
use App\Models\Student;
use App\Services\BranchCertificates;
use App\Services\CertificateSnapshot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class CourseController extends Controller
{

public function index(Request $request)
{
    $departments = Department::all();
    $subjects = Subject::all();
    $teachers = Teacher::all();


    $stucourse = DB::table('stucourse')
        ->select('course_id', DB::raw('MIN(page_number) as page_number'))
        ->groupBy('course_id');


    $query = Course::leftJoinSub($stucourse, 'stucourse', function ($join) {
        $join->on('courses.id', '=', 'stucourse.course_id');
    })
    ->select('courses.*', 'stucourse.page_number');

    // Filter by course number (from courses table)
    if ($request->filled('course_number')) {
        $query->where('courses.coursenumber', 'like', '%' . $request->course_number . '%');
    }

    // Filter by subject name (join subjects table)
    if ($request->filled('course_name')) {
        $query->join('subjects', 'courses.subject_id', '=', 'subjects.id')
              ->where('subjects.name', 'like', '%' . $request->course_name . '%');

    }


    $courses = $query->orderBy('courses.created_at', 'desc')->paginate(25);

    // For AJAX requests, return JSON with rendered partials
    if ($request->ajax()) {
        return response()->json([
            'table_body' => view('course.partials.table_body', compact('courses', 'departments', 'subjects', 'teachers'))->render(),
            'pagination' => view('course.partials.pagination', compact('courses'))->render(),
        ]);
    }

    return view('course.show_courses', compact('courses', 'departments', 'subjects', 'teachers'));
}


    public function create(){
        $departments = Department::get();
        $subjects = Subject::get();
         $teachers = Teacher::all();
        return view('course.create_course', ['subjects' => $subjects, 'departments' => $departments,'teachers' => $teachers]);}


        public function store(Request $request){

            $request->validate([
                'startdate' => ['required'],
                'enddate' => ['required'],
                'starthour' => ['required'],
                'endhour' => ['required'],
                'price' => ['required'],
                'coursedays' => ['required'],
                'numsession' => ['nullable'],
                'subjectcourse' => ['required'],
                'department_id' => ['nullable'], // السماح بإرسال department_id للمسؤول فقط
                'coursenumber' => ['nullable'],
                'note' => ['nullable'],
                'teacher_id' => ['nullable', 'exists:teachers,id'],
            ]);

            $user = Auth::user();

            // ✅ تحديد القسم بناءً على دور المستخدم
            $dep_id = $user->department_id ?? $request->department_id;

            if (!$dep_id) {
                return redirect()->back()->with('error', 'يجب تحديد القسم');
            }

            // ✅ استرجاع المادة للتحقق من صحتها
            $subject = Subject::find($request->subjectcourse);

            if (!$subject) {
                return redirect()->back()->with('error', 'المادة غير موجودة');
            }
          $exists=Course::where('coursenumber',$request->coursenumber)
          ->where('subject_id',$subject->id)->exists();
          if($exists){
            return redirect()->back()->with('error', 'رقم الدورة موجود مسبقاً لنفس المادة');
          }


            // ✅ إنشاء الدورة مع إزالة تاريخ البداية والنهاية وربط القسم بالمادة فقط
            Course::create([
                'dep_id' => $dep_id,
                'subject_id' => $subject->id,
                'start_date' =>  $request->startdate,
                'end_date' =>  $request->enddate,
              'teacher_id'   => $request->teacher_id,
              'teacher_name' => $request->teacher_id ? Teacher::find($request->teacher_id)->name : null,
                'subject_name' => $subject->name,
                'price' => $request->price,
                'start_hour' => $request->starthour,
                'end_hour' => $request->endhour,
                'num_of_session' => $request->numsession,
                'coursenumber' => $request->coursenumber,
                'days_of_course' => implode(",", $request->coursedays),
                'department_id' => $dep_id,
                'note' => $request->note,

            ]);

            return redirect()->route('showcourses')->with('success', 'تم إضافة الدورة بنجاح');
        }

 public function gradesReport(Request $request)
{
        $students = [];
    $courseQuery = Course::with(['subject', 'students' => function ($query) {
        $query->orderBy('students.fullname', 'asc');
    }]);

    if ($request->filled('course_number')) {
        $courseQuery->where('coursenumber', $request->input('course_number'));
    }

    if ($request->filled('course_name')) {
        $courseQuery->whereHas('subject', function ($subjectQuery) use ($request) {
            $subjectQuery->where('subjects.name', $request->input('course_name'));
        });
    }

    $course = $courseQuery->first();

    if ($course !== null) {
        $students = Student::whereHas('courses', function ($query) use ($course) {
            $query->where('course_id', $course->id);
        })->get();
    }


    abort_if(!$course, 404, 'لم يتم العثور على الدورة');

    return view('report.course_grade', compact('course'));
}


public function getSubjects(int $departmentId){
        $user = Auth::user();

        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        if ($user->department_id == null) {
            $subjects = Subject::where('department_id', $departmentId)->get();
        } else {
            $subjects = Subject::where('department_id', $user->department_id)->get();
        }

        return response()->json(['subjects' => $subjects]);}


public function getTeachers($subjectId){
        $user = Auth::user();

        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $teachers = Teacher::whereHas('subjects', function ($query) use ($subjectId) {
            $query->where('subject_id', $subjectId);
        })->get();

        return response()->json(['teachers' => $teachers]);}

public function show(Request $request)
{
    $course = Course::with(['students' => function ($query) {
        $query->withPivot('coursegrade', 'page_number', 'serial_number', 'year_number', 'printed_at','enrollment_year');
    }])->find($request->id);

    // If you want to handle 404 if not found:
    // abort_if(!$course, 404);

    $subjects = Subject::all();
    $teachers = Teacher::all();

    return view('course.show_course', compact('course', 'subjects', 'teachers'));
}
public function saveAllCourseGrades(Request $request)
    {
    $request->validate([
        'grades' => 'required|array',
        'course_id' => 'required|exists:courses,id'
    ]);

    foreach ($request->grades as $studentId => $grade) {
        DB::table('stucourse')
            ->where('student_id', $studentId)
            ->where('course_id', $request->course_id)
            ->update(['coursegrade' => $grade]);
    }

    return response()->json(['success' => true]);
    }

    public function assignPageNumbers(Request $request)
    {
        $request->validate([
            'course_id' => 'required|integer|min:1',
            'page_number' => 'required|integer|min:1|max:2147483647',
            'branch' => 'sometimes|in:A,B',
        ]);
        $remote = $request->input('branch') === 'B';
        abort_if($remote && !BranchCertificates::allowed(), 403);
        $id = $request->integer('course_id');
        $page = $request->integer('page_number');

        return DB::transaction(function () use ($remote, $id, $page) {
            CertificateSnapshot::lock(0);
            $local = DB::table('stucourse')->where('page_number', $page);
            $imported = DB::table('branch_courses')->where('page_number', $page);
            if ($remote) {
                $imported->where('id', '!=', $id);
            } else {
                Course::lockForUpdate()->findOrFail($id);
                $local->where('course_id', '!=', $id);
            }
            if ($local->exists() || $imported->exists()) {
                return back()->with('error', 'رقم الصفحة مستخدم لدورة أخرى في أحد المبنيين.');
            }

            if ($remote) {
                $course = DB::table('branch_courses')->where('id', $id);
                abort_unless($course->lockForUpdate()->first(), 404);
                $course->update(['page_number' => $page]);
            } else {
                $rows = DB::table('stucourse')->where('course_id', $id)->whereNull('deleted_at');
                if (!$rows->exists()) {
                    return back()->with('error', 'لا يوجد طلاب مسجلون في الدورة.');
                }
                abort_if(config('registry.branch') === 'B' &&
                    (clone $rows)->where('enrollment_year', '>=', CertificateSnapshot::FIRST_YEAR)->exists(), 403);
                $rows->update(['page_number' => $page]);
                session(['selected_courses' => array_values(array_diff(session('selected_courses', []), [$id]))]);
            }

            return back()->with('success', "تم حفظ رقم الصفحة $page.");
        }, 3);
    }

public function edit($id)
    {
    $course = Course::findOrFail($id);
    $user = Auth::user();

    // جلب الأقسام فقط للمشرف
    $departments = $user->department_id === null ? Department::all() : null;

    // جلب المواد حسب القسم
    $subjects = Subject::where('department_id', $course->department_id)->get();

    // جلب المدرسين المرتبطين بالمادة الحالية
    $teachers = Teacher::whereHas('subjects', function ($query) use ($course) {
        $query->where('name', $course->subject_name);
    })->get();
       $teachers    = Teacher::all();
 $subjects    = Subject::orderBy('name')->get();

    return view('course.editcourse', compact('course', 'departments', 'subjects', 'teachers'));
   }
 public function update(Request $request, int $id)

     {


    $user = Auth::user();
    $course = Course::findOrFail($id);

    // Department: Admin can change it, others keep their own
    $departmentId = $user->department_id === null ? $request->department_id : $course->department_id;

    $request->validate([
        'startdate'     => ['required'],
        'enddate'       => ['required'],
        'starthour'     => ['required'],
        'endhour'       => ['required'],
        'price'         => ['required'],
        'coursedays'    => ['required'],
        'numsession'    => ['required'],
        'subjectcourse' => ['required', 'exists:subjects,id'],
        'teacher_id'    => ['nullable', 'exists:teachers,id'],
        'coursenumber'  => ['nullable'],
        'note'          => ['nullable'],
    ]);

    $subject = Subject::find($request->subjectcourse);

    $exists = Course::where('coursenumber', $request->coursenumber)
        ->where('subject_id', $subject->id)
        ->where('id', '!=', $course->id)
        ->exists();

    if ($exists) {
        return redirect()->back()->with('error', 'رقم الدورة موجود مسبقاً لنفس المادة');
    }


    $teacherName = null;
    if ($request->filled('teacher_id')) {
        $teacher = \App\Models\Teacher::find($request->teacher_id);
        if ($teacher) {
            $teacherName = trim($teacher->name . ' ' . $teacher->lastname);
        }
    }

    $course->update([
        'department_id'   => $departmentId,
        'subject_id'      => $request->subjectcourse,
        'subject_name'    => $subject->name,
        'price'           => $request->price,
        'start_date'      => $request->startdate,
        'end_date'        => $request->enddate,
        'start_hour'      => $request->starthour,
        'end_hour'        => $request->endhour,
        'num_of_session'  => $request->numsession,
        'coursenumber'    => $request->coursenumber,
        'note'            => $request->note,
        'days_of_course'  => is_array($request->coursedays) ? implode(",", $request->coursedays) : $request->coursedays,
        'teacher_id'      => $request->teacher_id,
        'teacher_name'    => $teacherName,
    ]);

    return redirect()->route('showcourses')->with('success', 'تم تعديل الدورة بنجاح');
}



public function Course_active(Request $request)
{
    $selectedCourses = $request->input('course_ids'); // استلام قائمة الدورات المختارة

    if ($selectedCourses) {
        // حفظ الدورات المختارة في الجلسة
        session(['selected_courses' => $selectedCourses]);
    } else {
        // إذا لم يتم إرسال بيانات جديدة، استخدم القيم المخزنة في الجلسة
        $selectedCourses = session('selected_courses', []);
    }

    // جلب فقط الدورات التي تم اختيارها
    $courses = Course::with(['students'])->whereIn('id', $selectedCourses)->get();
    // $courseses = DB::select('from * stucourse where course_id = ' . $courses->id);
    // return $courseses;
    $subjects = Subject::all();
    $teachers = Teacher::all();

    return view('course.active', compact('courses', 'subjects', 'teachers'));
}

public function Course_cancele()
    {
        $students = DB::table('certificatestudent')
            ->join('students', 'certificatestudent.student_id', '=', 'students.id')
            ->join('extra_student', 'extra_student.student_id', '=', 'students.id')
            ->join('stucourse', fn ($join) => Stucourse::joinCertificateGroup($join))
            ->select(
                'students.id',
                'certificatestudent.group_number',
                'students.fullname',
                'students.fathername',
                'extra_student.mothername',
                'extra_student.date_of_birth',
                'extra_student.nationality',
                'stucourse.year_number'
            )
            ->get();
        return view('course.ended', compact('students'));
    }

// public function Course_complete()
//     {
//         $page = DB::table('courses')
//         ->leftJoin('stucourse', 'courses.id', '=', 'stucourse.course_id')
//         ->select('stucourse.page_number')
//         ->distinct() // جلب رقم الصفحة
//         ->get();
//         $course = Course::all();
//         $subjects = Subject::all();
//         $teachers = Teacher::all();

//         return view('course.completed', ['courses' => $course, 'subjects' => $subjects, 'teachers' => $teachers , 'pages' => $page]);
//     }

public function Course_complete(Request $request)
{
    // Start with courses that have at least one student with a page_number
    $query = Course::whereHas('students', function ($q) {
        $q->whereNotNull('stucourse.page_number');
    });

    // Filter by course number
    if ($request->filled('course_number')) {
        $query->where('coursenumber', 'like', '%' . $request->course_number . '%');
    }

    // Filter by subject name (join subjects table)
    if ($request->filled('course_name')) {
        $query->join('subjects', 'courses.subject_id', '=', 'subjects.id')
              ->where('subjects.name', 'like', '%' . $request->course_name . '%')
              ->select('courses.*'); // avoid duplicate columns from join
    }

    // Optional: get distinct page numbers for a dropdown (if you want)
    $pages = DB::table('stucourse')
        ->select('page_number')
        ->distinct()
        ->whereNotNull('page_number')
        ->get();

    // Paginate and preserve query parameters
    $courses = $query->paginate(15)->appends($request->all());

    $subjects = Subject::all();
    $teachers = Teacher::all();

    return view('course.completed', compact('courses', 'subjects', 'teachers', 'pages'));
}

public function searchStudents(Request $request)
    {
        $request->validate([
            'page_number' => 'nullable|integer|min:1|max:2147483647',
            'year' => 'nullable|integer|between:1900,9999',
        ]);
        $pageNumber = $request->input('page_number');
        $year = $request->input('year'); // إضافة البحث بالسنة

        $students = DB::table('stucourse')
            ->join('students', 'stucourse.student_id', '=', 'students.id')
            ->leftJoin('extra_student', 'extra_student.student_id', '=', 'students.id')
            ->leftJoin('courses', 'stucourse.course_id', '=', 'courses.id')
            ->leftJoin('certificatestudent', fn ($join) => Stucourse::joinCertificateGroup($join))
            ->leftJoin('subjects', 'courses.subject_id', '=', 'subjects.id')
            ->leftJoin('certificate_requests', function ($join) {
                $join->on('stucourse.student_id', '=', 'certificate_requests.student_id')
                     ->on('stucourse.course_id', '=', 'certificate_requests.course_id');
            }) // التحقق من وجود الطالب في طلبات الشهادة
            ->whereNull('stucourse.deleted_at')
            ->whereNotNull('stucourse.page_number')
            ->where('stucourse.page_number', $pageNumber);

        // إضافة فلترة حسب السنة إذا تم تحديدها
        if ($year) {
            $students->whereYear('courses.end_date', $year);
        }

        $students = $students->select(
            'stucourse.id as enrollment_id',
            'students.id',
            'students.fullname',
            'students.fathername',
            'extra_student.mothername',
            'extra_student.date_of_birth',
            'extra_student.nationality',
            'stucourse.page_number',
            'stucourse.year_number',
            'stucourse.certificate_number',
            'stucourse.input_date',
            'certificatestudent.group_number',
           'subjects.name as course_name',
            'courses.start_date as course_start_date',
            'courses.end_date as course_end_date',
            DB::raw('CASE WHEN certificate_requests.id IS NOT NULL THEN "✅" ELSE "❌" END as request_status')
        )->get();

        // جلب السنوات المتاحة لعرضها في القائمة المنسدلة
        $yearExpression = DB::getDriverName() === 'sqlite'
            ? "strftime('%Y', end_date) as year" : 'YEAR(end_date) as year';
        $availableYears = DB::table('courses')->selectRaw($yearExpression)->distinct()->pluck('year');

        $remote = false;
        if (BranchCertificates::allowed()) {
            $availableYears = $availableYears->merge(DB::table('branch_courses')
                ->selectRaw($yearExpression)
                ->distinct()->pluck('year'))->filter()->unique()->sortDesc();
            if ($pageNumber && DB::table('branch_courses')->where('page_number', $pageNumber)->exists()) {
                $remote = true;
                $students = BranchCertificates::query()->where('c.page_number', $pageNumber)
                    ->when($year, fn ($q) => $q->whereYear('c.end_date', $year))
                    ->orderBy('a.year_number')->get();
            }
        }

        return view('course.students', compact('students', 'pageNumber', 'availableYears', 'year', 'remote'));
    }

    public function saveCertificateData(Request $request)
    {
        $data = $request->validate([
            'page_number' => 'required|integer|min:1|max:2147483647',
            'branch' => 'sometimes|in:A,B',
            'certificate_number' => 'required|array',
            'certificate_number.*' => 'nullable|integer|min:1|max:2147483647',
            'group_number' => 'required|array',
            'group_number.*' => 'nullable|integer|min:1|max:2147483647',
            'input_date' => 'required|array',
            'input_date.*' => 'nullable|integer|min:0|max:2147483647',
        ]);
        $ids = array_keys($data['certificate_number']);
        if (array_keys($data['group_number']) !== $ids || array_keys($data['input_date']) !== $ids
            || collect($ids)->contains(fn ($id) => !is_int($id) || $id < 1)) {
            return back()->with('error', 'بيانات التسجيل غير مكتملة. أعد تحميل الصفحة.');
        }

        $remote = $request->input('branch') === 'B';
        abort_if($remote && !BranchCertificates::allowed(), 403);
        DB::transaction(function () use ($data, $ids, $remote) {
            CertificateSnapshot::lock(0);
            $query = $remote
                ? DB::table('branch_enrollments')->where('active', true)
                    ->whereIn('branch_course_id', DB::table('branch_courses')->select('id')
                        ->where('page_number', $data['page_number']))
                : DB::table('stucourse')->whereNull('deleted_at')->where('page_number', $data['page_number']);
            $enrollments = $query->whereIn('id', $ids)->orderBy('id')->lockForUpdate()->get();
            abort_if(config('registry.branch') === 'B' &&
                $enrollments->contains(fn ($row) => $row->enrollment_year >= CertificateSnapshot::FIRST_YEAR), 403);
            if ($enrollments->count() !== count($ids)) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'page_number' => 'تغيّرت تسجيلات هذه الصفحة. أعد تحميلها قبل الحفظ.',
                ]);
            }

            // Count the final state, excluding the rows this form replaces.
            $usage = array_count_values(array_map('intval', array_filter($data['certificate_number'])));
            ksort($usage);
            foreach ($usage as $number => $count) {
                $local = DB::table('stucourse')->where('certificate_number', $number)->whereNull('deleted_at');
                $imported = DB::table('branch_enrollments')->where('certificate_number', $number);
                ($remote ? $imported : $local)->whereNotIn('id', $ids);
                if ($local->count() + $imported->count() + $count > 26) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'certificate_number' => "لا يمكن استخدام رقم الشهادة ($number) لأكثر من 26 طالباً.",
                    ]);
                }
            }

            foreach ($enrollments as $row) {
                $id = $row->id;
                $number = $data['certificate_number'][$id];
                if ($remote) {
                    DB::table('branch_enrollments')->where('id', $id)->update([
                        'certificate_number' => $number,
                        'input_date' => $data['input_date'][$id],
                        'group_number' => $data['group_number'][$id],
                    ]);
                    continue;
                }
                DB::table('stucourse')->where('id', $id)->update([
                    'certificate_number' => $number,
                    'input_date' => $data['input_date'][$id],
                ]);

                if ($number !== null) {
                    DB::table('certificate_requests')->where('student_id', $row->student_id)
                        ->where('course_id', $row->course_id)->delete();
                }

                $group = $data['group_number'][$id];
                $membership = DB::table('certificatestudent')->where('student_id', $row->student_id);
                if ($group !== null || (clone $membership)->whereNull('enrollment_id')->exists()) {
                    DB::table('certificatestudent')->updateOrInsert(
                        ['enrollment_id' => $id],
                        ['student_id' => $row->student_id, 'group_number' => $group]
                    );
                } else {
                    $membership->where('enrollment_id', $id)->delete();
                }
            }
        }, 3);

        return back()->with('success', 'تم حفظ البيانات بنجاح.');
    }

public function showAssignGroupForm()
    {
        $students = DB::table('certificatestudent')
            ->join('students', 'certificatestudent.student_id', '=', 'students.id')
            ->join('extra_student', 'extra_student.student_id', '=', 'students.id')
            ->select('students.id', 'students.fullname',  'students.fathername', 'extra_student.mothername', 'extra_student.date_of_birth', 'extra_student.nationality', 'certificatestudent.group_number')
            ->whereNull('certificatestudent.group_number')
            ->get();

        $currentGroupNumber = DB::table('certificatestudent')->max('group_number') + 1;

        return view('course.group', compact('students', 'currentGroupNumber'));
    }

public function showGroupReport(Request $request)
    {
        $groupNumber = $request->input('group_number');

        if (!$groupNumber) {
            return view('course.report')->with('error', 'يرجى إدخال رقم المجموعة.');
        }

        $request->validate(['group_number' => 'required|integer|min:1']);
        $students = BranchCertificates::group((int) $groupNumber);

        return view('course.report', compact('students', 'groupNumber'));
    }

    public function removeFromGroup(Request $request, $studentId)
    {
        $query = DB::table('stucourse')->where('student_id', $studentId)->whereNull('deleted_at');
        if ($request->filled('enrollment_id')) {
            $query->where('id', $request->integer('enrollment_id'));
        }
        $ids = $query->limit(2)->pluck('id');
        if ($ids->count() !== 1) {
            return back()->with('error', 'حدد تسجيل الدورة المطلوب لإزالة المجموعة.');
        }

        DB::table('certificatestudent')->updateOrInsert(
            ['enrollment_id' => $ids->first()],
            ['student_id' => $studentId, 'group_number' => null]
        );

        return redirect()->back()->with('success', 'تم حذف الطالب من المجموعة بنجاح.');
    }

public function searchPage(Request $request, $courseId)
    {
        $certificateNumber = $request->input('certificate_number');
        $results = collect();

        if ($certificateNumber) {
            $query = DB::table('stucourse')
                ->where('certificate_number', $certificateNumber)
                ->join('students', 'stucourse.student_id', '=', 'students.id')
                ->join('courses', 'stucourse.course_id', '=', 'courses.id')
                ->select(
                    'students.fullname',
                    'students.fathername',
                    'courses.subject_id',
                    'courses.start_date',
                    'courses.end_date',
                    'stucourse.certificate_number',
                    'stucourse.page_number'
                );

            if ($courseId != 0) {
                $query->where('courses.id', $courseId);
            }

            $results = $query->whereNull('stucourse.deleted_at')->get();
            if ($courseId == 0 && BranchCertificates::allowed()) {
                $results = $results->concat(BranchCertificates::query()
                    ->where('e.certificate_number', $certificateNumber)->get());
            }
        }

        return view('course.search_certificate', compact('results', 'certificateNumber', 'courseId'));
    }

public function searchByName(Request $request)
    {
        $studentName = $request->input('student_name');
        $results = collect(); // إنشاء مجموعة فارغة حتى لا تظهر نتائج تلقائيًا

        if ($studentName) { // البحث فقط إذا تم إدخال اسم الطالب
            $results = Student::where(fn ($q) => $q->where('students.fullname', 'like', "%{$studentName}%")
                    ->orWhere('students.fathername', 'like', "%{$studentName}%"))
                ->whereNull('stucourse.deleted_at')
                ->join('stucourse', 'students.id', '=', 'stucourse.student_id')
                ->join('courses', 'stucourse.course_id', '=', 'courses.id')
                ->select('students.*', 'stucourse.certificate_number', 'stucourse.page_number', 'courses.subject_id', 'courses.start_date', 'courses.end_date')
                ->get();
        }

        if ($studentName && BranchCertificates::allowed()) {
            $matches = BranchCertificates::query()->where(fn ($q) =>
                $q->where('a.fullname', 'like', "%{$studentName}%")->orWhere('p.fathername', 'like', "%{$studentName}%"));
            $results = $results->toBase()->concat($matches->get());
        }

        return view('course.searchByName', compact('results', 'studentName'));
    }

    public function checkStudentsBeforeDelete($id)
    {
        // التحقق مما إذا كان هناك طلاب مسجلين في الدورة
        $studentCount = DB::table('stucourse')->where('course_id', $id)->count();

        if ($studentCount > 0) {
            return response()->json(['status' => 'error', 'message' => 'لا يمكن حذف الدورة، يوجد طلاب مسجلون بها!']);
        }

        return response()->json(['status' => 'success']);
    }

  public function deleteCourse($id)
{
    $course = Course::find($id);
    if (!$course) {
        return response()->json(['status' => 'error', 'message' => 'الدورة غير موجودة.']);
    }


    $hasStudents = DB::table('stucourse')->where('course_id', $id)->exists();


    $hasPageNumber = DB::table('stucourse')
                        ->where('course_id', $id)
                        ->whereNotNull('page_number')
                        ->exists();

    if ($hasStudents || $hasPageNumber) {
        return response()->json([
            'status' => 'error',
            'message' => 'لا يمكن حذف الدورة: يوجد طلاب مسجلون أو تم إدخال رقم صفحة لها.'
        ]);
    }

    $course->delete();

    return response()->json([
        'status' => 'success',
        'message' => 'تم حذف الدورة بنجاح.'
    ]);
}

public function homeIndex()
{
    $totalStudents = Student::count();
    $totalCourses  = Course::count();
    $totalTeachers = Teacher::count();
    $totalSubjects = Subject::count();
    $totalPayments = Payment::sum('payment_value');

    $recentStudents = Student::orderBy('created_at', 'desc')->take(5)->get();
    $recentPayments = Payment::with('student')->orderBy('created_at', 'desc')->take(5)->get();

    return view('home', compact(
        'totalStudents',
        'totalCourses',
        'totalTeachers',
        'totalSubjects',
        'totalPayments',
        'recentStudents',
        'recentPayments'
    ));
}
}
