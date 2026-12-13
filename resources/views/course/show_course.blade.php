@extends('layouts.master')

@section('title', 'تفاصيل الدورة')

@section('css')
@include('partials.access_styles')
<style>
    .course-meta-strip {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 6px;
        padding: 7px 10px;
        background: #fafbfd;
    }
    .course-meta-box {
        background: #ffffff;
        border: 1px solid #d5dce6;
        border-radius: 6px;
        padding: 4px 8px;
        min-width: 0;
    }
    .course-meta-box .lbl {
        display: block;
        font-size: 0.68rem;
        font-weight: 700;
        color: #64748b;
    }
    .course-meta-box .val {
        display: block;
        font-size: 0.78rem;
        font-weight: 700;
        color: #1b2a4a;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .grade-input-access {
        width: 110px !important;
        height: 24px !important;
        padding: 1px 6px !important;
        font-size: 0.76rem !important;
        text-align: center;
        border: 1px solid #cbd5e1 !important;
        border-radius: 4px !important;
        margin: 0 auto;
    }
    .grade-input-access.saved {
        border-color: #10b981 !important;
        background: #d1fae5 !important;
    }
    .status-badge.has-grade { background: #d1fae5; color: #065f46; }
    .status-badge.no-grade  { background: #fef3c7; color: #92400e; }

    @media (max-width: 991px) {
        .course-meta-strip { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }
    @media (max-width: 575px) {
        .course-meta-strip { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
</style>
@endsection

@section('content')
<div class="container-fluid px-2 px-md-3">

    @if (session('success'))
        <div class="alert-modern alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('delete'))
        <div class="alert-modern alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-trash-alt"></i>
            <span>{{ session('delete') }}</span>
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

    @if($course)
        @php
            $subject = $subjects->where('id', $course->subject_id)->first();
            $teacher = $teachers->where('id', $course->teacher_id)->first();
        @endphp

        <div class="access-shell course-body-modern" id="course-{{ $course->id }}">

            {{-- Top Access Ribbon --}}
            <div class="access-ribbon">
                <div class="access-ribbon-title">
                    <a href="{{ route('showcourses') }}" class="btn-acc btn-acc-light">
                        <i class="fas fa-arrow-right"></i> الدورات
                    </a>
                    <h5>
                        <i class="fas fa-graduation-cap"></i>
                        {{ $subject->name ?? $course->subject_name ?? 'دورة' }}
                        <span class="access-pill">#{{ $course->coursenumber }}</span>
                    </h5>
                    @if($teacher)
                        <span class="access-pill">
                            <i class="fas fa-chalkboard-teacher"></i> {{ $teacher->name }}
                        </span>
                    @endif
                    <span class="access-pill">
                        <i class="fas fa-users"></i> الطلاب: {{ $course->students->count() }}
                    </span>
                </div>

                <div class="access-ribbon-actions">
                    @if($course->students->count() > 0)
                        <button type="button" class="btn-acc btn-acc-success save-course-grades" data-course-id="{{ $course->id }}">
                            <i class="fas fa-save"></i> حفظ جميع التقديرات
                        </button>
                    @endif
                    @can('تعديل دورة')
                        <a href="{{ route('editcourse', ['id' => $course->id]) }}" class="btn-acc btn-acc-warning">
                            <i class="fas fa-edit"></i> تعديل الدورة
                        </a>
                    @endcan
                </div>
            </div>

            {{-- Compact Master Course Details Strip --}}
            <div class="access-card">
                <div class="access-card-header">
                    <span class="access-card-title">
                        <i class="fas fa-info-circle text-primary"></i>
                        بيانات الدورة
                    </span>
                    <span style="font-size: 0.7rem; color: #64748b;">
                        اضغط Enter داخل أي خانة تقدير لحفظ التقديرات فوراً
                    </span>
                </div>
                <div class="course-meta-strip">
                    <div class="course-meta-box">
                        <span class="lbl">السعر</span>
                        <span class="val">{{ $course->price ? number_format($course->price) . ' ل.س' : '—' }}</span>
                    </div>
                    <div class="course-meta-box">
                        <span class="lbl">عدد الجلسات</span>
                        <span class="val">{{ $course->num_of_session ?? '—' }}</span>
                    </div>
                    <div class="course-meta-box">
                        <span class="lbl">تاريخ البداية</span>
                        <span class="val">{{ $course->start_date ?? '—' }}</span>
                    </div>
                    <div class="course-meta-box">
                        <span class="lbl">تاريخ النهاية</span>
                        <span class="val">{{ $course->end_date ?? '—' }}</span>
                    </div>
                    <div class="course-meta-box">
                        <span class="lbl">التوقيت</span>
                        <span class="val">{{ $course->start_hour ?? '—' }} - {{ $course->end_hour ?? '—' }}</span>
                    </div>
                    <div class="course-meta-box">
                        <span class="lbl">أيام الدورة</span>
                        <span class="val">
                            @if($course->days_of_course)
                                @foreach(explode(',', $course->days_of_course) as $day)
                                    <span class="day-tag-modern">{{ trim($day) }}</span>
                                @endforeach
                            @else
                                —
                            @endif
                        </span>
                    </div>
                </div>
            </div>

            {{-- Students & Grades Datasheet --}}
            <div class="access-card">
                <div class="access-card-header">
                    <span class="access-card-title">
                        <i class="fas fa-users text-primary"></i>
                        قائمة الطلاب والتقديرات ({{ $course->students->count() }})
                    </span>
                    <span style="font-size: 0.7rem; color: #64748b;">
                        اضغط على اسم الطالب لفتح ملفه
                    </span>
                </div>

                <div class="access-sheet-scroll sheet-full" style="max-height: calc(100vh - 265px);">
                    <table class="access-table">
                        <thead>
                            <tr>
                                <th style="width: 45px;">#</th>
                                <th>اسم الطالب</th>
                                <th>رقم الصفحة</th>
                                <th>رقم التسلسل</th>
                                <th style="width: 150px;">التقدير</th>
                                <th style="width: 120px;">الحالة</th>
                                <th style="width: 90px;">الملف</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($course->students as $student)
                                @php $hasGrade = !empty($student->pivot->coursegrade); @endphp
                                <tr>
                                    <td class="text-muted">{{ $loop->iteration }}</td>
                                    <td class="fw-bold">
                                        <a href="{{ route('student.show', $student->id) }}" class="text-decoration-none" style="color: #1b2a4a;">
                                            {{ $student->fullname ?: trim($student->firstname . ' ' . $student->lastname) }}
                                        </a>
                                    </td>
                                    <td>{{ $student->pivot->page_number ?? '—' }}</td>
                                    <td>{{ $student->pivot->serial_number ?? '—' }}</td>
                                    <td>
                                        <input type="text"
                                               class="form-control grade-input-access coursegrade"
                                               name="coursegrade[{{ $student->id }}]"
                                               id="coursegrade{{ $student->id }}"
                                               placeholder="أدخل التقدير"
                                               value="{{ $student->pivot->coursegrade ?? '' }}"
                                               data-student-id="{{ $student->id }}"
                                               data-course-id="{{ $course->id }}">
                                    </td>
                                    <td>
                                        <span class="status-badge {{ $hasGrade ? 'has-grade' : 'no-grade' }}">
                                            <i class="fas {{ $hasGrade ? 'fa-check-circle' : 'fa-exclamation-circle' }}"></i>
                                            {{ $hasGrade ? 'تم التقييم' : 'غير مقيم' }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('student.show', $student->id) }}" class="table-action-btn view-btn">
                                            <i class="fas fa-user"></i> عرض
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">
                                        <div class="empty-state-modern">
                                            <i class="fas fa-user-slash"></i>
                                            <h5>لا يوجد طلاب مسجلين في هذه الدورة</h5>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($course->students->count() > 0)
                    <div class="access-footer-bar">
                        <span class="text-muted">إجمالي الطلاب: {{ $course->students->count() }}</span>
                        <button type="button" class="btn-acc btn-acc-success save-course-grades" data-course-id="{{ $course->id }}">
                            <i class="fas fa-save"></i> حفظ جميع التقديرات
                        </button>
                    </div>
                @endif
            </div>

        </div>
    @else
        <div class="access-card p-4 text-center">
            <div class="empty-state-modern">
                <i class="fas fa-exclamation-circle"></i>
                <h5>الدورة غير موجودة</h5>
                <p>الرجاء التأكد من الرابط</p>
            </div>
        </div>
    @endif

</div>
@endsection

@section('js')
<script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>
<script>
$(document).ready(function () {
    $('.save-course-grades').on('click', function () {
        var $button = $(this);
        var courseId = $button.data('course-id');
        var $inputs = $('.coursegrade[data-course-id="' + courseId + '"]');
        var gradesData = {};
        var hasGrades = false;

        $inputs.each(function () {
            var studentId = $(this).data('student-id');
            var grade = $(this).val().trim();
            if (grade !== '') {
                gradesData[studentId] = grade;
                hasGrades = true;
            }
        });

        if (!hasGrades) {
            showNotification('يرجى إدخال التقديرات أولاً.', 'warning');
            return;
        }

        $('.save-course-grades').html('<i class="fas fa-spinner fa-spin"></i> جاري الحفظ...').prop('disabled', true);

        $.ajax({
            url: "{{ route('save.all.coursegrades') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                grades: gradesData,
                course_id: courseId
            },
            success: function (response) {
                if (response.success) {
                    $inputs.each(function () {
                        var studentId = $(this).data('student-id');
                        if (gradesData[studentId] !== undefined) {
                            var $el = $(this);
                            $el.addClass('saved');
                            $el.closest('tr').find('.status-badge')
                                .removeClass('no-grade')
                                .addClass('has-grade')
                                .html('<i class="fas fa-check-circle"></i> تم التقييم');
                            setTimeout(function () { $el.removeClass('saved'); }, 2000);
                        }
                    });
                    showNotification('تم حفظ جميع التقديرات بنجاح!', 'success');
                } else {
                    showNotification('حدث خطأ أثناء حفظ التقديرات.', 'error');
                }
            },
            error: function (xhr) {
                showNotification('حدث خطأ أثناء حفظ التقديرات.', 'error');
                console.error(xhr);
            },
            complete: function () {
                $('.save-course-grades').html('<i class="fas fa-save"></i> حفظ جميع التقديرات').prop('disabled', false);
            }
        });
    });

    function showNotification(message, type) {
        var alertClass = type === 'success' ? 'alert-success' :
                        type === 'warning' ? 'alert-warning' : 'alert-danger';
        var icon = type === 'success' ? 'fa-check-circle' :
                   type === 'warning' ? 'fa-exclamation-triangle' : 'fa-exclamation-circle';

        var notification = $('<div class="alert-modern ' + alertClass + ' alert-dismissible fade show" role="alert" style="position: fixed; top: 16px; left: 16px; z-index: 9999; min-width: 280px;">' +
            '<i class="fas ' + icon + '"></i>' +
            '<span>' + message + '</span>' +
            '<button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>' +
            '</div>');

        $('body').append(notification);
        setTimeout(function () {
            notification.fadeOut('slow', function () { $(this).remove(); });
        }, 4000);
    }

    setTimeout(function () {
        $('.alert-modern').fadeOut('slow');
    }, 5000);

    $('.coursegrade').on('keypress', function (e) {
        if (e.which === 13) {
            e.preventDefault();
            $('.save-course-grades').first().click();
        }
    });
});
</script>
@endsection
