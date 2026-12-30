@extends('layouts.master')
@section('title', 'السجل السنوي للطلاب')
@section('content')
<div dir="rtl">
    <h3>السجل السنوي للطلاب · المبنى {{ $branch }}</h3>
    <form class="d-flex gap-2 align-items-center my-3" method="get" action="{{ route('registry.index') }}">
        <label for="year">سنة التسجيل</label>
        <input class="form-control w-auto" type="number" id="year" name="year" min="1900" max="{{ now()->year }}" value="{{ $year }}" required>
        <button class="btn btn-primary">عرض</button>
    </form>
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @foreach($errors->all() as $error) <div class="alert alert-danger">{{ $error }}</div> @endforeach
    @if($pending)
        <div class="alert alert-warning">توجد تسجيلات قديمة لها أرقام سنوية بلا سنة تسجيل محددة. اطلب من مسؤول النظام مراجعة هذه الأرقام لسنة {{ $year }} قبل تبادل الملفات.</div>
    @endif
    <div class="row">
        @foreach(($branch === 'A'
            ? ['طلاب المبنى A' => $rows->where('branch','A')->count(), 'طلاب المبنى B' => $rows->where('branch','B')->count(), 'إجمالي الطلاب' => $rows->count(), 'آخر رقم سنوي' => $rows->max('year_number')]
            : ['طلاب المبنى B' => $rows->count(), 'آخر رقم محلي' => $rows->max('year_number')]) as $label => $value)
            <div class="col-md-3 col-6"><div class="card p-3">{{ $label }}<strong class="fs-3 text-primary">{{ $value ?? 0 }}</strong></div></div>
        @endforeach
    </div>
    @unless($pending)
        <div class="card p-3">
            @if($branch === 'B')
                <h5>تصدير بيانات الطلاب لسنة {{ $year }}</h5>
                @if($year >= \App\Services\CertificateSnapshot::FIRST_TRANSFER_YEAR)
                    <p>يتضمن الملف بيانات الهوية والرقم الوطني والدورات والتسجيلات والتقديرات الخاصة بهذه السنة. أرسله إلى قسم الشهادات في المبنى A فقط.</p>
                @endif
                <p>يتضمن الملف جميع طلاب السنة. يخصص المبنى A الأرقام الرسمية عند الاستيراد.</p>
                <div><a class="btn btn-primary" href="{{ route('registry.download', ['year'=>$year]) }}">تنزيل الملف المشفّر (.mic)</a></div>
            @else
                <h5>استيراد طلاب المبنى B لسنة {{ $year }}</h5>
                <a class="mb-2" href="{{ route('branch.courses', ['year'=>$year]) }}">دورات المبنى B وأرقام الصفحات</a>
                <p>اختر ملفاً مشفّراً لمعاينته قبل إضافة الطلاب الجدد. لن يتكرر تسجيل الطلاب المستوردين سابقاً.</p>
                <form method="post" enctype="multipart/form-data" action="{{ route('registry.preview') }}" class="d-flex gap-2 flex-wrap">
                    @csrf
                    <input type="hidden" name="year" value="{{ $year }}">
                    <input class="form-control w-auto" type="file" name="file" accept=".mic" required>
                    <button class="btn btn-primary">معاينة الملف</button>
                </form>
            @endif
        </div>
    @endunless
    @if($branch === 'A' && $history->isNotEmpty())
        <details class="mb-3"><summary>آخر 20 عملية استيراد</summary>
            <table class="table"><thead><tr><th>التاريخ</th><th>المستخدم</th><th>عدد الطلاب</th><th>الجدد</th><th>المسجلون سابقاً</th><th>أسماء محدّثة</th></tr></thead>
            <tbody>@foreach($history as $batch)
                <tr><td>{{ $batch->created_at }}</td><td>{{ $batch->name ?? $batch->user_id }}</td><td>{{ $batch->total }}</td><td>{{ $batch->added }}</td><td>{{ $batch->total - $batch->added }}</td><td>{{ $batch->renamed }}</td></tr>
            @endforeach</tbody></table>
        </details>
    @endif
    <div class="card p-3 table-responsive">
        <div class="d-flex justify-content-between mb-3">
            <h5>قائمة الطلاب · {{ $year }}</h5>
            @unless($pending)<a class="btn btn-outline-success" href="{{ route('registry.excel', ['year'=>$year]) }}">تصدير Excel</a>@endunless
        </div>
        <table class="table table-striped"><thead><tr><th>الرقم السنوي</th><th>المبنى</th><th>رقم الطالب المحلي</th><th>اسم الطالب</th></tr></thead>
        <tbody>@forelse($registry as $row)
            <tr><td>{{ $row->year_number }}</td><td>{{ $row->branch }}</td><td>{{ $row->source_id }}</td><td>{{ $row->fullname }}</td></tr>
        @empty
            <tr><td colspan="4">لا توجد تسجيلات لهذه السنة.</td></tr>
        @endforelse</tbody></table>
        {{ $registry->links() }}
    </div>
</div>
@endsection
