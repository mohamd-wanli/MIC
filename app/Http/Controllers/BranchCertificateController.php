<?php

namespace App\Http\Controllers;

use App\Services\BranchCertificates;
use App\Services\CertificateSnapshot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BranchCertificateController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'year' => 'sometimes|required|integer|between:1900,'.now()->year,
            'q' => 'nullable|string|max:120',
            'status' => 'nullable|in:pending,assigned',
        ]);
        $year = $request->integer('year', now()->year);
        $lastImport = DB::table('certificate_sync')->where('year', $year)->value('updated_at');
        $courses = DB::table('branch_courses as c')->where('year', $year)
            ->whereExists(fn ($q) => $q->selectRaw('1')->from('branch_enrollments as e')
                ->whereColumn('e.branch_course_id', 'c.id')->where('e.active', true))
            ->when($request->status === 'pending', fn ($q) => $q->whereNull('page_number'))
            ->when($request->status === 'assigned', fn ($q) => $q->whereNotNull('page_number'))
            ->when($request->filled('q'), function ($q) use ($request) {
                $part = '%'.$request->q.'%';
                $q->where(fn ($query) => $query->where('course_name', 'like', $part)
                    ->orWhere('coursenumber', 'like', $part)->orWhere('teacher_name', 'like', $part));
            })
            ->orderByDesc('start_date')->orderByDesc('id')->paginate(15)->withQueryString();
        $rosters = BranchCertificates::query()->whereIn('c.id', $courses->pluck('id'))
            ->orderBy('a.year_number')->get()->groupBy('course_id');
        $firstYear = CertificateSnapshot::FIRST_TRANSFER_YEAR;

        return view('course.branch', compact('courses', 'rosters', 'year', 'firstYear', 'lastImport'));
    }
}
