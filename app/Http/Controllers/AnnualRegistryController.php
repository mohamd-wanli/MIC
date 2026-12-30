<?php

namespace App\Http\Controllers;

use App\Exports\AnnualRegistryExport;
use App\Services\AnnualExchange;
use App\Services\CertificateSnapshot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;

class AnnualRegistryController extends Controller
{
    public function __construct(private AnnualExchange $exchange) {}

    private function year(Request $request): int
    {
        $request->validate(['year' => 'sometimes|required|integer|between:1900,'.now()->year]);

        return (int) $request->input('year', now()->year);
    }

    private function rows(int $year)
    {
        $local = $this->exchange->local($year)->each(function ($row) {
            $row->branch = config('registry.branch');
        });
        if (config('registry.branch') === 'A') {
            $local = $local->concat(DB::table('annual_imports')->where('year', $year)
                ->get(['branch', 'source_id', 'year_number', 'fullname']));
        }

        return $local->sortBy('year_number')->values();
    }

    public function index(Request $request)
    {
        $year = $this->year($request);
        $branch = config('registry.branch');
        $rows = $this->rows($year);
        $history = DB::table('annual_import_batches as b')->leftJoin('users as u', 'u.id', '=', 'b.user_id')
            ->where('b.year', $year)->orderByDesc('b.id')->limit(20)->get(['b.*', 'u.name']);
        $pending = $this->exchange->pendingHistory($year);
        $page = max(1, $request->integer('page', 1));
        $registry = new \Illuminate\Pagination\LengthAwarePaginator(
            $rows->forPage($page, 50), $rows->count(), 50, $page,
            ['path' => $request->url(), 'query' => ['year' => $year]]
        );

        return view('registry.index', compact('year', 'branch', 'rows', 'history', 'pending', 'registry'));
    }

    public function excel(Request $request)
    {
        $year = $this->year($request);
        $this->exchange->checkHistory($year);

        return Excel::download(new AnnualRegistryExport($this->rows($year)), "MIC-$year.xlsx");
    }

    public function download(Request $request)
    {
        abort_unless(config('registry.branch') === 'B', 403);
        $year = $this->year($request);
        $file = $this->exchange->export($year);

        return response($file, 200, [
            'Content-Type' => 'application/octet-stream',
            'Content-Disposition' => 'attachment; filename="MIC_B_'.$year.'_'.now()->format('Ymd_His').'.mic"',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function preview(Request $request, CertificateSnapshot $snapshots)
    {
        abort_unless(config('registry.branch') === 'A', 403);
        $year = $this->year($request);
        $request->validate(['file' => 'required|file|max:10240']);
        $file = $request->file('file')->get();
        $data = $this->exchange->read($file, $year);
        $snapshot = $data['version'] === 2 ? $snapshots->inspect($data) : null;
        $changes = $this->exchange->changes($year, $data['students']);
        $token = Str::random(48);
        if ($snapshot || $changes['new'] || $changes['conflicts']) {
            Cache::put("mic:{$request->user()->id}:$year:$token", [
                'file' => $file, 'conflicts' => $changes['conflicts'], 'removed' => $snapshot['removed'] ?? [],
            ], now()->addMinutes(15));
        }

        return view('registry.preview', compact('year', 'changes', 'token', 'snapshot'));
    }

    public function confirm(Request $request)
    {
        abort_unless(config('registry.branch') === 'A', 403);
        $year = $this->year($request);
        $request->validate(['token' => 'required|alpha_num:ascii|size:48']);
        $key = "mic:{$request->user()->id}:$year:".$request->input('token');
        $preview = Cache::get($key);
        if (! $preview || ($preview['conflicts'] && ! $request->boolean('approve_names'))
            || (! empty($preview['removed']) && ! $request->boolean('approve_removed'))) {
            return to_route('registry.index', ['year' => $year])->withErrors(['file' => 'انتهت المعاينة. ارفع الملف مجدداً.']);
        }
        try {
            $count = $this->exchange->import($year, $preview['file'], $request->user()->id,
                $preview['conflicts'], $preview['removed'] ?? []);
        } catch (ValidationException $e) {
            return to_route('registry.index', ['year' => $year])->withErrors($e->errors());
        }
        Cache::forget($key);

        $renamed = count($preview['conflicts']);

        return to_route('registry.index', ['year' => $year])->with('success', "طلاب جدد: $count · أسماء محدّثة: $renamed");
    }
}
