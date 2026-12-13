<?php $__env->startSection('title', 'الدورات قيد العمل'); ?>

<?php $__env->startSection('css'); ?>
<?php echo $__env->make('partials.access_styles', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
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

    <?php if(session('error')): ?>
        <div class="alert-modern alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle"></i>
            <span><?php echo e(session('error')); ?></span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php
        $selectedCourses = $courses->whereIn('id', session('selected_courses', []));
        $totalStudentsCount = $selectedCourses->sum(fn($c) => $c->students->count());
    ?>

    <div class="access-shell">

        
        <div class="access-ribbon">
            <div class="access-ribbon-title">
                <h5>
                    <i class="fas fa-tasks"></i>
                    الدورات قيد العمل
                </h5>
                <span class="access-pill">
                    <i class="fas fa-book"></i> الدورات: <?php echo e($selectedCourses->count()); ?>

                </span>
                <span class="access-pill">
                    <i class="fas fa-users"></i> الطلاب: <?php echo e($totalStudentsCount); ?>

                </span>
            </div>

            <div class="access-ribbon-actions">
                <a href="<?php echo e(route('showcourses')); ?>" class="btn-acc btn-acc-light">
                    <i class="fas fa-list"></i> كل الدورات
                </a>
                <a href="<?php echo e(route('students.search')); ?>" class="btn-acc btn-acc-primary">
                    <i class="fas fa-search"></i> بحث برقم الصفحة
                </a>
            </div>
        </div>

        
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
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('تفاصيل دورة قيد العمل')): ?>
                                <th style="min-width: 170px;">الإجراءات</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $selectedCourses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $start_date = \Carbon\Carbon::parse($course->start_date)->startOfDay();
                                $today = \Carbon\Carbon::now()->startOfDay();
                                $diff_days = $start_date->diffInDays($today);
                                $warning = $diff_days >= 10;
                                $subject = $subjects->firstWhere('id', $course->subject_id);
                                $teacher = $teachers->firstWhere('id', $course->teacher_id);
                                $studentsCount = $course->students->count();
                            ?>

                            <tr class="<?php echo e($warning ? 'warning-row' : ''); ?>">
                                <td class="fw-bold"><?php echo e($subject->name ?? $course->subject_name ?? '—'); ?></td>
                                <td><?php echo e($teacher->name ?? '—'); ?></td>
                                <td><?php echo e($course->start_date); ?></td>
                                <td><?php echo e($course->end_date); ?></td>
                                <td><?php echo e($course->start_hour); ?></td>
                                <td><?php echo e($course->end_hour); ?></td>
                                <td><span class="status-badge info"><?php echo e($studentsCount); ?></span></td>
                                <td><strong style="color: #4f46e5;"><?php echo e($course->coursenumber); ?></strong></td>
                                <td>
                                    <?php if($course->days_of_course): ?>
                                        <?php $__currentLoopData = explode(',', $course->days_of_course); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <span class="day-tag-modern"><?php echo e(trim($day)); ?></span>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php else: ?>
                                        —
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($warning): ?>
                                        <span class="status-badge danger">مرّ <?php echo e($diff_days); ?> يوم</span>
                                    <?php else: ?>
                                        <span class="status-badge success"><?php echo e($diff_days); ?> يوم</span>
                                    <?php endif; ?>
                                </td>
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('تفاصيل دورة قيد العمل')): ?>
                                    <td>
                                        <button type="button" class="table-action-btn view-btn" onclick="toggleDetails(<?php echo e($course->id); ?>)">
                                            <i class="fas fa-users"></i> تفاصيل
                                        </button>

                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('اضافة رقم صفحة')): ?>
                                            <button type="button" class="table-action-btn page-btn" onclick="togglePageForm(<?php echo e($course->id); ?>)">
                                                <i class="fas fa-file-alt"></i> رقم صفحة
                                            </button>

                                            <div id="page-form-<?php echo e($course->id); ?>" class="page-form-inline" style="display:none;">
                                                <form action="<?php echo e(route('courses.assignPageNumbers')); ?>" method="POST" class="d-inline-flex gap-1 align-items-center">
                                                    <?php echo csrf_field(); ?>
                                                    <input type="hidden" name="course_id" value="<?php echo e($course->id); ?>">
                                                    <input type="number" name="page_number" class="form-control mini-input" placeholder="الصفحة" required min="1">
                                                    <button type="submit" class="table-action-btn btn-success-sm">
                                                        <i class="fas fa-save"></i> حفظ
                                                    </button>
                                                </form>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                <?php endif; ?>
                            </tr>

                            <tr id="details-<?php echo e($course->id); ?>" style="display: none;">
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
                                                <?php $__empty_2 = true; $__currentLoopData = $course->students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                                    <tr>
                                                        <td><?php echo e($loop->iteration); ?></td>
                                                        <td class="fw-bold">
                                                            <a href="<?php echo e(route('student.show', $student->id)); ?>" class="text-decoration-none" style="color: #1b2a4a;">
                                                                <?php echo e($student->fullname); ?>

                                                            </a>
                                                        </td>
                                                        <td style="direction: ltr; font-family: monospace;"><?php echo e($student->extrastudent->mobile ?? '—'); ?></td>
                                                        <td><?php echo e($student->extrastudent->mothername ?? '—'); ?></td>
                                                        <td style="font-family: monospace; color: #4f46e5;"><?php echo e($student->national_number ?? '—'); ?></td>
                                                        <td><?php echo e($student->extrastudent->nationality ?? '—'); ?></td>
                                                        <td><?php echo e($student->extrastudent->date_of_birth ?? '—'); ?></td>
                                                    </tr>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                                    <tr>
                                                        <td colspan="7" class="text-muted py-2">لا يوجد طلاب مسجلين في هذه الدورة</td>
                                                    </tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="11">
                                    <div class="empty-state-modern">
                                        <i class="fas fa-inbox"></i>
                                        <h5>لا توجد دورات قيد العمل</h5>
                                        <p>قم بتحديد دورات من قائمة الدورات لعرضها هنا</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\wanli\Desktop\mic\resources\views/course/active.blade.php ENDPATH**/ ?>