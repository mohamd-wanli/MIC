@extends('layouts.master')

@section('title', 'الدورات قيد العمل')

@section('css')
@include('partials.access_styles')
<style>
    .warning-row { background: #fffbeb !important; }
    .warning-row:hover { background: #fef3c7 !important; }
    .page-form-inline {
        margin-top: 4px;
        display: flex;
        align-items: center;
        gap: 4px;
        justify-content: center;
    }
    .details-inner-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.74rem;
        background: #ffffff;
        border: 1px solid #cbd5e1;
    }
    .details-inner-table th {
        background: #e2e8f0;
        color: #1e293b;
        padding: 4px 6px;
        text-align: center;
        font-weight: 700;
    }
    .details-inner-table td {
        padding: 4px 6px;
        text-align: center;
        border-top: 1px solid #eef2f6;
    }
</style>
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

    @php
        $selectedCourses = $courses->whereIn('id', session('selected_courses', []));
        $totalStudentsCount = $selectedCourses->sum(fn($c) => $c->students->count());
    @endphp

    <div class="access-shell">

        {{-- Top Access Ribbon --}}
        <div class="access-ribbon">
            <div class="access-ribbon-title">
                <h5>
                    <i class="fas fa-tasks"></i>
                    الدورات قيد العمل
                </h5>
                <span class="access-pill">
                    <i class="fas fa-book"></i> الدورات: {{ $selectedCourses->count() }}
                </span>
                <span class="access-pill">
                    <i class="fas fa-users"></i> الطلاب: {{ $totalStudentsCount }}
                </span>
            </div>

            <div class="access-ribbon-actions">
                <a href="{{ route('showcourses') }}" class="btn-acc btn-acc-light">
                    <i class="fas fa-list"></i> كل الدورات
                </a>
                <a href="{{ route('students.search') }}" class="btn-acc btn-acc-primary">
                    <i class="fas fa-search"></i> بحث برقم الصفحة
                </a>
            </div>
        </div>

        {{-- Access Datasheet --}}
        <div class="access-card">
            <div class="access-card-header">
                <span class="access-card-title">
                    <i class="fas fa-table text-primary"></i>
                    الدورات المحددة حالياً
                </span>
                <span style="font-size: 0.7rem; color: #64748b;">
                    اضغط "تفاصيل" لعرض طلاب الدورة أو "رقم صفحة" لإدخال رقم الصفحة
                </span>
            </div>

            <div class="access-sheet-scroll sheet-full">
                <table class="access-table">
                    <thead>
                        <tr>
                            <th>المادة</th>
                            <th>المدرس</th>
                            <th>البداية</th>
                            <th>النهاية</th>
                            <th>من</th>
                            <th>إلى</th>
                            <th>الطلاب</th>
                            <th>رقم الدورة</th>
                            <th>الأيام</th>
                            <th>التنبيه</th>
                            @can('تفاصيل دورة قيد العمل')
                                <th style="min-width: 170px;">الإجراءات</th>
                            @endcan
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($selectedCourses as $course)
                            @php
                                $start_date = \Carbon\Carbon::parse($course->start_date)->startOfDay();
                                $today = \Carbon\Carbon::now()->startOfDay();
                                $diff_days = $start_date->diffInDays($today);
                                $warning = $diff_days >= 10;
                                $subject = $subjects->firstWhere('id', $course->subject_id);
                                $teacher = $teachers->firstWhere('id', $course->teacher_id);
                                $studentsCount = $course->students->count();
                            @endphp

                            <tr class="{{ $warning ? 'warning-row' : '' }}">
                                <td class="fw-bold">{{ $subject->name ?? $course->subject_name ?? '—' }}</td>
                                <td>{{ $teacher->name ?? '—' }}</td>
                                <td>{{ $course->start_date }}</td>
                                <td>{{ $course->end_date }}</td>
                                <td>{{ $course->start_hour }}</td>
                                <td>{{ $course->end_hour }}</td>
                                <td><span class="status-badge info">{{ $studentsCount }}</span></td>
                                <td><strong style="color: #4f46e5;">{{ $course->coursenumber }}</strong></td>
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
                                    @if ($warning)
                                        <span class="status-badge danger">مرّ {{ $diff_days }} يوم</span>
                                    @else
                                        <span class="status-badge success">{{ $diff_days }} يوم</span>
                                    @endif
                                </td>
                                @can('تفاصيل دورة قيد العمل')
                                    <td>
                                        <button type="button" class="table-action-btn view-btn" onclick="toggleDetails({{ $course->id }})">
                                            <i class="fas fa-users"></i> تفاصيل
                                        </button>

                                        @can('اضافة رقم صفحة')
                                        @if(config('registry.branch') !== 'B' || !$course->students->contains(fn ($student) => $student->pivot->enrollment_year >= \App\Services\CertificateSnapshot::FIRST_YEAR))
                                            <button type="button" class="table-action-btn page-btn" onclick="togglePageForm({{ $course->id }})">
                                                <i class="fas fa-file-alt"></i> رقم صفحة
                                            </button>

                                            <div id="page-form-{{ $course->id }}" class="page-form-inline" style="display:none;">
                                                <form action="{{ route('courses.assignPageNumbers') }}" method="POST" class="d-inline-flex gap-1 align-items-center">
                                                    @csrf
                                                    <input type="hidden" name="course_id" value="{{ $course->id }}">
                                                    <input type="number" name="page_number" class="form-control mini-input" placeholder="الصفحة" required min="1">
                                                    <button type="submit" class="table-action-btn btn-success-sm">
                                                        <i class="fas fa-save"></i> حفظ
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <span>لدى قسم الشهادات في A</span>
                                        @endif
                                        @endcan
                                    </td>
                                @endcan
                            </tr>

                            <tr id="details-{{ $course->id }}" style="display: none;">
                                <td colspan="11" style="padding: 8px 12px; background: #f8fafc;">
                                    <div style="max-height: 220px; overflow-y: auto;">
                                        <table class="details-inner-table">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>الاسم الكامل</th>
                                                    <th>الموبايل</th>
                                                    <th>اسم الأم</th>
                                                    <th>الرقم الوطني</th>
                                                    <th>الجنسية</th>
                                                    <th>مكان الولادة</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($course->students as $student)
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td class="fw-bold">
                                                            <a href="{{ route('student.show', $student->id) }}" class="text-decoration-none" style="color: #1b2a4a;">
                                                                {{ $student->fullname }}
                                                            </a>
                                                        </td>
                                                        <td style="direction: ltr; font-family: monospace;">{{ $student->extrastudent->mobile ?? '—' }}</td>
                                                        <td>{{ $student->extrastudent->mothername ?? '—' }}</td>
                                                        <td style="font-family: monospace; color: #4f46e5;">{{ $student->national_number ?? '—' }}</td>
                                                        <td>{{ $student->extrastudent->nationality ?? '—' }}</td>
                                                        <td>{{ $student->extrastudent->date_of_birth ?? '—' }}</td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="7" class="text-muted py-2">لا يوجد طلاب مسجلين في هذه الدورة</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11">
                                    <div class="empty-state-modern">
                                        <i class="fas fa-inbox"></i>
                                        <h5>لا توجد دورات قيد العمل</h5>
                                        <p>قم بتحديد دورات من قائمة الدورات لعرضها هنا</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection

@section('js')
<script>
function toggleDetails(courseId) {
    let row = document.getElementById("details-" + courseId);
    if (!row) return;
    if (row.style.display === "none") {
        row.style.display = "table-row";
    } else {
        row.style.display = "none";
    }
}

function togglePageForm(courseId) {
    let form = document.getElementById("page-form-" + courseId);
    if (!form) return;
    if (form.style.display === "none") {
        form.style.display = "flex";
        let input = form.querySelector('input[type="number"]');
        if (input) setTimeout(function () { input.focus(); }, 80);
    } else {
        form.style.display = "none";
    }
}

document.addEventListener('DOMContentLoaded', function () {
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
