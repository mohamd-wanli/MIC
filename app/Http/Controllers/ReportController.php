<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;
use App\Models\Invoice;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CertificationExport;
use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;
 use Carbon\Carbon;
  use Mpdf\Mpdf;



class ReportController extends Controller
{
    public function printStudents(Request $request)
    {
            $students = [];
    $courseQuery = Course::with('subject')->with(['students' => function ($query) {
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


        return view('report.print_students', compact('students','course'));
    }



public function financialReport(Request $request)
{
    // 1. Find the course using the correct search (course_number + course_name via subject)
    $courseQuery = Course::with('subject');

    if ($request->filled('course_number')) {
        $courseQuery->where('coursenumber', $request->input('course_number'));
    }

    if ($request->filled('course_name')) {
        $courseQuery->whereHas('subject', function ($subjectQuery) use ($request) {
            $subjectQuery->where('subjects.name', $request->input('course_name'));
        });
    }

    $course = $courseQuery->first();

    // 2. If no course matches, return an empty report (no payments to show)
    if ($course === null) {
        return view('report.financial_report', [
            'studentSummaries' => [],
            'courseInfo'       => null,
            'totalExpected'    => 0,
            'totalPaidOverall' => 0,
            'totalRemaining'   => 0,
        ]);
    }

    // 3. Get students enrolled in that course
    $studentIds = Student::whereHas('courses', function ($query) use ($course) {
        $query->where('course_id', $course->id);
    })->pluck('id');

    // 4. Fetch payments for those students, for THIS course only
    $payments = Payment::with(['student', 'course'])
        ->whereIn('student_id', $studentIds)
        ->where('course_id', $course->id)
        ->orderBy(DB::table('students')->select('fullname')
            ->whereColumn('students.id', 'payments.student_id'), 'asc')
        ->orderBy('student_id')
        ->orderBy('created_at')
        ->get();

    // 5. Group by student
    $groupedPayments = $payments->groupBy('student_id');

    // 6. Course info is already known
    $courseInfo = $course;

    // 7. Build per-student summaries
    $studentSummaries = [];
    $totalExpected    = 0;
    $totalPaidOverall = 0;

    foreach ($groupedPayments as $studentId => $paymentsForStudent) {
        $student      = $paymentsForStudent->first()->student;
        $totalPaid    = $paymentsForStudent->sum('payment_value');
        $totalDiscount = $paymentsForStudent->sum('discount');
        $coursePrice  = $course->price ?? 0;

        $netPrice  = $coursePrice - $totalDiscount;
        $remaining = $netPrice - $totalPaid;

        $totalExpected    += $netPrice;
        $totalPaidOverall += $totalPaid;

        $studentSummaries[] = (object) [
            'student'       => $student,
            'course'        => $course,
            'totalPaid'     => $totalPaid,
            'remaining'     => $remaining,
            'payments'      => $paymentsForStudent,
            'totalDiscount' => $totalDiscount,
        ];
    }

    $totalRemaining = $totalExpected - $totalPaidOverall;

    return view('report.financial_report', compact(
        'studentSummaries',
        'courseInfo',
        'totalExpected',
        'totalPaidOverall',
        'totalRemaining'
    ));
}
    public function exportExcelPage(Request $request)
    {
        $students = \App\Services\BranchCertificates::report($request);

        $courseInfo = [
            'course_name'    => optional($students->first())->course_name,
            'days_of_course' => optional($students->first())->days_of_course,
        ];

        return Excel::download(
            new CertificationExport($students, $courseInfo),
            'certification_page_'.$request->integer('page_number').'.xlsx'
        );
    }


 public function payments(Request $request)
{
    $from = $request->input('from');
    $to = $request->input('to');

    $query = Payment::with(['student', 'course.subject']);

    if ($from) {
        $query->whereDate('created_at', '>=', $from);
    }
    if ($to) {
        $query->whereDate('created_at', '<=', $to);
    }

    $payments = $query->orderBy('created_at', 'desc')->get();

    $groupedPayments = $payments->groupBy(function ($payment) {
        return $payment->student_id . '_' . $payment->course_id;
    });

    $reportData = [];
    $totalSum = 0;
    $totalPaymentCount = 0; // ← NEW

    foreach ($groupedPayments as $key => $group) {
        $first = $group->first();
        $student = $first->student;
        $course = $first->course;

        $totalPaid = $group->sum('payment_value');
        $remaining = $course ? ($course->price - $totalPaid) : 0;

        $reportData[] = (object) [
            'student_name' => $student->fullname ?? '—',
            'course_number' => $course->coursenumber ?? '—',
            'course_name' => $course?->subject?->name ?? $course?->subject_name ?? '—',
            'course_price' => $course->price ?? 0,
            'total_paid' => $totalPaid,
            'remaining' => max(0, $remaining),
            'payment_count' => $group->count(),
            'first_payment' => $group->first()->created_at,
            'last_payment' => $group->last()->created_at,
            'payments' => $group,
        ];

        $totalSum += $totalPaid;
        $totalPaymentCount += $group->count(); // ← ADD THIS
    }

    return view('report.payments', compact('reportData', 'totalSum', 'totalPaymentCount', 'from', 'to'));
}


public function paymentsPdf(Request $request)
{
    $from = $request->input('from');
    $to = $request->input('to');

    $query = Payment::with(['student', 'course.subject']);

    if ($from) {
        $query->whereDate('created_at', '>=', $from);
    }
    if ($to) {
        $query->whereDate('created_at', '<=', $to);
    }

    $payments = $query->orderBy('created_at', 'desc')->get();

    $groupedPayments = $payments->groupBy(function ($payment) {
        return $payment->student_id . '_' . $payment->course_id;
    });

    $reportData = [];
    $totalSum = 0;
    $totalPaymentCount = 0;

    foreach ($groupedPayments as $key => $group) {
        $first = $group->first();
        $student = $first->student;
        $course = $first->course;

        $totalPaid = $group->sum('payment_value');
        $remaining = $course ? ($course->price - $totalPaid) : 0;

        $reportData[] = (object) [
            'student_name' => $student->fullname ?? '—',
            'course_number' => $course->coursenumber ?? '—',
            'course_name' => $course?->subject?->name ?? $course?->subject_name ?? '—',
            'course_price' => $course->price ?? 0,
            'total_paid' => $totalPaid,
            'remaining' => max(0, $remaining),
            'payment_count' => $group->count(),
            'first_payment' => $group->first()->created_at,
            'last_payment' => $group->last()->created_at,
            'payments' => $group,   // <-- each payment includes payment_type and note
        ];

        $totalSum += $totalPaid;
        $totalPaymentCount += $group->count();
    }

    $html = view('report.payments_pdf', compact('reportData', 'totalSum', 'totalPaymentCount', 'from', 'to'))->render();

    $mpdf = new Mpdf([
        'mode' => 'UTF-8',
        'format' => 'A4-L',       // landscape
        'default_font' => 'DejaVuSans',
        'directionality' => 'rtl',
    ]);

    $mpdf->WriteHTML($html);

    // Return inline (open in browser) instead of download
    return response($mpdf->Output('', 'S'), 200, [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'inline; filename="تقرير_المدفوعات_المفصل.pdf"',
    ]);
}
}
