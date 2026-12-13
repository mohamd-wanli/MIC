<?php $__env->startSection('title', 'قائمة الطلاب'); ?>

<?php $__env->startSection('css'); ?>
<?php echo $__env->make('partials.access_styles', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid px-2 px-md-3">

    <?php if(session()->has('Add')): ?>
        <div class="alert-modern alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i>
            <span><?php echo e(session()->get('Add')); ?></span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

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

    <div class="access-shell">

        
        <div class="access-ribbon">
            <div class="access-ribbon-title">
                <h5>
                    <i class="fas fa-users"></i>
                    قائمة الطلاب
                </h5>
                <span class="access-pill">
                    <i class="fas fa-user-graduate"></i>
                    المعروض: <?php echo e($students->count()); ?> / الإجمالي: <?php echo e(method_exists($students, 'total') ? $students->total() : $students->count()); ?>

                </span>
                <span class="access-pill">
                    <i class="fas fa-calendar-alt"></i>
                    <?php echo e(date('Y-m-d')); ?>

                </span>
            </div>

            <div class="access-ribbon-actions">
                <form method="GET" action="<?php echo e(route('student.index')); ?>" class="search-box-modern d-flex align-items-center gap-1">
                    <input type="text"
                           name="search"
                           class="form-control access-search-input"
                           style="width: 240px;"
                           placeholder="ابحث بالاسم، الكنية، الرقم الوطني..."
                           value="<?php echo e(request('search')); ?>">
                    <button type="submit" class="btn-acc btn-acc-light" title="بحث">
                        <i class="fas fa-search"></i>
                    </button>
                </form>

                <a href="<?php echo e(route('student.create')); ?>" class="btn-acc btn-acc-primary">
                    <i class="fas fa-plus-circle"></i> إضافة طالب جديد
                </a>
                <a href="<?php echo e(route('student.index')); ?>" class="btn-acc btn-acc-success">
                    <i class="fas fa-sync-alt"></i> تحديث
                </a>
            </div>
        </div>

        
        <div class="access-card">
            <div class="access-card-header">
                <span class="access-card-title">
                    <i class="fas fa-table text-primary"></i>
                    جدول الطلاب
                </span>
                <span style="font-size: 0.7rem; color: #64748b;">
                    انقر مرتين على أي صف لفتح ملف الطالب مباشرة
                </span>
            </div>

            <div class="access-sheet-scroll sheet-full">
                <table class="access-table" id="studentsTable">
                    <thead>
                        <tr>
                            <th style="width: 45px;">#</th>
                            <th>الاسم الأول</th>
                            <th>اسم الأب</th>
                            <th>الكنية</th>
                            <th>الاسم الكامل</th>
                            <th>الرقم الوطني</th>
                            <th>العمر والأهلية</th>
                            <th style="width: 90px;">العمليات</th>
                        </tr>
                    </thead>
                    <tbody id="studentsBody">
                        <?php $__empty_1 = true; $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php $age = $student->getAge(); ?>
                            <tr class="row-clickable" data-url="<?php echo e(route('student.show', $student->id)); ?>">
                                <td class="text-muted"><?php echo e($loop->iteration); ?></td>
                                <td class="fw-semibold"><?php echo e($student->firstname); ?></td>
                                <td><?php echo e($student->fathername); ?></td>
                                <td><?php echo e($student->lastname); ?></td>
                                <td>
                                    <a href="<?php echo e(route('student.show', $student->id)); ?>" class="fw-bold text-decoration-none" style="color: #1b2a4a;">
                                        <?php echo e($student->fullname); ?>

                                    </a>
                                </td>
                                <td>
                                    <span style="font-family: monospace; font-weight: 700; color: #4f46e5;">
                                        <?php echo e($student->national_number ?? '—'); ?>

                                    </span>
                                </td>
                                <td>
                                    <?php if($age !== null): ?>
                                        <span class="fw-bold"><?php echo e($age); ?> سنة</span>
                                        <?php if($student->isCertificateEligible()): ?>
                                            <span class="status-badge success">مؤهل</span>
                                        <?php else: ?>
                                            <span class="status-badge danger">أقل من 15</span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="<?php echo e(route('student.show', $student->id)); ?>" class="table-action-btn view-btn">
                                        <i class="fas fa-eye"></i> تفاصيل
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="8">
                                    <div class="empty-state-modern">
                                        <i class="fas fa-inbox"></i>
                                        <h5>لا يوجد طلاب حالياً</h5>
                                        <p>قم بإضافة طالب جديد باستخدام زر "إضافة طالب جديد"</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="access-footer-bar">
                <span class="text-muted">
                    عرض <?php echo e($students->firstItem() ?? 0); ?> – <?php echo e($students->lastItem() ?? 0); ?> من أصل <?php echo e(method_exists($students, 'total') ? $students->total() : $students->count()); ?>

                </span>
                <div>
                    <?php echo e($students->appends(request()->all())->links()); ?>

                </div>
            </div>
        </div>

    </div>
</div>

<?php $__env->startSection('js'); ?>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var searchForm = document.querySelector('form.search-box-modern');
    var searchInput = searchForm ? searchForm.querySelector('input[name="search"]') : null;
    var timeout;

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            clearTimeout(timeout);
            timeout = setTimeout(function () {
                searchForm.submit();
            }, 700);
        });
    }

    document.querySelectorAll('#studentsBody tr.row-clickable').forEach(function (row) {
        row.addEventListener('dblclick', function (e) {
            if (e.target.closest('a, button, input')) return;
            var url = this.getAttribute('data-url');
            if (url) window.location.href = url;
        });
    });

    setTimeout(function () {
        document.querySelectorAll('.alert-modern').forEach(function (el) {
            el.style.transition = 'opacity 0.4s ease';
            el.style.opacity = '0';
            setTimeout(function () { el.remove(); }, 400);
        });
    }, 5000);
});
</script>
<?php $__env->stopSection(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\wanli\Desktop\mic\resources\views/student/student.blade.php ENDPATH**/ ?>