@extends('layouts.master')
@section('title', 'معاينة الاستيراد')
@section('content')
<div class="card p-4" dir="rtl">
    <h3>معاينة طلاب المبنى B · {{ $year }}</h3>
    <p>إجمالي الملف {{ $changes['total'] }} · جدد {{ count($changes['new']) }} · مسجلون سابقاً {{ $changes['total'] - count($changes['new']) - count($changes['conflicts']) }} · تعارضات {{ count($changes['conflicts']) }}</p>
    @if($changes['conflicts'])
        <div class="alert alert-warning">تغيّر الاسم لنفس رقم الطالب. تأكد أن الملف حديث وأن الأرقام لم تُستخدم لطلاب آخرين قبل الموافقة.</div>
        @foreach($changes['conflicts'] as $row)
            <p>{{ $row['id'] }} · الاسم السابق {{ $row['previous'] }} · الاسم في الملف {{ $row['name'] }}</p>
        @endforeach
    @endif
    @if($snapshot)
        <p>الإصدار {{ $snapshot['revision'] }} · ملفات الطلاب {{ count($snapshot['people']) }} · الدورات {{ count($snapshot['courses']) }} · التسجيلات {{ count($snapshot['rows']) }}</p>
        <p>سيتم تحديث بيانات الهوية والدورات والتقديرات مع الاحتفاظ بأرقام الصفحات والشهادات والمجموعات.</p>
        @if($snapshot['removed'])
            <div class="alert alert-warning">التسجيلات التالية لم تعد ضمن الملف. ستُستبعد من القوائم النشطة مع حفظ بيانات الشهادة والرقم السنوي.
                @foreach($snapshot['removed'] as $entry)
                    <div>{{ $entry->fullname }} · {{ $entry->course_name }} · صفحة {{ $entry->page_number ?? '—' }} · شهادة {{ $entry->certificate_number ?? '—' }}</div>
                @endforeach
            </div>
        @endif
    @elseif($year >= \App\Services\CertificateSnapshot::FIRST_TRANSFER_YEAR)
        <div class="alert alert-warning">هذا الملف القديم يحتوي على السجل السنوي فقط. لنقل الدورات والتسجيلات، نزّل ملفاً جديداً من المبنى B بعد التحديث.</div>
    @endif
    @if($snapshot || $changes['new'] || $changes['conflicts'])
        <p>تُخصّص الأرقام عند التأكيد حسب آخر رقم متاح. تنتهي المعاينة بعد 15 دقيقة.</p>
        <div style="max-height:45vh;overflow:auto" class="mb-3">
            <table class="table"><thead><tr><th>رقم الطالب في المبنى B</th><th>اسم الطالب الجديد</th></tr></thead>
            <tbody>@foreach($changes['new'] as $row)
                <tr><td>{{ $row['id'] }}</td><td>{{ $row['name'] }}</td></tr>
            @endforeach</tbody></table>
        </div>
        <form method="post" action="{{ route('registry.confirm') }}">
            @csrf
            <input type="hidden" name="year" value="{{ $year }}">
            <input type="hidden" name="token" value="{{ $token }}">
            @if(!empty($snapshot['removed']))
                <label class="d-block mb-3"><input type="checkbox" name="approve_removed" value="1" required> راجعت التسجيلات المستبعدة وأوافق على إخفائها من القوائم النشطة.</label>
            @endif
            @if($changes['conflicts'])
                <label class="d-block mb-3"><input type="checkbox" name="approve_names" value="1" required> راجعت الأسماء وأوافق على تحديثها مع الاحتفاظ بالأرقام السنوية</label>
            @endif
            <button class="btn btn-success">تأكيد الاستيراد</button>
        </form>
    @else
        <p>لا يوجد طلاب جدد. لم يتغير السجل.</p>
    @endif
    <a class="mt-3" href="{{ route('registry.index', ['year'=>$year]) }}">العودة إلى السجل</a>
</div>
@endsection
