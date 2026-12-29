<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\Course;
use App\Models\Extrastudent;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Invoice;
use App\Models\Studenticdl;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use App\Services\StudentYearNumberService;
class StudentController extends Controller
{


public function index(Request $request)
{
    $query = Student::query();
    $search = trim((string) $request->input('search', ''));

    if ($search !== '') {
        $this->applyStudentSearch($query, $search);
    }

    $studentId = $query->orderBy('id', 'desc')->value('id');

    if ($studentId) {
        return $this->show((string) $studentId);
    }

    if ($search !== '') {
        $latestId = Student::orderBy('id', 'desc')->value('id');
        if ($latestId) {
            return redirect()->route('student.show', $latestId)
                ->with('error', 'لم يتم العثور على طالب مطابق لـ "' . $search . '"');
        }

        return $this->create()->with('error', 'لم يتم العثور على طالب مطابق لـ "' . $search . '"');
    }

    return $this->create();
}

private function applyStudentSearch(Builder $query, string $term): Builder
{
    return $query->where(function (Builder $searchQuery) use ($term) {
        if (is_numeric($term)) {
            $searchQuery->orWhere('id', (int) $term);
        }

        $searchQuery->orWhere('fullname', 'like', "%{$term}%")
            ->orWhere('firstname', 'like', "%{$term}%")
            ->orWhere('fathername', 'like', "%{$term}%")
            ->orWhere('lastname', 'like', "%{$term}%")
            ->orWhere('national_number', 'like', "%{$term}%");

        $nameParts = preg_split('/\s+/', $term, 2);
        if (count($nameParts) === 2) {
            $searchQuery->orWhere(function (Builder $nameQuery) use ($nameParts) {
                $nameQuery->where('firstname', 'like', "%{$nameParts[0]}%")
                    ->where('lastname', 'like', "%{$nameParts[1]}%");
            });
        }
    });
}

public function search(Request $request)
{
    $term = trim((string) ($request->input('q') ?? $request->input('search') ?? ''));

    if ($term === '') {
        return response()->json(['students' => []]);
    }

    $query = Student::with('Extrastudent');
    $this->applyStudentSearch($query, $term);

    $results = $query
        ->orderBy('id', 'desc')
        ->limit(15)
        ->get()
        ->map(function ($s) {
            return [
                'id'              => $s->id,
                'fullname'        => $s->fullname,
                'national_number' => $s->national_number,
                'mobile'          => $s->Extrastudent?->mobile,
                'url'             => route('student.show', $s->id),
            ];
        });

    return response()->json(['students' => $results]);
}


public function updateCourseGrade(Request $request, int $studentId, int $courseId)
{
    try {
        $student = Student::findOrFail($studentId);
        $course  = $student->courses()->where('course_id', $courseId)->first();

        if ($course) {
            $course->pivot->coursegrade = $request->coursegrade;
            $course->pivot->save();

            return redirect()->back()->with('success', 'تم حفظ التقدير بنجاح!');
        }

        return redirect()->back()->with('error', 'لم يتم العثور على الدورة!');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'حدث خطأ أثناء حفظ التقدير!');
    }
}

    public function create()
{
    // Create empty models for the view
    $student = new Student();
    $extra = new Extrastudent();

    // Pass them to the same profile view
    return view('student.profile', [
        'students'   => $student,
        'data'       => collect([$extra]), // to match the loop in the view
        'isCreating' => true,              // flag to indicate creation mode
    ]);
}
public function printProfile(int $id)
{
    $student = Student::with(['Extrastudent', 'courses', 'payments'])
        ->findOrFail($id);

    return view('student.print_profile', compact('student'));
}


    public function profilePdf(int $studentId,int  $courseId)
    {
        $student = Student::with([
            'Extrastudent',
            'courses' => function ($q) use ($courseId) {
                $q->where('courses.id', $courseId);
            }
        ])->findOrFail($studentId);

        $course = $student->courses->firstOrFail();
          // Mark as printed (update the pivot)
      $student->courses()->updateExistingPivot($courseId, [
        'printed_at' => now()
      ]);



        $html = view('student.profile-pdf', compact('student','course'))->render();

        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4-L',
            'tempDir' => storage_path('app/temp'),
            'default_font' => 'dejavusans',
        ]);

        $mpdf->WriteHTML($html);

        return $mpdf->Output('student-profile.pdf', 'I');
    }


    public function store(Request $request)
    {

    $request->validate([
        // Personal info (required)
        'firstname'       => 'required|string|max:255',
        'fathername'      => 'required|string|max:255',
        'lastname'        => 'required|string|max:255',
        'fullname'        => 'nullable|string|max:255',
        'national_number' => 'nullable|string|max:20',
        // Extra info (optional)
        'mothername'               => 'nullable|string|max:255',
        'date_of_birth'            => 'nullable|string',
        'nationality'              => 'nullable|string|max:255',
        'telephone'                => 'nullable|string|max:20',
        'mobile'                   => 'nullable|string|max:20',
        'cultural_level'           => 'nullable|string|max:255',
        'gender'                   => 'nullable|in:ذكر,أنثى',
        'engish_firstname'         => 'nullable|string|max:255',
        'english_lastname'         => 'nullable|string|max:255',
        'engish_fathername'        => 'nullable|string|max:255',
        'address'                  => 'nullable|string|max:500',
        'print_date'               => 'nullable|date',
        'notes'                    => 'nullable|string',
         'birth_date' => 'nullable|date',
    ]);
    // Create Student
    $student = Student::create([
        'firstname'       => $request->firstname,
        'fathername'      => $request->fathername,
        'lastname'        => $request->lastname,
        'fullname'        => $request->firstname . ' ' . $request->fathername . ' ' . $request->lastname,
        'national_number' => $request->national_number,
        'department_id'   => $request->user()?->department_id,
    ]);
    // Create Extrastudent
     Extrastudent::create([
        'student_id'               => $student->id,
        'engish_firstname'         => $request->engish_firstname,
        'engish_fathername'        => $request->engish_fathername,
        'english_lastname'         => $request->english_lastname,
        'gender'                   => $request->gender,
        'date_of_birth'            => $request->date_of_birth,
        'email'                    => $request->email,
        'telephone'                => $request->telephone,
        'mobile'                   => $request->mobile,
        'address'                  => $request->address,
        'nationality'              => $request->nationality,
        'mothername'               => $request->mothername,
        'print_date'               => $request->print_date,
        'cultural_level'           => $request->cultural_level,
        'notes'                    => $request->notes,
        'birth_date'               => $request->birth_date,
    ]);
    return redirect()
    ->route('student.show', $student->id)
    ->with('success', 'تم إضافة الطالب بنجاح. يمكنك الآن إضافة الدورات والمدفوعات من نفس الصفحة.');
   }


    public function store2(Request $request)
    {
        $datatoinsert['arabic_firstname'] = $request->arabic_firstname;
        $datatoinsert['arabic_lastname'] = $request->arabic_lastname;
        $datatoinsert['national_number'] = $request->national_number;
        $datatoinsert['created_at'] = date("Y-m-d H:i:s");
        $datatoinsert['updated_at'] = date("Y-m-d H:i:s");
        DB::table('students')->insert($datatoinsert);
        return redirect()->route('showstudents');
    }


    public function show(string $id)
    {
      $students = Student::with([
    'courses.subject',

    'courses' => function ($query) {
        $query->withPivot(
            'coursegrade',
            'page_number',
            'serial_number',
            'year_number',
            'certificate_number',
            'enrollment_year',
            'printed_at'
        );
    },

    'payments.course.subject',
    'payments.surrenderedTo',
    'invoices',
    'Extrastudent',
    'sessions',

])->findOrFail($id);
        $data = collect([
            $students->Extrastudent ?? new Extrastudent(['student_id' => $students->id]),
        ]);
        $exam = Studenticdl::where('student_id', $id)->get();

        $prevStudentId  = Student::where('id', '<', $students->id)->max('id');
        $nextStudentId  = Student::where('id', '>', $students->id)->min('id');
        $firstStudentId = Student::min('id');
        $lastStudentId  = Student::max('id');
        $totalStudents  = Student::count();

        return view('student.profile', compact(
            'students',
            'exam',
            'data',
            'prevStudentId',
            'nextStudentId',
            'firstStudentId',
            'lastStudentId',
            'totalStudents'
        ));
    }

    public function show2(Request $request)
    {
        $students = Student::where('id', $request->id)->first();
        return view('student.show_student', ['students' => $students]);
    }






    public function destroy(Request $request, int $student)
    {
        try {
            $error = DB::transaction(function () use ($request, $student) {
                $record = Student::lockForUpdate()->findOrFail($student);
                // Check all departments, including records that would cascade on deletion.
                $links = [
                    'stucourse' => 'دورة',
                    'invoices' => 'فاتورة',
                    'payments' => 'دفعة مالية',
                    'certificate_requests' => 'طلب شهادة',
                    'certificatestudent' => 'مجموعة شهادات',
                    'sessions_number' => 'جلسة امتحانية',
                    'session_student' => 'مشاركة في امتحان',
                    'students_marks' => 'علامة امتحان',
                    'student_icdl' => 'بيانات ICDL',
                ];
                foreach ($links as $table => $label) {
                    $column = $table === 'invoices' ? 'Student_id' : 'student_id';
                    if (DB::table($table)->where($column, $student)->exists()) {
                        return "لا يمكن حذف الطالب لوجود سجل مرتبط به: $label.";
                    }
                }

                $numbers = DB::table('student_year_numbers')->where('student_id', $student);
                if ($numbers->exists()) {
                    if (!$request->user()->hasRole('Admin') || !$request->boolean('remove_test_history')) {
                        return 'للطالب سجل سنوي. يمكن للمدير فقط تأكيد حذف السجل السنوي لطالب تجريبي.';
                    }
                    // Never rewind the shared counter or reuse an issued number.
                    $numbers->delete();
                }
                if (!$record->delete()) {
                    throw new \RuntimeException('Student deletion canceled.');
                }
                return null;
            }, 3);
        } catch (\Illuminate\Database\QueryException $e) {
            report($e);
            return back()->with('error', 'تعذر حذف الطالب في قاعدة البيانات. راجع سجل الأخطاء لمعرفة السبب.');
        }

        return $error ? back()->with('error', $error)
            : redirect()->route('student.index')->with('success', 'تم حذف الطالب بنجاح.');
    }

    public function update_status(Request $request, string $id)
    {


        $datatoupdate['firstname'] = $request->firstname;
        $datatoupdate['fathername'] = $request->fathername;
        $datatoupdate['lastname'] = $request->lastname;
        $datatoupdate['fullname'] = $request->firstname . " " . $request->fathername . " " . $request->lastname;
        $datatoupdate['national_number'] = $request->national_number;
        $datatoupdate['Nscn'] = $request->Nscn;
        $datatoupdate['Lscn'] = $request->Lscn;
        $datatoupdate2['engish_firstname'] = $request->engish_firstname;
        $datatoupdate2['engish_fathername'] = $request->engish_fathername;
        $datatoupdate2['english_lastname'] = $request->english_lastname;
        $datatoupdate2['gender'] = $request->gender;
        $datatoupdate2['date_of_birth'] = $request->date_of_birth;
        $datatoupdate2['email'] = $request->email;
        $datatoupdate2['telephone'] = $request->telephone;
        $datatoupdate2['mobile'] = $request->mobile;
        $datatoupdate2['address'] = $request->address;
        $datatoupdate2['nationality'] = $request->nationality;
        $datatoupdate2['mothername'] = $request->mothername;
        $datatoupdate2['cultural_level'] = $request->cultural_level;
        $datatoupdate2['print_date'] = !empty($request->print_date) ? $request->print_date : null;
        $datatoupdate2['notes'] = $request->notes;
        $datatoupdate2['birth_date'] = !empty($request->birth_date) ? $request->birth_date : null;


        Student::where('id', $id)->update($datatoupdate);
        Extrastudent::updateOrCreate(['student_id' => $id], $datatoupdate2);
        return back()->with('success', 'تم حفظ بيانات الطالب بنجاح.');
    }



public function addtocourse(
    Request $request,
    StudentYearNumberService $yearNumbers
) {
    $courseId = (int) $request->input('course_id');
    $studentId = (int) $request->input('id');

    $course = Course::find($courseId);

    if (!$course) {
        return response()->json([
            'error' => 'الدورة غير موجودة.'
        ], 404);
    }

    $student = Student::find($studentId);

    if (!$student) {
        return response()->json([
            'error' => 'الطالب غير موجود.'
        ], 404);
    }

    /*
     * Perform the enrollment and yearly-number
     * allocation in the same transaction.
     */
    $assignment = DB::transaction(function () use (
        $student,
        $courseId,
        $request,
        $yearNumbers
    ) {

        /*
         * Lock the course row.
         * This also helps protect course serial numbering
         * when multiple people register students together.
         */
        Course::whereKey($courseId)
            ->lockForUpdate()
            ->firstOrFail();

        /*
         * Check whether the student is already
         * registered in this course.
         */
        $alreadyRegistered = DB::table('stucourse')
            ->where('student_id', $student->id)
            ->where('course_id', $courseId)
            ->exists();

        if ($alreadyRegistered) {
            return [
                'error' => 'الطالب مسجل بالفعل في هذه الدورة.'
            ];
        }

        /*
         * Preserve your existing page-number restriction.
         */
        $hasPageNumber = DB::table('stucourse')
            ->where('course_id', $courseId)
            ->whereNotNull('page_number')
            ->where('page_number', '!=', 0)
            ->exists();

        if ($hasPageNumber) {
            return [
                'error' => 'لا يمكن تسجيل الطالب في هذه الدورة لأنها تحتوي على رقم صفحة.'
            ];
        }

        /*
         * Get the next serial number for this course.
         */
        $lastSerial = DB::table('stucourse')
            ->where('course_id', $courseId)
            ->max('serial_number') ?? 0;

        $nextSerial = (int) $lastSerial + 1;

        /*
         * Determine the current year using
         * the Laravel application timezone.
         */
        $enrollmentYear = (int) now()->year;

        /*
         * Get the student's yearly number.
         *
         * Existing number: reuse it.
         * New year: generate a new number.
         */
        $yearNumber = $yearNumbers->getOrCreate(
            $student->id,
            $enrollmentYear
        );

        /*
         * Attach the student to the course.
         */
        $student->courses()->attach($courseId, [

            'serial_number'   => $nextSerial,

            'year_number'     => $yearNumber,

            'enrollment_year' => $enrollmentYear,

            'sale'            => $request->input('sale', 0),

        ]);

        return [
            'serial_number'   => $nextSerial,
            'year_number'     => $yearNumber,
            'enrollment_year' => $enrollmentYear,
        ];
    });

    /*
     * Handle errors returned from the transaction.
     */
    if (isset($assignment['error'])) {
        return response()->json([
            'error' => $assignment['error']
        ], 400);
    }

    $course->load('students');

    return response()->json([
        'success' => 'تم تسجيل الطالب في الدورة بنجاح.',
        'course' => $course,

        'serial_number' => $assignment['serial_number'],

        'year_number' => $assignment['year_number'],

        'enrollment_year' => $assignment['enrollment_year'],
    ]);
}



    public function studentcourses(Request $request)
    {
        $student_id = $request->id;
        $stcourse = Student::with('courses')->find($student_id);
        return $stcourse;

    }

      public function deleteStudentFromCourse(Request $request, $studentId, $courseId)
    {
        try {

            $record = DB::table('stucourse')
                ->where('student_id', $studentId)
                ->where('course_id', $courseId);

            if (!$record->exists()) {
                return back()->with('error','الطالب غير مسجل في هذه الدورة');
            }

            $hasInvoices = DB::table('invoices')
                ->where('Student_id', $studentId)
                ->where('course_id', $courseId)
                ->exists();

            if ($hasInvoices) {

                $note = $request->input('note');

                if (!$note) {
                    return back()->with('error','يجب إدخال ملاحظة قبل الحذف');
                }

                DB::table('invoices')
                    ->where('course_id', $courseId)
                    ->update(['note' => $note]);
            }

            $record->delete();

            return back()->with('success','تم حذف الطالب من الدورة بنجاح');

        } catch (\Exception $e) {

            return back()->with('error','حدث خطأ أثناء الحذف');
        }
    }





    public function getInvoices($student_id, $course_id)
{
    $invoices = Invoice::where('Student_id', $student_id)
                        ->where('course_id', $course_id)
                        ->get();

    return response()->json($invoices);
}


public function getCoursesByNumber($courseNumber)
{
    // جلب المواد المرتبطة بالدورة
    $courses = Course::with('subject')->where('coursenumber', $courseNumber)->get();

    // التأكد من وجود المواد
    if ($courses->isEmpty()) {
        return response()->json(['courses' => []]);
    }

    return response()->json(['courses' => $courses]);
}

// في Controller

// في Controller

public function transferStudent(Request $request, $studentId)
{
    try {
        $student = Student::findOrFail($studentId);
        $currentCourse = Course::findOrFail($request->current_course_id);

        // البحث عن الدورة الجديدة
        $newCourse = Course::where('coursenumber', $request->new_course_number)
                           ->where('subject_name', $request->new_course_name)
                           ->first();

        if (!$newCourse) {
            // لا يتم إلغاء تسجيل الطالب من الدورة الحالية إذا لم توجد الدورة الجديدة
            return response()->json(['error' => 'الدورة التي أدخلتها غير موجودة. الطالب يبقى في الدورة الحالية.'], 404);
        }

        DB::transaction(function () use ($student, $currentCourse, $newCourse) {
            $original = DB::table('stucourse')->where('student_id', $student->id)
                ->where('course_id', $currentCourse->id)->lockForUpdate()->firstOrFail();
            $year = (int) ($original->enrollment_year
                ?? \Illuminate\Support\Carbon::parse($original->created_at)->year);
            $yearNumber = app(StudentYearNumberService::class)->getOrCreate($student->id, $year);

            $student->courses()->detach($currentCourse->id);
            $student->courses()->attach($newCourse->id, [
                'sale' => 0,
                'year_number' => $yearNumber,
                'enrollment_year' => $year,
            ]);
        });

        // نقل الفاتورة المرتبطة بالطالب إلى الدورة الجديدة إذا كانت موجودة
        $invoice = $student->invoices()->where('course_id', $currentCourse->id)->first();

        if ($invoice) {
            // تحديث الدورة في الفاتورة لتتبع الدورة الجديدة
            $invoice->update(['course_id' => $newCourse->id]);
        }

        return response()->json([
            'message' => 'تم نقل الطالب بنجاح!',
            'course' => $newCourse
        ]);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
}


}
