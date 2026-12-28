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
    @if($changes['new'] || $changes['conflicts'])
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
