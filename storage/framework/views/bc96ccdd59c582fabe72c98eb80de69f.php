<?php $__env->startSection('title', 'الدورات المنتهية'); ?>

<?php $__env->startSection('css'); ?>
<?php echo $__env->make('partials.access_styles', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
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

    <div class="access-shell">

        
        <div class="access-ribbon">
            <div class="access-ribbon-title">
                <h5>
                    <i class="fas fa-check-double"></i>
                    الدورات المنتهية
                </h5>
                <span class="access-pill">
                    <i class="fas fa-book"></i>
                    المعروض: <?php echo e($courses->count()); ?> / الإجمالي: <?php echo e(method_exists($courses, 'total') ? $courses->total() : $courses->count()); ?>

                </span>
                <span class="access-pill">
                    <i class="fas fa-chalkboard-teacher"></i> المدرسين: <?php echo e($teachers->count()); ?>

                </span>
                <span class="access-pill">
                    <i class="fas fa-layer-group"></i> المواد: <?php echo e($subjects->count()); ?>

                </span>
            </div>

            <div class="access-ribbon-actions">
                <input type="text" id="searchCourseNumber" class="form-control access-search-input" style="width: 115px;" placeholder="رقم الدورة..." value="<?php echo e(request('course_number')); ?>">
                <input type="text" id="searchCourseName" class="form-control access-search-input" style="width: 165px;" placeholder="اسم الدورة..." value="<?php echo e(request('course_name')); ?>">

                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('بحث برقم الشهادة')): ?>
                    <a href="<?php echo e(route('courses.searchPage', 0)); ?>" class="btn-acc btn-acc-primary">
                        <i class="fas fa-certificate"></i> برقم الشهادة
                    </a>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('بحث برقم الصفحة')): ?>
                    <a href="<?php echo e(route('students.search')); ?>" class="btn-acc btn-acc-success">
                        <i class="fas fa-file"></i> برقم الصفحة
                    </a>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('بحث بالاسم')): ?>
                    <a href="<?php echo e(route('students.searchByName')); ?>" class="btn-acc btn-acc-warning">
                        <i class="fas fa-search"></i> بالاسم
                    </a>
                <?php endif; ?>
            </div>
        </div>

        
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
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('اضافة رقم صفحة')): ?>
                                <th style="width: 150px;">تحديث رقم الصفحة</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody id="completedCoursesBody">
                        <?php $__empty_1 = true; $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $subjectName = $subjects->where('id', $course->subject_id)->first()->name ?? $course->subject_name ?? null;
                                $teacher = $teachers->where('id', $course->teacher_id)->first();
                                $pageNumber = $course->students->first()->pivot->page_number ?? null;
                            ?>
                            <tr class="row-clickable" data-url="<?php echo e(route('showcourse', ['id' => $course->id])); ?>">
                                <td class="text-muted"><?php echo e($loop->iteration); ?></td>
                                <td class="fw-bold">
                                    <a href="<?php echo e(route('showcourse', ['id' => $course->id])); ?>" class="text-decoration-none" style="color: #1b2a4a;">
                                        <?php echo e($subjectName ?: 'غير محدد'); ?>

                                    </a>
                                </td>
                                <td><?php echo e($teacher->name ?? '—'); ?></td>
                                <td><?php echo e($course->start_date ?? '—'); ?></td>
                                <td><?php echo e($course->end_date ?? '—'); ?></td>
                                <td><?php echo e($course->start_hour ?? '—'); ?></td>
                                <td><?php echo e($course->end_hour ?? '—'); ?></td>
                                <td><strong><?php echo e($course->price ? number_format($course->price) : '—'); ?></strong></td>
                                <td><?php echo e($course->num_of_session ?? '—'); ?></td>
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
                                    <?php if($pageNumber): ?>
                                        <span class="status-badge success"><?php echo e($pageNumber); ?></span>
                                    <?php else: ?>
                                        <span class="status-badge warning">غير محدد</span>
                                    <?php endif; ?>
                                </td>
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('اضافة رقم صفحة')): ?>
                                    <td>
                                        <form action="<?php echo e(route('courses.assignPageNumbers')); ?>" method="POST" class="d-inline-flex gap-1 align-items-center">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="course_id" value="<?php echo e($course->id); ?>">
                                            <input type="number" name="page_number" class="form-control mini-input" placeholder="الرقم" required min="0">
                                            <button type="submit" class="table-action-btn btn-success-sm">
                                                <i class="fas fa-save"></i> حفظ
                                            </button>
                                        </form>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="12">
                                    <div class="empty-state-modern">
                                        <i class="fas fa-inbox"></i>
                                        <h5>لا توجد دورات حالياً</h5>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="access-footer-bar">
                <span class="text-muted">
                    عرض <?php echo e($courses->firstItem() ?? 0); ?> – <?php echo e($courses->lastItem() ?? 0); ?> من أصل <?php echo e(method_exists($courses, 'total') ? $courses->total() : $courses->count()); ?>

                </span>
                <div>
                    <?php echo e($courses->appends(request()->all())->links()); ?>

                </div>
            </div>
        </div>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\wanli\Desktop\mic\resources\views/course/completed.blade.php ENDPATH**/ ?>