<?php

namespace App\Http\Controllers;

use App\Exports\GroupReportExport;
use Illuminate\Http\Request;
use App\Services\BranchCertificates;
use Maatwebsite\Excel\Facades\Excel;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('home');
    }
    public function exportGroupReport(Request $request)
{
    $groupNumber = $request->input('group_number');

    if (!$groupNumber) {
        return redirect()
            ->back()
            ->with('error', 'يجب إدخال رقم المجموعة قبل التصدير');
    }

    $request->validate(['group_number' => 'required|integer|min:1']);
    $students = BranchCertificates::group((int) $groupNumber);

    if ($students->isEmpty()) {
        return redirect()
            ->back()
            ->with('error', "لا يوجد طلاب في المجموعة رقم {$groupNumber}");
    }

    $fileName = "group_report_{$groupNumber}_" . date('Y-m-d') . '.xlsx';

    return Excel::download(
        new GroupReportExport($students, $groupNumber),
        $fileName
    );
}
}
