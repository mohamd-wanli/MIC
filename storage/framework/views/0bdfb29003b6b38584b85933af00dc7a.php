<?php $__env->startSection('title', 'تفاصيل الدورة'); ?>

<?php $__env->startSection('css'); ?>
<?php echo $__env->make('partials.access_styles', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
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
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid px-2 px-md-3">

    <?php if(session('success')): ?>
        <div class="alert-modern alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i>
            <span><?php echo e(session('success')); ?></span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if(session('delete')): ?>
        <div class="alert-modern alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-trash-alt"></i>
            <span><?php echo e(session('delete')); ?></span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert-modern alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle"></i>
            <span><?php echo e(session('error')); ?></span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if($course): ?>
        <?php
            $subject = $subjects->where('id', $course->subject_id)->first();
            $teacher = $teachers->where('id', $course->teacher_id)->first();
        ?>

        <div class="access-shell course-body-modern" id="course-<?php echo e($course->id); ?>">

            
            <div class="access-ribbon">
                <div class="access-ribbon-title">
                    <a href="<?php echo e(route('showcourses')); ?>" class="btn-acc btn-acc-light">
                        <i class="fas fa-arrow-right"></i> الدورات
                    </a>
                    <h5>
                        <i class="fas fa-graduation-cap"></i>
                        <?php echo e($subject->name ?? $course->subject_name ?? 'دورة'); ?>

                        <span class="access-pill">#<?php echo e($course->coursenumber); ?></span>
                    </h5>
                    <?php if($teacher): ?>
                        <span class="access-pill">
                            <i class="fas fa-chalkboard-teacher"></i> <?php echo e($teacher->name); ?>

                        </span>
                    <?php endif; ?>
                    <span class="access-pill">
                        <i class="fas fa-users"></i> الطلاب: <?php echo e($course->students->count()); ?>

                    </span>
                </div>

                <div class="access-ribbon-actions">
                    <?php if($course->students->count() > 0): ?>
                        <button type="button" class="btn-acc btn-acc-success save-course-grades" data-course-id="<?php echo e($course->id); ?>">
                            <i class="fas fa-save"></i> حفظ جميع التقديرات
                        </button>
                    <?php endif; ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('تعديل دورة')): ?>
                        <a href="<?php echo e(route('editcourse', ['id' => $course->id])); ?>" class="btn-acc btn-acc-warning">
                            <i class="fas fa-edit"></i> تعديل الدورة
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            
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
                        <span class="val"><?php echo e($course->price ? number_format($course->price) . ' ل.س' : '—'); ?></span>
                    </div>
                    <div class="course-meta-box">
                        <span class="lbl">عدد الجلسات</span>
                        <span class="val"><?php echo e($course->num_of_session ?? '—'); ?></span>
                    </div>
                    <div class="course-meta-box">
                        <span class="lbl">تاريخ البداية</span>
                        <span class="val"><?php echo e($course->start_date ?? '—'); ?></span>
                    </div>
                    <div class="course-meta-box">
                        <span class="lbl">تاريخ النهاية</span>
                        <span class="val"><?php echo e($course->end_date ?? '—'); ?></span>
                    </div>
                    <div class="course-meta-box">
                        <span class="lbl">التوقيت</span>
                        <span class="val"><?php echo e($course->start_hour ?? '—'); ?> - <?php echo e($course->end_hour ?? '—'); ?></span>
                    </div>
                    <div class="course-meta-box">
                        <span class="lbl">أيام الدورة</span>
                        <span class="val">
                            <?php if($course->days_of_course): ?>
                                <?php $__currentLoopData = explode(',', $course->days_of_course); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span class="day-tag-modern"><?php echo e(trim($day)); ?></span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </span>
                    </div>
                </div>
            </div>

            
            <div class="access-card">
                <div class="access-card-header">
                    <span class="access-card-title">
                        <i class="fas fa-users text-primary"></i>
                        قائمة الطلاب والتقديرات (<?php echo e($course->students->count()); ?>)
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
                            <?php $__empty_1 = true; $__currentLoopData = $course->students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php $hasGrade = !empty($student->pivot->coursegrade); ?>
                                <tr>
                                    <td class="text-muted"><?php echo e($loop->iteration); ?></td>
                                    <td class="fw-bold">
                                        <a href="<?php echo e(route('student.show', $student->id)); ?>" class="text-decoration-none" style="color: #1b2a4a;">
                                            <?php echo e($student->fullname ?: trim($student->firstname . ' ' . $student->lastname)); ?>

                                        </a>
                                    </td>
                                    <td><?php echo e($student->pivot->page_number ?? '—'); ?></td>
                                    <td><?php echo e($student->pivot->serial_number ?? '—'); ?></td>
                                    <td>
                                        <input type="text"
                                               class="form-control grade-input-access coursegrade"
                                               name="coursegrade[<?php echo e($student->id); ?>]"
                                               id="coursegrade<?php echo e($student->id); ?>"
                                               placeholder="أدخل التقدير"
                                               value="<?php echo e($student->pivot->coursegrade ?? ''); ?>"
                                               data-student-id="<?php echo e($student->id); ?>"
                                               data-course-id="<?php echo e($course->id); ?>">
                                    </td>
                                    <td>
                                        <span class="status-badge <?php echo e($hasGrade ? 'has-grade' : 'no-grade'); ?>">
                                            <i class="fas <?php echo e($hasGrade ? 'fa-check-circle' : 'fa-exclamation-circle'); ?>"></i>
                                            <?php echo e($hasGrade ? 'تم التقييم' : 'غير مقيم'); ?>

                                        </span>
                                    </td>
                                    <td>
                                        <a href="<?php echo e(route('student.show', $student->id)); ?>" class="table-action-btn view-btn">
                                            <i class="fas fa-user"></i> عرض
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="7">
                                        <div class="empty-state-modern">
                                            <i class="fas fa-user-slash"></i>
                                            <h5>لا يوجد طلاب مسجلين في هذه الدورة</h5>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if($course->students->count() > 0): ?>
                    <div class="access-footer-bar">
                        <span class="text-muted">إجمالي الطلاب: <?php echo e($course->students->count()); ?></span>
                        <button type="button" class="btn-acc btn-acc-success save-course-grades" data-course-id="<?php echo e($course->id); ?>">
                            <i class="fas fa-save"></i> حفظ جميع التقديرات
                        </button>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    <?php else: ?>
        <div class="access-card p-4 text-center">
            <div class="empty-state-modern">
                <i class="fas fa-exclamation-circle"></i>
                <h5>الدورة غير موجودة</h5>
                <p>الرجاء التأكد من الرابط</p>
            </div>
        </div>
    <?php endif; ?>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>
<script src="<?php echo e(asset('assets/js/jquery-3.6.0.min.js')); ?>"></script>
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
            url: "<?php echo e(route('save.all.coursegrades')); ?>",
            type: "POST",
            data: {
                _token: "<?php echo e(csrf_token()); ?>",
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\wanli\Desktop\mic\resources\views/course/show_course.blade.php ENDPATH**/ ?>