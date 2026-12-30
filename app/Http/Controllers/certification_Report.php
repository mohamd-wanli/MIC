<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CertificateRequest;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CertificationExport;
use App\Services\BranchCertificates;

class certification_Report extends Controller
{
    public function index()
    {
        return view('report.certification_report', ['courseInfo' => null]);
    }

    public function Search_certification(Request $request)
    {
        $students = BranchCertificates::report($request);
        $courseInfo = $students->first();
        $page_number = $request->integer('page_number');
        foreach ($students as $student) {
            try {
                $student->certificate_eligible = $student->birth_date && \Carbon\Carbon::parse($student->birth_date)->age >= 15;
            } catch (\Exception $e) {
                $student->certificate_eligible = false;
            }
        }

        return view('report.certification_report', compact('students', 'courseInfo', 'page_number'));
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(
            new CertificationExport(BranchCertificates::report($request, true)),
            'certification_report.xlsx'
        );
    }




   public function requestCertificate(Request $request)
{

    $course = Course::where('coursenumber', $request->course_id)->first();

    if (!$course) {
        return redirect()->back()->with('error', 'الدورة غير موجودة.');
    }

  $existingRequest = CertificateRequest::where('student_id', $request->student_id)
        ->where('course_id', $course->id)
        ->first();

    if ($existingRequest) {
        return redirect()->back()->with('error', 'تم تقديم طلب لهذا الطالب مسبقًا.');
    }

    CertificateRequest::create([
        'student_id' => $request->student_id,
        'course_id'  => $course->id,
    ]);

    return redirect()->back()->with('success', 'تم تقديم طلب الشهادة بنجاح.');
}

public function certificateRequests(){
    $requests = CertificateRequest::with(['student', 'course.subject'])->get();
    return view('report.certificate_requests', compact('requests'));}

}
