@extends('layouts.master')
@section('title', 'دورات المبنى B والشهادات')
@section('content')
<div dir="rtl">
    <h3>دورات المبنى B والشهادات · {{ $year }}</h3>
    <div class="d-flex flex-wrap gap-3 mb-3">
        <a href="{{ route('registry.index', ['year'=>$year]) }}">استيراد ملف السنة</a>
        <a href="{{ route('group.report') }}">تقرير المجموعات</a>
        <a href="{{ route('courses.searchPage', 0) }}">البحث برقم الشهادة</a>
        <a href="{{ route('students.searchByName') }}">البحث بالاسم</a>
    </div>
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif
    @foreach($errors->all() as $error) <div class="alert alert-danger">{{ $error }}</div> @endforeach
    <div class="card p-3">
        <form class="row g-2 align-items-end mb-3" method="get" action="{{ route('branch.courses') }}">
            <label class="col-md-2">سنة التسجيل
                <input class="form-control" type="number" name="year" min="1900" max="{{ now()->year }}" value="{{ $year }}" required>
            </label>
            <label class="col-md-5">اسم الدورة أو رقمها أو المدرّس
                <input class="form-control" name="q" value="{{ request('q') }}" maxlength="120">
            </label>
            <label class="col-md-3">حالة الصفحة
                <select class="form-select" name="status">
                    <option value="">جميع الدورات</option>
                    <option value="pending" @selected(request('status') === 'pending')>قيد العمل · دون صفحة</option>
                    <option value="assigned" @selected(request('status') === 'assigned')>لها رقم صفحة</option>
                </select>
            </label>
            <div class="col-md-2"><button class="btn btn-primary w-100">عرض</button></div>
        </form>
        @if($year < $firstYear)
            <p>يتوفر السجل السنوي فقط لهذه السنة. يبدأ نقل تفاصيل الدورات من سنة {{ $firstYear }}.</p>
        @elseif(!$lastImport)
            <p>لم يتم استيراد ملف لهذه السنة بعد.</p>
        @else
            <p>آخر استيراد <bdi>{{ $lastImport }}</bdi> · تأكد من استيراد آخر تعديلات المبنى B قبل الطباعة.</p>
            @forelse($courses as $course)
                @php($roster = $rosters->get($course->id, collect()))
                <div class="border-top py-3">
                    <div class="d-flex flex-wrap justify-content-between gap-2">
                        <div>
                            <h5>{{ $course->course_name }} · {{ $course->coursenumber }}</h5>
                            <div>{{ $course->teacher_name }} · {{ $course->department_name }}</div>
                            <small class="text-muted"><bdi>{{ $course->start_date }}</bdi> إلى <bdi>{{ $course->end_date }}</bdi></small>
                        </div>
                        <form class="d-flex align-items-center gap-2" method="post" action="{{ route('courses.assignPageNumbers') }}">
                            @csrf
                            <input type="hidden" name="branch" value="B">
                            <input type="hidden" name="course_id" value="{{ $course->id }}">
                            <label for="page-{{ $course->id }}">رقم الصفحة</label>
                            <input class="form-control" style="width:7rem" type="number" name="page_number" id="page-{{ $course->id }}" min="1" max="2147483647" value="{{ $course->page_number }}" required>
                            <button class="btn btn-outline-primary">حفظ</button>
                        </form>
                    </div>
                    @if($course->page_number)
                        <form class="d-flex flex-wrap gap-2 mt-2" method="post" action="{{ route('searchcertifications') }}">
                            @csrf
                            <input type="hidden" name="page_number" value="{{ $course->page_number }}">
                            <button class="btn btn-primary">القوائم والطباعة · صفحة {{ $course->page_number }}</button>
                            <a class="btn btn-success" href="{{ route('students.search', ['page_number'=>$course->page_number]) }}">إدخال الشهادات والمجموعات</a>
                        </form>
                    @endif
                    <details class="mt-2">
                        <summary>الطلاب ({{ $roster->count() }})</summary>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead><tr><th>الرقم السنوي الرسمي</th><th>الاسم</th><th>التقدير</th><th>الشهادة</th><th>المجموعة</th></tr></thead>
                                <tbody>
                                    @foreach($roster as $student)
                                        <tr><td>{{ $student->year_number }}</td><td>{{ $student->fullname }}</td><td>{{ $student->coursegrade ?? '—' }}</td><td>{{ $student->certificate_number ?? '—' }}</td><td>{{ $student->group_number ?? '—' }}</td></tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </details>
                </div>
            @empty
                <p>لا توجد دورات مطابقة فيها تسجيلات نشطة.</p>
            @endforelse
            {{ $courses->links() }}
        @endif
    </div>
</div>
@endsection
