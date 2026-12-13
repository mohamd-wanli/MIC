<?php $__env->startSection('title', 'قائمة الدورات'); ?>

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
                    <i class="fas fa-graduation-cap"></i>
                    قائمة الدورات
                </h5>
                <span class="access-pill">
                    <i class="fas fa-book"></i>
                    المعروض: <?php echo e($courses->count()); ?> / الإجمالي: <?php echo e(method_exists($courses, 'total') ? $courses->total() : $courses->count()); ?>

                </span>
                <span class="access-pill">
                    <i class="fas fa-check-square"></i>
                    المحددة: <strong id="selectedCount">0</strong>
                </span>
            </div>

            <div class="access-ribbon-actions">
                <input type="text" id="searchCourseNumber" class="form-control access-search-input" style="width: 120px;" placeholder="رقم الدورة..." value="<?php echo e(request('course_number')); ?>">
                <input type="text" id="searchCourseName" class="form-control access-search-input" style="width: 170px;" placeholder="اسم المادة..." value="<?php echo e(request('course_name')); ?>">

                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('اضافة دورة')): ?>
                    <a href="<?php echo e(url('/courses/create')); ?>" class="btn-acc btn-acc-primary">
                        <i class="fas fa-plus-circle"></i> إضافة دورة
                    </a>
                <?php endif; ?>

                <button type="submit" form="selectedCoursesForm" class="btn-acc btn-acc-success" id="saveSelectedBtn">
                    <i class="fas fa-save"></i> حفظ المحددة
                </button>
            </div>
        </div>

        
        <form id="selectedCoursesForm" method="POST" action="<?php echo e(route('saveSelectedCourses')); ?>">
            <?php echo csrf_field(); ?>
            <div class="access-card">
                <div class="access-card-header">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <span class="access-card-title">
                            <i class="fas fa-table text-primary"></i>
                            جدول الدورات
                        </span>
                        <button type="button" class="table-action-btn btn-primary-sm" id="selectAllBtn">
                            <i class="fas fa-check-double"></i> تحديد الكل
                        </button>
                        <button type="button" class="table-action-btn btn-warning-sm" id="deselectAllBtn">
                            <i class="fas fa-times"></i> إلغاء التحديد
                        </button>
                        <button type="button" class="table-action-btn" id="invertSelectionBtn" style="background:#475569;color:#fff;">
                            <i class="fas fa-exchange-alt"></i> عكس التحديد
                        </button>
                    </div>
                    <span style="font-size: 0.7rem; color: #64748b;">
                        انقر مرتين على أي صف لفتح تفاصيل الدورة وإدخال التقديرات
                    </span>
                </div>

                <div class="access-sheet-scroll sheet-full">
                    <table class="access-table" id="coursesTable">
                        <thead>
                            <tr>
                                <th style="width: 45px;">تحديد</th>
                                <th>القسم</th>
                                <th>المادة</th>
                                <th>رقم الدورة</th>
                                <th>رقم الصفحة</th>
                                <th>تاريخ البداية</th>
                                <th>أيام الدورة</th>
                                <th style="min-width: 190px;">العمليات</th>
                            </tr>
                        </thead>
                        <tbody id="coursesBody">
                            <?php echo $__env->make('course.partials.table_body', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        </tbody>
                    </table>
                </div>

                <div class="access-footer-bar">
                    <span class="text-muted">
                        عرض <?php echo e($courses->firstItem() ?? 0); ?> – <?php echo e($courses->lastItem() ?? 0); ?> من أصل <?php echo e(method_exists($courses, 'total') ? $courses->total() : $courses->count()); ?>

                    </span>
                    <div id="pagination-container">
                        <?php echo e($courses->appends(request()->all())->links()); ?>

                    </div>
                </div>
            </div>
        </form>

    </div>
</div>

<?php $__env->startSection('js'); ?>
<script>
document.addEventListener("DOMContentLoaded", function () {
    var coursesBody = document.getElementById('coursesBody');

    function updateSelectedCount() {
        var checked = document.querySelectorAll('.course-checkbox:checked').length;
        var el = document.getElementById('selectedCount');
        if (el) el.textContent = checked;
    }

    updateSelectedCount();

    document.getElementById('selectAllBtn')?.addEventListener('click', function () {
        document.querySelectorAll('.course-checkbox').forEach(function (cb) { cb.checked = true; });
        updateSelectedCount();
    });

    document.getElementById('deselectAllBtn')?.addEventListener('click', function () {
        document.querySelectorAll('.course-checkbox').forEach(function (cb) { cb.checked = false; });
        updateSelectedCount();
    });

    document.getElementById('invertSelectionBtn')?.addEventListener('click', function () {
        document.querySelectorAll('.course-checkbox').forEach(function (cb) { cb.checked = !cb.checked; });
        updateSelectedCount();
    });

    function showNotification(message, type) {
        var alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        var icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
        var notification = document.createElement('div');
        notification.className = `alert-modern ${alertClass} alert-dismissible fade show`;
        notification.style.cssText = 'position: fixed; top: 16px; left: 16px; z-index: 9999; min-width: 280px;';
        notification.innerHTML = `<i class="fas ${icon}"></i><span>${message}</span><button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>`;
        document.body.appendChild(notification);
        setTimeout(function () {
            notification.style.transition = 'opacity 0.4s ease';
            notification.style.opacity = '0';
            setTimeout(function () { notification.remove(); }, 400);
        }, 4000);
    }

    // Event delegation on #coursesBody so AJAX results & pagination always keep delete, checkboxes, and dblclick working
    if (coursesBody) {
        coursesBody.addEventListener('change', function (e) {
            if (e.target.classList.contains('course-checkbox')) {
                updateSelectedCount();
            }
        });

        coursesBody.addEventListener('dblclick', function (e) {
            if (e.target.closest('a, button, input')) return;
            var row = e.target.closest('tr.row-clickable');
            if (row && row.dataset.url) {
                window.location.href = row.dataset.url;
            }
        });

        coursesBody.addEventListener('click', function (e) {
            var btn = e.target.closest('.delete-course');
            if (!btn) return;

            var courseId = btn.getAttribute('data-id');
            var row = btn.closest('tr');

            if (!confirm("⚠️ هل أنت متأكد من حذف هذه الدورة؟\nلا يمكن التراجع عن هذا الإجراء!")) {
                return;
            }

            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            btn.disabled = true;

            fetch(`/course/delete/${courseId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    row.style.transition = 'opacity 0.25s ease';
                    row.style.opacity = '0';
                    setTimeout(function () {
                        row.remove();
                        updateSelectedCount();
                        if (document.querySelectorAll('#coursesBody tr').length === 0) {
                            location.reload();
                        }
                        showNotification('✅ ' + data.message, 'success');
                    }, 250);
                } else {
                    alert('❌ ' + data.message);
                    btn.innerHTML = '<i class="fas fa-trash-alt"></i> حذف';
                    btn.disabled = false;
                }
            })
            .catch(function (error) {
                alert('❌ حدث خطأ أثناء حذف الدورة!');
                btn.innerHTML = '<i class="fas fa-trash-alt"></i> حذف';
                btn.disabled = false;
                console.error(error);
            });
        });
    }

    // AJAX Search with Debounce
    var searchNumber = document.getElementById('searchCourseNumber');
    var searchName = document.getElementById('searchCourseName');
    var searchTimeout;

    function loadCourses(url) {
        if (!url) {
            var params = new URLSearchParams();
            if (searchNumber.value.trim()) params.append('course_number', searchNumber.value.trim());
            if (searchName.value.trim()) params.append('course_name', searchName.value.trim());
            url = window.location.pathname + '?' + params.toString();
        }

        fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('coursesBody').innerHTML = data.table_body;
            document.getElementById('pagination-container').innerHTML = data.pagination;
            updateSelectedCount();
            if (url !== window.location.href) {
                history.pushState(null, '', url);
            }
        })
        .catch(error => console.error('Error loading courses:', error));
    }

    if (searchNumber && searchName) {
        [searchNumber, searchName].forEach(function (input) {
            input.addEventListener('input', function () {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(function () { loadCourses(); }, 400);
            });
        });
    }

    document.addEventListener('click', function (e) {
        var target = e.target.closest('#pagination-container a');
        if (target) {
            e.preventDefault();
            loadCourses(target.href);
        }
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\wanli\Desktop\mic\resources\views/course/show_courses.blade.php ENDPATH**/ ?>