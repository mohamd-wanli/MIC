@extends('layouts.master')

@section('title', 'الدورات المنتهية')

@section('css')
@include('partials.access_styles')
@endsection

@section('content')
@include('course.partials.branch-link')
<div class="container-fluid px-2 px-md-3">

    @if (session('success'))
        <div class="alert-modern alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert-modern alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle"></i>
            <span>{{ session('error') }}</span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="access-shell">

        {{-- Top Access Ribbon --}}
        <div class="access-ribbon">
            <div class="access-ribbon-title">
                <h5>
                    <i class="fas fa-check-double"></i>
                    الدورات المنتهية
                </h5>
                <span class="access-pill">
                    <i class="fas fa-book"></i>
                    المعروض: {{ $courses->count() }} / الإجمالي: {{ method_exists($courses, 'total') ? $courses->total() : $courses->count() }}
                </span>
                <span class="access-pill">
                    <i class="fas fa-chalkboard-teacher"></i> المدرسين: {{ $teachers->count() }}
                </span>
                <span class="access-pill">
                    <i class="fas fa-layer-group"></i> المواد: {{ $subjects->count() }}
                </span>
            </div>

            <div class="access-ribbon-actions">
                <input type="text" id="searchCourseNumber" class="form-control access-search-input" style="width: 115px;" placeholder="رقم الدورة..." value="{{ request('course_number') }}">
                <input type="text" id="searchCourseName" class="form-control access-search-input" style="width: 165px;" placeholder="اسم الدورة..." value="{{ request('course_name') }}">

                @can('بحث برقم الشهادة')
                    <a href="{{ route('courses.searchPage', 0) }}" class="btn-acc btn-acc-primary">
                        <i class="fas fa-certificate"></i> برقم الشهادة
                    </a>
                @endcan
                @can('بحث برقم الصفحة')
                    <a href="{{ route('students.search') }}" class="btn-acc btn-acc-success">
                        <i class="fas fa-file"></i> برقم الصفحة
                    </a>
                @endcan
                @can('بحث بالاسم')
                    <a href="{{ route('students.searchByName') }}" class="btn-acc btn-acc-warning">
                        <i class="fas fa-search"></i> بالاسم
                    </a>
                @endcan
            </div>
        </div>

        {{-- Access Datasheet --}}
        <div class="access-card">
            <div class="access-card-header">
                <span class="access-card-title">
                    <i class="fas fa-table text-primary"></i>
                    سجل الدورات المنتهية
                </span>
                <span style="font-size: 0.7rem; color: #64748b;">
                    انقر مرتين على أي صف لفتح تفاصيل الدورة
                </span>
            </div>

            <div class="access-sheet-scroll sheet-full">
                <table class="access-table">
                    <thead>
                        <tr>
                            <th style="width: 40px;">#</th>
                            <th>المادة</th>
                            <th>المدرس</th>
                            <th>البداية</th>
                            <th>النهاية</th>
                            <th>من</th>
                            <th>إلى</th>
                            <th>السعر</th>
                            <th>الجلسات</th>
                            <th>الأيام</th>
                            <th>رقم الصفحة</th>
                            @can('اضافة رقم صفحة')
                                <th style="width: 150px;">تحديث رقم الصفحة</th>
                            @endcan
                        </tr>
                    </thead>
                    <tbody id="completedCoursesBody">
                        @forelse ($courses as $course)
                            @php
                                $subjectName = $subjects->where('id', $course->subject_id)->first()->name ?? $course->subject_name ?? null;
                                $teacher = $teachers->where('id', $course->teacher_id)->first();
                                $pageNumber = $course->students->first()->pivot->page_number ?? null;
                            @endphp
                            <tr class="row-clickable" data-url="{{ route('showcourse', ['id' => $course->id]) }}">
                                <td class="text-muted">{{ $loop->iteration }}</td>
                                <td class="fw-bold">
                                    <a href="{{ route('showcourse', ['id' => $course->id]) }}" class="text-decoration-none" style="color: #1b2a4a;">
                                        {{ $subjectName ?: 'غير محدد' }}
                                    </a>
                                </td>
                                <td>{{ $teacher->name ?? '—' }}</td>
                                <td>{{ $course->start_date ?? '—' }}</td>
                                <td>{{ $course->end_date ?? '—' }}</td>
                                <td>{{ $course->start_hour ?? '—' }}</td>
                                <td>{{ $course->end_hour ?? '—' }}</td>
                                <td><strong>{{ $course->price ? number_format($course->price) : '—' }}</strong></td>
                                <td>{{ $course->num_of_session ?? '—' }}</td>
                                <td>
                                    @if($course->days_of_course)
                                        @foreach(explode(',', $course->days_of_course) as $day)
                                            <span class="day-tag-modern">{{ trim($day) }}</span>
                                        @endforeach
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>
                                    @if($pageNumber)
                                        <span class="status-badge success">{{ $pageNumber }}</span>
                                    @else
                                        <span class="status-badge warning">غير محدد</span>
                                    @endif
                                </td>
                                @can('اضافة رقم صفحة')
                                    <td>
                                        @if(config('registry.branch') !== 'B' || !$course->students->contains(fn ($student) => $student->pivot->enrollment_year >= \App\Services\CertificateSnapshot::FIRST_YEAR))
                                        <form action="{{ route('courses.assignPageNumbers') }}" method="POST" class="d-inline-flex gap-1 align-items-center">
                                            @csrf
                                            <input type="hidden" name="course_id" value="{{ $course->id }}">
                                            <input type="number" name="page_number" class="form-control mini-input" placeholder="الرقم" required min="1">
                                            <button type="submit" class="table-action-btn btn-success-sm">
                                                <i class="fas fa-save"></i> حفظ
                                            </button>
                                        </form>
                                        @else
                                            <span>لدى قسم الشهادات في A</span>
                                        @endif
                                    </td>
                                @endcan
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12">
                                    <div class="empty-state-modern">
                                        <i class="fas fa-inbox"></i>
                                        <h5>لا توجد دورات حالياً</h5>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="access-footer-bar">
                <span class="text-muted">
                    عرض {{ $courses->firstItem() ?? 0 }} – {{ $courses->lastItem() ?? 0 }} من أصل {{ method_exists($courses, 'total') ? $courses->total() : $courses->count() }}
                </span>
                <div>
                    {{ $courses->appends(request()->all())->links() }}
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var searchNumber = document.getElementById('searchCourseNumber');
    var searchName = document.getElementById('searchCourseName');
    var searchTimeout;

    function submitSearch() {
        var params = new URLSearchParams();
        if (searchNumber.value.trim()) params.append('course_number', searchNumber.value.trim());
        if (searchName.value.trim()) params.append('course_name', searchName.value.trim());
        window.location.href = window.location.pathname + '?' + params.toString();
    }

    if (searchNumber && searchName) {
        [searchNumber, searchName].forEach(function (input) {
            input.addEventListener('input', function () {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(submitSearch, 500);
            });
            input.addEventListener('keypress', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    clearTimeout(searchTimeout);
                    submitSearch();
                }
            });
        });
    }

    document.querySelectorAll('#completedCoursesBody tr.row-clickable').forEach(function (row) {
        row.addEventListener('dblclick', function (e) {
            if (e.target.closest('a, button, input')) return;
            var url = this.getAttribute('data-url');
            if (url) window.location.href = url;
        });
    });

    setTimeout(function () {
        document.querySelectorAll('.alert-modern').forEach(function (alert) {
            alert.style.transition = 'opacity 0.4s ease';
            alert.style.opacity = '0';
            setTimeout(function () { alert.remove(); }, 400);
        });
    }, 5000);
});
</script>
@endsection
