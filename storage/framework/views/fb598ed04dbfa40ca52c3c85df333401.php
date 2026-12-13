<?php $__env->startSection('title', isset($isCreating) ? 'إضافة طالب جديد' : 'ملف الطالب - ' . ($students->fullname ?? '')); ?>

<?php $__env->startSection('css'); ?>
<style>
    /* ============================================
       MICROSOFT ACCESS SINGLE-SCREEN WORKSPACE
       ============================================ */
    .access-shell {
        display: flex;
        flex-direction: column;
        gap: 8px;
        padding-bottom: 10px;
    }

    /* Compact Top Ribbon */
    .access-ribbon {
        background: linear-gradient(135deg, #1b2a4a 0%, #2c4373 100%);
        color: #ffffff;
        border-radius: 10px;
        padding: 7px 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
        box-shadow: 0 3px 10px rgba(18, 33, 64, 0.14);
    }

    .access-ribbon-title {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .access-ribbon-title h5 {
        margin: 0;
        font-size: 0.95rem;
        font-weight: 700;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .access-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.18);
        color: #ffffff;
        padding: 2px 9px;
        border-radius: 50px;
        font-size: 0.74rem;
        font-weight: 600;
        white-space: nowrap;
    }

    .access-pill.pill-success { background: rgba(25, 135, 84, 0.85); border-color: transparent; }
    .access-pill.pill-danger  { background: rgba(220, 53, 69, 0.85); border-color: transparent; }
    .access-pill.pill-warn    { background: rgba(255, 193, 7, 0.9); color: #1b2a4a; border-color: transparent; }

    .access-ribbon-actions {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .btn-acc {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 11px;
        border-radius: 6px;
        border: none;
        font-size: 0.76rem;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.15s ease;
        white-space: nowrap;
    }
    .btn-acc:hover { filter: brightness(1.06); text-decoration: none; }
    .btn-acc-light   { background: rgba(255, 255, 255, 0.18); color: #fff; border: 1px solid rgba(255,255,255,0.25); }
    .btn-acc-light:hover { color: #fff; }
    .btn-acc-primary { background: #3b82f6; color: #fff; }
    .btn-acc-primary:hover { color: #fff; }
    .btn-acc-success { background: #10b981; color: #fff; }
    .btn-acc-success:hover { color: #fff; }
    .btn-acc-danger  { background: #ef4444; color: #fff; }
    .btn-acc-danger:hover { color: #fff; }
    .btn-acc-warning { background: #f59e0b; color: #1f2937; }
    .btn-acc-warning:hover { color: #1f2937; }

    /* Access Card Containers */
    .access-card {
        background: #ffffff;
        border: 1px solid #d5dce6;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(18, 33, 64, 0.05);
        overflow: hidden;
    }

    .access-card-header {
        background: linear-gradient(180deg, #f3f6fb 0%, #e9eef6 100%);
        border-bottom: 1px solid #d5dce6;
        padding: 5px 10px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
    }

    .access-card-title {
        font-size: 0.8rem;
        font-weight: 700;
        color: #1b2a4a;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin: 0;
    }

    /* Dense 6-Column Master Form Grid */
    .access-form-grid {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 5px 8px;
        padding: 8px 10px;
        background: #fafbfd;
    }

    .acc-field {
        display: flex;
        flex-direction: column;
        gap: 2px;
        min-width: 0;
    }

    .acc-field.span-2 { grid-column: span 2; }
    .acc-field.span-4 { grid-column: span 4; }
    .acc-field.span-5 { grid-column: span 5; }
    .acc-field.span-6 { grid-column: span 6; }

    .acc-field label {
        font-size: 0.7rem;
        font-weight: 700;
        color: #475569;
        margin: 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 4px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .acc-field .form-control,
    .acc-field .form-select {
        height: 27px !important;
        min-height: 27px !important;
        padding: 2px 7px !important;
        font-size: 0.78rem !important;
        border-radius: 5px !important;
        border: 1px solid #cbd5e1 !important;
        background: #ffffff !important;
        color: #1e293b !important;
        box-shadow: none !important;
    }

    .acc-field .form-control:focus,
    .acc-field .form-select:focus {
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.16) !important;
    }

    .acc-field textarea.form-control {
        height: 28px !important;
        min-height: 28px !important;
        resize: vertical;
        line-height: 1.3;
        padding-top: 4px !important;
    }

    .acc-field textarea.form-control:focus {
        height: 54px !important;
    }

    .acc-age-inline {
        font-size: 0.66rem;
        font-weight: 700;
        padding: 0 5px;
        border-radius: 4px;
    }

    /* Access Subform Tab Strip */
    .access-tabs-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 6px;
        background: #eef2f8;
        border: 1px solid #d5dce6;
        border-radius: 8px;
        padding: 4px 8px;
    }

    .access-tab-group {
        display: flex;
        align-items: center;
        gap: 4px;
        flex-wrap: wrap;
    }

    .access-tab-btn {
        border: 1px solid transparent;
        background: transparent;
        color: #475569;
        font-size: 0.76rem;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 6px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: all 0.15s ease;
    }

    .access-tab-btn:hover {
        background: #ffffff;
        color: #1b2a4a;
    }

    .access-tab-btn.active {
        background: #1b2a4a;
        color: #ffffff;
        box-shadow: 0 1px 4px rgba(27, 42, 74, 0.25);
    }

    .access-tab-count {
        background: rgba(255, 255, 255, 0.22);
        padding: 0 6px;
        border-radius: 10px;
        font-size: 0.68rem;
    }

    .access-tab-btn:not(.active) .access-tab-count {
        background: #dbe3ef;
        color: #1e293b;
    }

    /* Inline Add Course Controls */
    .access-inline-add {
        display: flex;
        align-items: center;
        gap: 5px;
        flex-wrap: wrap;
    }

    .access-inline-add .form-control,
    .access-inline-add .form-select {
        height: 26px !important;
        padding: 2px 7px !important;
        font-size: 0.75rem !important;
        border-radius: 5px !important;
        border: 1px solid #cbd5e1 !important;
        background: #ffffff !important;
    }

    /* Datasheet Scroll Wrapper */
    .access-sheet-scroll {
        max-height: 195px;
        overflow: auto;
        background: #ffffff;
    }

    .access-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.75rem;
        margin: 0;
    }

    .access-table thead th {
        position: sticky;
        top: 0;
        z-index: 2;
        background: #f1f5f9;
        color: #1e293b;
        font-weight: 700;
        padding: 5px 6px;
        border-bottom: 2px solid #cbd5e1;
        border-left: 1px solid #e2e8f0;
        text-align: center;
        white-space: nowrap;
        font-size: 0.72rem;
    }

    .access-table tbody td {
        padding: 4px 6px;
        border-bottom: 1px solid #eef2f6;
        border-left: 1px solid #f1f5f9;
        text-align: center;
        vertical-align: middle;
        color: #1e293b;
        white-space: nowrap;
    }

    .access-table tbody tr:hover {
        background: #f0f6ff;
    }

    .access-table .mini-input {
        width: 60px !important;
        height: 23px !important;
        padding: 1px 4px !important;
        font-size: 0.73rem !important;
        text-align: center;
        border: 1px solid #cbd5e1 !important;
        border-radius: 4px !important;
    }

    /* Compact Action Chips in Tables */
    .table-action-btn {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        padding: 2px 7px;
        border-radius: 4px;
        font-size: 0.69rem;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
        margin: 1px;
        transition: filter 0.15s ease;
        white-space: nowrap;
    }
    .table-action-btn:hover { filter: brightness(0.95); text-decoration: none; }
    .table-action-btn.btn-primary-sm { background: #4f46e5; color: #fff; }
    .table-action-btn.btn-primary-sm:hover { color: #fff; }
    .table-action-btn.btn-danger-sm  { background: #dc2626; color: #fff; }
    .table-action-btn.btn-danger-sm:hover { color: #fff; }
    .table-action-btn.btn-success-sm { background: #059669; color: #fff; }
    .table-action-btn.btn-success-sm:hover { color: #fff; }
    .table-action-btn.btn-warning-sm { background: #f59e0b; color: #1f2937; }
    .table-action-btn.btn-warning-sm:hover { color: #1f2937; }

    /* Status Badges */
    .status-badge {
        padding: 2px 7px;
        border-radius: 4px;
        font-weight: 600;
        font-size: 0.69rem;
        display: inline-block;
    }
    .status-badge.success { background: #d1fae5; color: #065f46; }
    .status-badge.warning { background: #fef3c7; color: #92400e; }
    .status-badge.danger  { background: #fee2e2; color: #991b1b; }
    .status-badge.info    { background: #dbeafe; color: #1e40af; }

    /* Payment Header KPI Chips */
    .pay-kpi-strip {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }
    .pay-kpi-chip {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 5px;
        padding: 2px 8px;
        font-size: 0.72rem;
        color: #334155;
        font-weight: 600;
    }

    /* Compact Add Payment Panel */
    .access-add-payment {
        display: none;
        background: #f8fafc;
        border-bottom: 1px solid #d5dce6;
        padding: 8px 10px;
    }

    .access-add-payment .form-group-modern {
        margin-bottom: 6px;
    }

    .access-add-payment .form-group-modern label {
        font-size: 0.71rem;
        font-weight: 700;
        color: #475569;
        margin-bottom: 2px;
        display: block;
    }

    .access-add-payment .form-control,
    .access-add-payment .form-select {
        height: 29px !important;
        padding: 2px 8px !important;
        font-size: 0.78rem !important;
        border-radius: 5px !important;
        border: 1px solid #cbd5e1 !important;
    }

    /* Notes & Marks Compact Boxes */
    .notes-section {
        padding: 8px 10px;
        max-height: 220px;
        overflow-y: auto;
        background: #fafbfd;
    }

    .notes-section .note-item {
        background: #ffffff;
        padding: 6px 10px;
        border-radius: 6px;
        border: 1px solid #e2e8f0;
        border-right: 3px solid #4f46e5;
        margin-bottom: 6px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        font-size: 0.78rem;
    }

    .notes-section .note-item:last-child { margin-bottom: 0; }

    /* Compact Alerts */
    .alert-modern {
        border-radius: 8px !important;
        padding: 7px 12px !important;
        border: none !important;
        font-size: 0.8rem !important;
        font-weight: 600 !important;
        display: flex !important;
        align-items: center !important;
        gap: 8px !important;
        margin-bottom: 6px !important;
    }
    .alert-modern.alert-success { background: #d1fae5 !important; color: #065f46 !important; border-right: 4px solid #10b981 !important; }
    .alert-modern.alert-danger  { background: #fee2e2 !important; color: #991b1b !important; border-right: 4px solid #ef4444 !important; }

    /* Form Group inside Modals */
    .modal .form-group-modern { margin-bottom: 10px; }
    .modal .form-group-modern label { font-weight: 600; font-size: 0.82rem; margin-bottom: 4px; display: block; }
    .modal .form-group-modern .form-control,
    .modal .form-group-modern .form-select { height: 36px; border-radius: 8px; font-size: 0.85rem; }

    /* Responsive Breakpoints */
    @media (max-width: 1199px) {
        .access-form-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
        .acc-field.span-5 { grid-column: span 3; }
        .acc-field.span-6 { grid-column: span 3; }
    }

    @media (max-width: 767px) {
        .access-form-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .acc-field.span-2,
        .acc-field.span-4,
        .acc-field.span-5,
        .acc-field.span-6 {
            grid-column: span 2;
        }
        .access-sheet-scroll {
            max-height: 280px;
        }
    }

    .student-search {
        position: relative;
    }

    .student-search-results {
        position: absolute;
        top: calc(100% + 4px);
        right: 0;
        z-index: 20;
        width: min(360px, 85vw);
        max-height: 320px;
        overflow-y: auto;
        background: #fff;
        border: 1px solid #d5dce6;
        border-radius: 6px;
        box-shadow: 0 8px 20px rgba(18, 33, 64, 0.18);
    }

    .student-search-result {
        display: block;
        padding: 8px 10px;
        color: #1e293b;
        text-decoration: none;
        border-bottom: 1px solid #eef2f6;
        font-size: 0.78rem;
    }

    .student-search-result:last-child {
        border-bottom: 0;
    }

    .student-search-result:hover {
        background: #f0f6ff;
        color: #1b2a4a;
    }

    .student-search-empty {
        padding: 8px 10px;
        color: #64748b;
        font-size: 0.78rem;
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid px-2 px-md-3">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    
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
                <a href="<?php echo e(url('/student')); ?>" class="btn-acc btn-acc-light">
                    <i class="fas fa-arrow-right"></i> عودة
                </a>
                <h5>
                    <i class="fas <?php echo e(isset($isCreating) ? 'fa-user-plus' : 'fa-id-card'); ?>"></i>
                    <?php if(isset($isCreating)): ?>
                        إضافة طالب جديد
                    <?php else: ?>
                        <?php echo e($students->fullname); ?>

                        <span class="access-pill">#<?php echo e($students->id); ?></span>
                    <?php endif; ?>
                </h5>

                <?php if(!isset($isCreating)): ?>
                    <?php $age = $students->getAge(); ?>
                    <?php if($age !== null): ?>
                        <span class="access-pill <?php echo e($students->isCertificateEligible() ? 'pill-success' : 'pill-danger'); ?>">
                            <?php echo e($age); ?> سنة
                            <?php echo e($students->isCertificateEligible() ? '• مؤهل للشهادة' : '• أقل من 15'); ?>

                        </span>
                    <?php else: ?>
                        <span class="access-pill pill-warn">تاريخ الميلاد غير مكتمل</span>
                    <?php endif; ?>

                    <span class="access-pill">
                        <i class="fas fa-book"></i> الدورات: <?php echo e($students->courses->count()); ?>

                    </span>
                    <span class="access-pill">
                        <i class="fas fa-coins"></i> المدفوع: <?php echo e(number_format($students->payments->sum('payment_value'))); ?> ل.س (<?php echo e($students->payments->count()); ?>)
                    </span>
                <?php endif; ?>
            </div>

            <div class="access-ribbon-actions">
                <form method="GET" action="<?php echo e(route('student.index')); ?>" class="student-search d-flex align-items-center gap-1">
                    <input type="search"
                           name="search"
                           class="form-control access-search-input"
                           placeholder="ابحث بالاسم أو الرقم..."
                           value="<?php echo e(request('search')); ?>"
                           autocomplete="off"
                           aria-label="البحث عن طالب"
                           aria-controls="studentSearchResults">
                    <button type="submit" class="btn-acc btn-acc-light" title="بحث">
                        <i class="fas fa-search"></i>
                    </button>
                    <div id="studentSearchResults" class="student-search-results" role="listbox" hidden></div>
                </form>

                <?php if(!isset($isCreating)): ?>
                    <a href="<?php echo e(route('student.create')); ?>" class="btn-acc btn-acc-primary">
                        <i class="fas fa-plus-circle"></i> إضافة طالب
                    </a>
                <?php endif; ?>

                <button type="submit" form="studentMainForm" class="btn-acc btn-acc-primary">
                    <i class="fas fa-save"></i>
                    <?php echo e(isset($isCreating) ? 'إضافة الطالب' : 'حفظ البيانات'); ?>

                </button>

                <?php if(!isset($isCreating)): ?>
                    <a href="<?php echo e(route('student.print.profile', $students->id)); ?>" target="_blank" class="btn-acc btn-acc-success">
                        <i class="fas fa-print"></i> طباعة المعلومات
                    </a>
                    <button type="button" class="btn-acc btn-acc-danger" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="<?php echo e($students->id); ?>">
                        <i class="fas fa-trash-alt"></i> حذف الطالب
                    </button>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="access-card">
            <div class="access-card-header">
                <span class="access-card-title">
                    <i class="fas fa-user text-primary"></i>
                    البيانات الشخصية للطالب
                </span>
                <span style="font-size: 0.7rem; color: #64748b;">
                    كل الحقول ظاهرة في شاشة واحدة — عدّل ثم اضغط حفظ البيانات
                </span>
            </div>

            <form id="studentMainForm"
                  method="POST"
                  enctype="multipart/form-data"
                  action="<?php echo e(isset($isCreating) ? route('student.store') : route('update_status', $students->id)); ?>">
                <?php echo csrf_field(); ?>

                <div class="access-form-grid">
                    
                    <div class="acc-field">
                        <label>الاسم الأول</label>
                        <input type="text" name="firstname" class="form-control" value="<?php echo e(old('firstname', $students->firstname)); ?>">
                    </div>
                    <div class="acc-field">
                        <label>اسم الأب</label>
                        <input type="text" name="fathername" class="form-control" value="<?php echo e(old('fathername', $students->fathername)); ?>">
                    </div>
                    <div class="acc-field">
                        <label>الكنية</label>
                        <input type="text" name="lastname" class="form-control" value="<?php echo e(old('lastname', $students->lastname)); ?>">
                    </div>
                    <div class="acc-field">
                        <label>الاسم الكامل</label>
                        <input type="text" name="fullname" class="form-control fw-bold" value="<?php echo e(old('fullname', $students->fullname)); ?>">
                    </div>

                    <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $y): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="acc-field">
                            <label>اسم الأم</label>
                            <input type="text" name="mothername" class="form-control" value="<?php echo e(old('mothername', $y->mothername)); ?>">
                        </div>
                        <div class="acc-field">
                            <label>الرقم الوطني</label>
                            <input type="text" name="national_number" class="form-control" value="<?php echo e(old('national_number', $students->national_number)); ?>">
                        </div>

                        
                        <div class="acc-field">
                            <label>مكان الولادة</label>
                            <input type="text" name="date_of_birth" class="form-control" value="<?php echo e(old('date_of_birth', $y->date_of_birth)); ?>" placeholder="مكان الولادة">
                        </div>
                        <div class="acc-field">
                            <label>
                                <span>تاريخ الميلاد</span>
                                <?php if(!isset($isCreating) && $age !== null): ?>
                                    <span class="acc-age-inline <?php echo e($students->isCertificateEligible() ? 'bg-success text-white' : 'bg-danger text-white'); ?>">
                                        <?php echo e($age); ?> س
                                    </span>
                                <?php endif; ?>
                            </label>
                            <input type="date" name="birth_date" class="form-control" value="<?php echo e(old('birth_date', $y->birth_date)); ?>">
                        </div>
                        <div class="acc-field">
                            <label>الجنسية</label>
                            <?php
                                $nationalities = [
                                    'سوري',
                                    'فلسطيني',
                                    'أردني',
                                    'لبناني',
                                    'عراقي',
                                    'مصري',
                                    'سعودي',
                                    'يمني',
                                    'كويتي',
                                    'قطري',
                                    'إماراتي',
                                    'عماني',
                                    'بحريني',
                                    'سوداني',
                                    'تركي',
                                ];
                                $selectedNationality = old('nationality', $y->nationality);
                            ?>
                            <select name="nationality" class="form-select">
                                <option value="">اختر الجنسية</option>
                                <?php if($selectedNationality && !in_array($selectedNationality, $nationalities, true)): ?>
                                    <option value="<?php echo e($selectedNationality); ?>" selected><?php echo e($selectedNationality); ?></option>
                                <?php endif; ?>
                                <?php $__currentLoopData = $nationalities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nationality): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($nationality); ?>" <?php echo e($selectedNationality === $nationality ? 'selected' : ''); ?>>
                                        <?php echo e($nationality); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="acc-field">
                            <label>الجنس</label>
                            <select name="gender" class="form-select">
                                <option value="">اختر الجنس</option>
                                <option value="أنثى" <?php echo e(old('gender', $y->gender) === 'أنثى' ? 'selected' : ''); ?>>أنثى</option>
                                <option value="ذكر" <?php echo e(old('gender', $y->gender) === 'ذكر' ? 'selected' : ''); ?>>ذكر</option>
                            </select>
                        </div>
                        <div class="acc-field">
                            <label>رقم الموبايل</label>
                            <input type="text" name="mobile" class="form-control" value="<?php echo e(old('mobile', $y->mobile)); ?>">
                        </div>
                        <div class="acc-field">
                            <label>رقم الهاتف</label>
                            <input type="text" name="telephone" class="form-control" value="<?php echo e(old('telephone', $y->telephone)); ?>">
                        </div>

                        
                        <div class="acc-field">
                            <label>المستوى الثقافي</label>
                            <input type="text" name="cultural_level" class="form-control" value="<?php echo e(old('cultural_level', $y->cultural_level)); ?>">
                        </div>
                        <div class="acc-field">
                            <label>العنوان</label>
                            <input type="text" name="address" class="form-control" value="<?php echo e(old('address', $y->address)); ?>">
                        </div>
                        <div class="acc-field">
                            <label>الاسم الأول (EN)</label>
                            <input type="text" name="engish_firstname" class="form-control" value="<?php echo e(old('engish_firstname', $y->engish_firstname)); ?>">
                        </div>
                        <div class="acc-field">
                            <label>اسم الأب (EN)</label>
                            <input type="text" name="engish_fathername" class="form-control" value="<?php echo e(old('engish_fathername', $y->engish_fathername)); ?>">
                        </div>
                        <div class="acc-field">
                            <label>الكنية (EN)</label>
                            <input type="text" name="english_lastname" class="form-control" value="<?php echo e(old('english_lastname', $y->english_lastname)); ?>">
                        </div>
                        <div class="acc-field">
                            <label>تاريخ وصول الشهادة</label>
                            <input type="date" name="print_date" class="form-control" value="<?php echo e(old('print_date', $y->print_date)); ?>">
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <?php if($data->isEmpty()): ?>
                        <div class="acc-field">
                            <label>الرقم الوطني</label>
                            <input type="text" name="national_number" class="form-control" value="<?php echo e(old('national_number', $students->national_number)); ?>">
                        </div>
                    <?php endif; ?>

                    
                    <div class="acc-field span-6">
                        <label>ملاحظات الطالب</label>
                        <textarea name="notes" class="form-control" rows="1" placeholder="أدخل أي ملاحظات حول الطالب..."><?php echo e(old('notes', optional($students->Extrastudent)->notes ?? '')); ?></textarea>
                    </div>
                </div>
            </form>
        </div>

        <?php if(!isset($isCreating)): ?>
        
        <div class="access-tabs-bar">
            <div class="access-tab-group">
                <button type="button" class="access-tab-btn active" data-access-tab="main">
                    <i class="fas fa-columns"></i> الدورات والمدفوعات معاً
                </button>
                <button type="button" class="access-tab-btn" data-access-tab="courses">
                    <i class="fas fa-book"></i> الدورات فقط
                    <span class="access-tab-count"><?php echo e($students->courses->count()); ?></span>
                </button>
                <button type="button" class="access-tab-btn" data-access-tab="payments">
                    <i class="fas fa-money-bill-wave"></i> المدفوعات فقط
                    <span class="access-tab-count"><?php echo e($students->payments->count()); ?></span>
                </button>
                <button type="button" class="access-tab-btn" data-access-tab="marks">
                    <i class="fas fa-star"></i> العلامات والمواد
                    <span class="access-tab-count"><?php echo e($students->sessions->count()); ?></span>
                </button>
                <button type="button" class="access-tab-btn" data-access-tab="notes">
                    <i class="fas fa-sticky-note"></i> ملاحظات الدفعات
                    <span class="access-tab-count"><?php echo e($students->payments->count()); ?></span>
                </button>
            </div>
            <span style="font-size: 0.72rem; color: #64748b;">
                عرض شبيه بـ Microsoft Access — البيانات الرئيسية والفرعية في نافذة واحدة
            </span>
        </div>

        
        <div class="access-card access-pane" data-pane="courses">
            <div class="access-card-header">
                <span class="access-card-title">
                    <i class="fas fa-book text-primary"></i>
                    الدورات المسجل فيها (<?php echo e($students->courses->count()); ?>)
                </span>

                
                <div class="access-inline-add">
                    <input type="number" id="course_number" class="form-control" placeholder="رقم الدورة" style="width: 105px;">
                    <select id="subject_selector" class="form-select" style="width: 185px;">
                        <option value="">أدخل رقم الدورة أولاً</option>
                    </select>
                    <button type="button" id="add_student_to_course" class="btn-acc btn-acc-success">
                        <i class="fas fa-user-plus"></i> تسجيل بدورة
                    </button>
                    <span id="status_message" style="font-size: 0.73rem; font-weight: 700;"></span>
                </div>
            </div>

            <div class="access-sheet-scroll">
                <table class="access-table">
                    <thead>
                        <tr>
                            <th>رقم الدورة</th>
                            <th>اسم الدورة</th>
                            <th>البداية</th>
                            <th>النهاية</th>
                            <th>من</th>
                            <th>إلى</th>
                            <th>السعر</th>
                            <th>الصفحة</th>
                            <th>رقم العام</th>
                            <th>التسلسل</th>
                            <th>المتبقي</th>
                            <th>الطباعة</th>
                            <th>التقدير</th>
                            <th>العمليات</th>
                        </tr>
                    </thead>
                    <tbody id="enrolled_courses">
                        <?php $__empty_1 = true; $__currentLoopData = $students->courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $totalPaid     = $students->payments->where('course_id', $course->id)->sum('payment_value');
                                $totalDiscount = $students->payments->where('course_id', $course->id)->sum('discount');
                                $remaining     = $course->price - $totalPaid - $totalDiscount;
                                $courseTitle   = $course->subject->name ?? $course->subject_name;
                            ?>
                            <tr>
                                <td><strong style="color: #4f46e5;"><?php echo e($course->coursenumber); ?></strong></td>
                                <td class="fw-semibold"><?php echo e($courseTitle); ?></td>
                                <td><?php echo e($course->start_date); ?></td>
                                <td><?php echo e($course->end_date); ?></td>
                                <td><?php echo e($course->start_hour); ?></td>
                                <td><?php echo e($course->end_hour); ?></td>
                                <td><strong><?php echo e(number_format($course->price)); ?></strong></td>
                                <td><?php echo e($course->pivot->page_number ?? '—'); ?></td>
                                <td>
                                    <form action="<?php echo e(route('update.course.year.serial', [$students->id, $course->id])); ?>" method="POST" style="display: inline-flex; gap: 3px; align-items: center;">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PUT'); ?>
                                        <input type="text" name="year_number" class="form-control mini-input"
                                               placeholder="العام"
                                               value="<?php echo e($course->pivot->year_number ?? ''); ?>">
                                        <button type="submit" class="table-action-btn btn-primary-sm">حفظ</button>
                                    </form>
                                </td>
                                <td><strong style="color: #4f46e5;"><?php echo e($course->pivot->serial_number ?? '—'); ?></strong></td>
                                <td>
                                    <?php if($totalPaid == 0 && $totalDiscount == 0): ?>
                                        <span class="status-badge danger"><?php echo e(number_format($course->price)); ?></span>
                                    <?php elseif($remaining > 0): ?>
                                        <span class="status-badge warning"><?php echo e(number_format($remaining)); ?></span>
                                    <?php else: ?>
                                        <span class="status-badge success">مسدد</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($course->pivot->printed_at): ?>
                                        <span class="status-badge success">✅ تم</span>
                                    <?php else: ?>
                                        <span class="status-badge" style="background:#e2e8f0;color:#475569;">لا</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <form action="<?php echo e(route('update.course.grade', [$students->id, $course->id])); ?>" method="POST" style="display: inline-flex; gap: 3px; align-items: center;">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PUT'); ?>
                                        <input type="text" name="coursegrade" class="form-control mini-input"
                                               placeholder="التقدير"
                                               value="<?php echo e($course->pivot->coursegrade ?? ''); ?>">
                                        <button type="submit" class="table-action-btn btn-success-sm" title="حفظ التقدير">
                                            <i class="fas fa-save"></i>
                                        </button>
                                    </form>
                                </td>
                                <td>
                                    <button type="button" class="table-action-btn btn-danger-sm" onclick="confirmDelete(<?php echo e($students->id); ?>, <?php echo e($course->id); ?>)">
                                        <i class="fas fa-trash-alt"></i> حذف
                                    </button>
                                    <button type="button" class="table-action-btn btn-primary-sm" onclick="showTransferModal(<?php echo e($students->id); ?>, <?php echo e($course->id); ?>, '<?php echo e($course->coursenumber); ?>', '<?php echo e(addslashes($courseTitle)); ?>')">
                                        <i class="fas fa-exchange-alt"></i> نقل
                                    </button>
                                    <a href="<?php echo e(route('students.profile.pdf', [$students->id, $course->id])); ?>" class="table-action-btn btn-success-sm" target="_blank">
                                        <i class="fas fa-print"></i> طباعة
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="14" style="padding: 16px; color: #94a3b8;">لا توجد دورات مسجلة لهذا الطالب</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        
        <div class="access-card access-pane" data-pane="payments">
            <div class="access-card-header">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <span class="access-card-title">
                        <i class="fas fa-money-bill-wave text-success"></i>
                        المدفوعات
                    </span>
                    <div class="pay-kpi-strip">
                        <span class="pay-kpi-chip">الإجمالي: <strong class="text-primary"><?php echo e(number_format($students->payments->sum('payment_value'))); ?> ل.س</strong></span>
                        <span class="pay-kpi-chip">العدد: <strong class="text-success"><?php echo e($students->payments->count()); ?></strong></span>
                        <span class="pay-kpi-chip">الأنواع: <strong class="text-warning"><?php echo e($students->payments->groupBy('payment_type')->count()); ?></strong></span>
                    </div>
                </div>

                <button type="button" id="addPaymentButton" class="table-action-btn btn-success-sm" style="padding: 4px 12px; font-size: 0.75rem;">
                    <i class="fas fa-plus-circle"></i> إضافة دفعة جديدة
                </button>
            </div>

            
            <div id="addPaymentForm" class="access-add-payment">
                <form id="paymentForm">
                    <?php echo csrf_field(); ?>
                    <div class="row g-2 align-items-end">
                        <div class="col-6 col-md-2">
                            <div class="form-group-modern">
                                <label for="receipt_number">رقم الوصل <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="receipt_number" required placeholder="00105">
                            </div>
                        </div>

                        <div class="col-6 col-md-2">
                            <div class="form-group-modern">
                                <label for="collected_at">تاريخ التحصيل <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="collected_at" required value="<?php echo e(date('Y-m-d')); ?>">
                            </div>
                        </div>

                        <div class="col-6 col-md-2">
                            <div class="form-group-modern">
                                <label for="paymentCategory">نوع الدفعة <span class="text-danger">*</span></label>
                                <select class="form-select" id="paymentCategory" required>
                                    <option value="course">دفعة دورة</option>
                                    <option value="certificate">دفعة شهادة</option>
                                    <option value="other">دفعة أخرى (رسوم، ...)</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-6 col-md-3" id="courseSelectWrapper">
                            <div class="form-group-modern">
                                <label for="paymentCourse">اختر الدورة <span class="text-danger" id="courseRequired">*</span></label>
                                <select class="form-select" id="paymentCourse" required>
                                    <option value="">-- اختر دورة --</option>
                                    <?php $__currentLoopData = $students->courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php $cName = $course->subject->name ?? $course->subject_name; ?>
                                        <option value="<?php echo e($course->id); ?>" data-price="<?php echo e($course->price); ?>" data-coursename="<?php echo e($cName); ?>">
                                            <?php echo e($course->coursenumber); ?> - <?php echo e($cName); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-6 col-md-3">
                            <div class="form-group-modern">
                                <label for="paymentType">نوع الدفع <span class="text-danger">*</span></label>
                                <select class="form-select" id="paymentType" required>
                                    <option value="cash">💰 نقدي</option>
                                    <option value="visa">💳 وثيقة حضور</option>
                                    <option value="bank">🏦 شهادة</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-12 col-md-5">
                            <div class="form-group-modern">
                                <label for="paymentValue">قيمة الدفعة (ل.س) <span class="text-danger">*</span></label>
                                <div class="d-flex gap-1">
                                    <select class="form-select" id="paymentValueSelect" style="flex: 0 0 42%;">
                                        <option value="">-- سعر جاهز --</option>
                                        <option value="10000">10,000</option>
                                        <option value="15000">15,000</option>
                                        <option value="20000">20,000</option>
                                        <option value="25000">25,000</option>
                                        <option value="30000">30,000</option>
                                        <option value="40000">40,000</option>
                                        <option value="50000">50,000</option>
                                        <option value="75000">75,000</option>
                                        <option value="100000">100,000</option>
                                        <option value="150000">150,000</option>
                                        <option value="200000">200,000</option>
                                        <option value="250000">250,000</option>
                                        <option value="300000">300,000</option>
                                        <option value="400000">400,000</option>
                                        <option value="500000">500,000</option>
                                        <option value="750000">750,000</option>
                                        <option value="1000000">1,000,000</option>
                                        <option value="2000000">2,000,000</option>
                                        <option value="3000000">3,000,000</option>
                                        <option value="5000000">5,000,000</option>
                                        <option value="__remaining__" id="remainingOption" style="display:none; font-weight:bold; color:#11998e;">
                                            💰 المتبقي كاملاً
                                        </option>
                                    </select>
                                    <input type="number" class="form-control fw-bold" id="paymentValue"
                                           placeholder="أدخل المبلغ" min="0" step="0.01" required inputmode="numeric"
                                           style="color:#059669 !important; border-color:#10b981 !important; text-align:center;">
                                </div>
                            </div>
                        </div>

                        <div class="col-6 col-md-2">
                            <div class="form-group-modern">
                                <label for="discount" style="color:#dc2626;">الحسم (ل.س)</label>
                                <input type="number" class="form-control" id="discount" placeholder="0" min="0" step="0.01" value="0">
                            </div>
                        </div>

                        <div class="col-6 col-md-3">
                            <div class="d-flex gap-2 align-items-center" style="margin-bottom: 6px;">
                                <span id="amountFormattedPreview" style="display:none; font-size:0.82rem; font-weight:800; color:#059669;"></span>
                                <small id="amountInWords" style="display:none; font-size:0.74rem; color:#475569; font-weight:600;"></small>
                            </div>
                        </div>

                        <div class="col-12 col-md-2 d-flex gap-1 justify-content-end" style="margin-bottom: 6px;">
                            <button type="submit" class="btn-acc btn-acc-success">
                                <i class="fas fa-save"></i> إضافة
                            </button>
                            <button type="button" class="btn-acc btn-acc-danger" id="cancelAddPayment">
                                <i class="fas fa-times"></i> إلغاء
                            </button>
                        </div>
                    </div>

                    <div id="paymentCourseInfo" class="mt-2" style="display: none;">
                        <div class="alert alert-info mb-0" style="border-radius: 6px; padding: 5px 10px; font-size: 0.78rem;">
                            <i class="fas fa-info-circle"></i>
                            <span id="courseInfoText">سعر الدورة: <strong>0</strong> ل.س | المتبقي: <strong>0</strong> ل.س</span>
                        </div>
                    </div>
                </form>
            </div>

            <div class="access-sheet-scroll">
                <table class="access-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>رقم الوصل</th>
                            <th>الدورة</th>
                            <th>المبلغ</th>
                            <th>الحسم</th>
                            <th>نوع الدفع</th>
                            <th>تاريخ التحصيل</th>
                            <th>الحالة</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody id="paymentsBody">
                        <?php $paymentCount = 1; ?>
                        <?php $__empty_1 = true; $__currentLoopData = $students->payments->sortByDesc('collected_at'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr id="payment-row-<?php echo e($payment->id); ?>">
                                <td><?php echo e($paymentCount++); ?></td>
                                <td>
                                    <?php if($payment->receipt_number): ?>
                                        <span style="font-family: monospace; font-weight: 700; color: #4f46e5;"><?php echo e($payment->receipt_number); ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo e($payment->course?->subject?->name ?? $payment->course?->subject_name ?? '—'); ?></td>
                                <td><strong><?php echo e(number_format($payment->payment_value)); ?> ل.س</strong></td>
                                <td>
                                    <?php if($payment->discount && $payment->discount > 0): ?>
                                        <span class="status-badge danger"><?php echo e(number_format($payment->discount)); ?> ل.س</span>
                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="status-badge info">
                                        <?php switch($payment->payment_type):
                                            case ('cash'): ?> 💰 نقدي <?php break; ?>
                                            <?php case ('visa'): ?> 💳 وثيقة حضور <?php break; ?>
                                            <?php case ('bank'): ?> 🏦 شهادة <?php break; ?>
                                            <?php default: ?> <?php echo e($payment->payment_type); ?>

                                        <?php endswitch; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if($payment->collected_at): ?>
                                        <?php echo e($payment->collected_at->format('Y-m-d')); ?>

                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($payment->surrendered_at): ?>
                                        <span class="status-badge success" title="تم التسليم بتاريخ <?php echo e($payment->surrendered_at->format('Y-m-d H:i')); ?>">
                                            تم التسليم
                                            <?php if($payment->surrenderedTo): ?>
                                                (<?php echo e($payment->surrenderedTo->name); ?>)
                                            <?php endif; ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="status-badge warning" title="لم يتم تسليمه للصندوق بعد">في العهدة</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <button type="button" class="table-action-btn btn-warning-sm"
                                            onclick="openEditPaymentModal({
                                                id: <?php echo e($payment->id); ?>,
                                                receipt_number: '<?php echo e(addslashes($payment->receipt_number)); ?>',
                                                collected_at: '<?php echo e($payment->collected_at ? $payment->collected_at->format('Y-m-d') : ''); ?>',
                                                payment_category: '<?php echo e($payment->payment_category ?? 'course'); ?>',
                                                course_id: '<?php echo e($payment->course_id ?? ''); ?>',
                                                payment_value: '<?php echo e($payment->payment_value); ?>',
                                                discount: '<?php echo e($payment->discount ?? 0); ?>',
                                                payment_type: '<?php echo e($payment->payment_type); ?>'
                                            })">
                                        <i class="fas fa-edit"></i> تعديل
                                    </button>
                                    <button type="button" class="table-action-btn btn-danger-sm"
                                            onclick="deletePayment(<?php echo e($payment->id); ?>, <?php echo e($students->id); ?>)">
                                        <i class="fas fa-trash-alt"></i> حذف
                                    </button>
                                    <a href="<?php echo e(route('payment.print', $payment->id)); ?>" target="_blank" class="table-action-btn btn-primary-sm">
                                        <i class="fas fa-print"></i> طباعة
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="9" style="padding: 16px; color: #94a3b8;">لا توجد مدفوعات مسجلة</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        
        <div class="access-card access-pane d-none" data-pane="marks">
            <div class="access-card-header">
                <span class="access-card-title">
                    <i class="fas fa-star text-warning"></i>
                    العلامات والمواد المقدمة (<?php echo e($students->sessions->count()); ?>)
                </span>
            </div>
            <div class="access-sheet-scroll">
                <table class="access-table">
                    <thead>
                        <tr>
                            <th>المادة</th>
                            <th>العلامة</th>
                            <th>تاريخ التقديم</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $students->sessions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $session): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($session->pivot->meter ?? '—'); ?></td>
                                <td>
                                    <span class="status-badge <?php echo e(($session->pivot->mark ?? 0) >= 50 ? 'success' : 'danger'); ?>">
                                        <?php echo e($session->pivot->mark ?? '—'); ?>

                                    </span>
                                </td>
                                <td><?php echo e($session->pivot->created_at ? $session->pivot->created_at->format('Y-m-d') : '—'); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="3" style="padding: 16px; color: #94a3b8;">لا توجد علامات مسجلة</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        
        <div class="access-card access-pane d-none" data-pane="notes">
            <div class="access-card-header">
                <span class="access-card-title">
                    <i class="fas fa-sticky-note text-primary"></i>
                    ملاحظات الدفعات
                </span>
            </div>
            <div class="notes-section">
                <?php $__empty_1 = true; $__currentLoopData = $students->payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="note-item">
                        <div>
                            <strong>الدفعة #<?php echo e($loop->iteration); ?></strong>
                            <?php if($payment->note): ?>
                                <span>— <?php echo e($payment->note); ?></span>
                            <?php else: ?>
                                <span class="text-muted">— لا توجد ملاحظات</span>
                            <?php endif; ?>
                        </div>
                        <form action="<?php echo e(route('payments.addNote', $payment->id)); ?>" method="POST" style="display: flex; gap: 6px; align-items: center;">
                            <?php echo csrf_field(); ?>
                            <input type="text" name="note" class="form-control" placeholder="أضف ملاحظة" style="width: 200px; height: 26px; font-size: 0.76rem; padding: 2px 8px;">
                            <button type="submit" class="table-action-btn btn-primary-sm">
                                <i class="fas fa-plus"></i> إضافة
                            </button>
                        </form>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-center py-3 text-muted" style="font-size: 0.8rem;">لا توجد ملاحظات</div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

    </div>
</div>


<?php if(!isset($isCreating)): ?>
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border: none; border-radius: 14px; overflow: hidden;">
            <div class="modal-header" style="background: linear-gradient(135deg, #eb3349, #f45c43); padding: 14px 20px; border: none;">
                <h5 class="modal-title" id="deleteModalLabel" style="color: #ffffff; font-weight: 700; font-size: 1rem;">
                    <i class="fas fa-exclamation-triangle"></i> تأكيد الحذف
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="filter: brightness(0) invert(1);"></button>
            </div>
            <div class="modal-body text-center p-4">
                <i class="fas fa-user-slash" style="font-size: 2.5rem; color: #dc3545; margin-bottom: 10px; display: block;"></i>
                <h6 class="fw-bold">هل أنت متأكد أنك تريد حذف هذا الطالب؟</h6>
                <p class="text-muted small mb-0">لا يمكن التراجع عن هذا الإجراء. سيتم حذف جميع بيانات الطالب.</p>
            </div>
            <div class="modal-footer" style="padding: 12px 20px;">
                <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">إلغاء</button>
                <form id="deleteForm" method="POST" action="">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-danger btn-sm px-3">
                        <i class="fas fa-trash-alt"></i> حذف
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="editPaymentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border: none; border-radius: 14px; overflow: hidden;">
            <div class="modal-header" style="background: linear-gradient(135deg, #f7971e, #ffd200); padding: 14px 20px; border: none;">
                <h5 class="modal-title" style="color: #2d3436; font-weight: 700; font-size: 1rem;">
                    <i class="fas fa-edit"></i> تعديل الدفعة
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="editPaymentForm">
                <?php echo csrf_field(); ?>
                <input type="hidden" id="edit_payment_id">

                <div class="modal-body p-3">
                    <div class="row g-2">
                        <div class="col-md-4">
                            <div class="form-group-modern">
                                <label>رقم الوصل <span class="text-danger">*</span></label>
                                <input type="text" id="edit_receipt_number" class="form-control" required>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group-modern">
                                <label>تاريخ التحصيل <span class="text-danger">*</span></label>
                                <input type="date" id="edit_collected_at" class="form-control" required>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group-modern">
                                <label>نوع الدفعة <span class="text-danger">*</span></label>
                                <select id="edit_payment_category" class="form-select" required>
                                    <option value="course">دفعة دورة</option>
                                    <option value="certificate">دفعة شهادة</option>
                                    <option value="other">دفعة أخرى (رسوم، ...)</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6" id="edit_course_wrapper">
                            <div class="form-group-modern">
                                <label>اختر الدورة <span class="text-danger" id="edit_course_required">*</span></label>
                                <select id="edit_course_id" class="form-select">
                                    <option value="">-- اختر دورة --</option>
                                    <?php $__currentLoopData = $students->courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($course->id); ?>">
                                            <?php echo e($course->coursenumber); ?> - <?php echo e($course->subject->name ?? $course->subject_name); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group-modern">
                                <label>قيمة الدفعة (ل.س) <span class="text-danger">*</span></label>
                                <input type="number" id="edit_payment_value" class="form-control" min="0" step="0.01" required>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group-modern">
                                <label style="color:#eb3349;"><i class="fas fa-percent"></i> الحسم (ل.س)</label>
                                <input type="number" id="edit_discount" class="form-control" min="0" step="0.01" value="0">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group-modern">
                                <label>نوع الدفع <span class="text-danger">*</span></label>
                                <select id="edit_payment_type" class="form-select" required>
                                    <option value="cash">💰 نقدي</option>
                                    <option value="visa">💳 وثيقة حضور</option>
                                    <option value="bank">🏦 شهادة</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer" style="padding: 12px 20px;">
                    <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" id="editSubmitBtn" class="btn btn-success btn-sm px-3">
                        <i class="fas fa-save"></i> حفظ التعديلات
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<?php $__env->startSection('js'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
// ==========================================
// STUDENT SEARCH
// ==========================================
var studentSearchForm = document.querySelector('.student-search');
if (studentSearchForm) {
    var studentSearchInput = studentSearchForm.querySelector('input[name="search"]');
    var studentSearchResults = document.getElementById('studentSearchResults');
    var studentSearchTimer;
    var studentSearchRequest = 0;

    studentSearchInput.addEventListener('input', function () {
        var term = this.value.trim();
        clearTimeout(studentSearchTimer);
        studentSearchRequest++;
        var requestNumber = studentSearchRequest;

        if (term.length < 2) {
            studentSearchResults.replaceChildren();
            studentSearchResults.hidden = true;
            return;
        }

        studentSearchTimer = setTimeout(function () {
            fetch("<?php echo e(route('student.search')); ?>?q=" + encodeURIComponent(term), {
                headers: { 'Accept': 'application/json' }
            })
                .then(function (response) {
                    if (!response.ok) throw new Error('Search request failed');
                    return response.json();
                })
                .then(function (data) {
                    if (requestNumber !== studentSearchRequest) return;
                    studentSearchResults.replaceChildren();

                    if (!data.students.length) {
                        var emptyMessage = document.createElement('div');
                        emptyMessage.className = 'student-search-empty';
                        emptyMessage.textContent = 'لا توجد نتائج مطابقة';
                        studentSearchResults.appendChild(emptyMessage);
                    } else {
                        data.students.forEach(function (student) {
                            var result = document.createElement('a');
                            result.className = 'student-search-result';
                            result.href = student.url;
                            result.setAttribute('role', 'option');
                            result.textContent = student.fullname + ' — #' + student.id
                                + (student.national_number ? ' — ' + student.national_number : '');
                            studentSearchResults.appendChild(result);
                        });
                    }

                    studentSearchResults.hidden = false;
                })
                .catch(function () {
                    if (requestNumber !== studentSearchRequest) return;
                    studentSearchResults.replaceChildren();
                    var errorMessage = document.createElement('div');
                    errorMessage.className = 'student-search-empty text-danger';
                    errorMessage.textContent = 'تعذر البحث عن الطلاب. حاول مرة أخرى.';
                    studentSearchResults.appendChild(errorMessage);
                    studentSearchResults.hidden = false;
                });
        }, 250);
    });

    document.addEventListener('click', function (event) {
        if (!studentSearchForm.contains(event.target)) {
            studentSearchResults.hidden = true;
        }
    });

    studentSearchInput.addEventListener('focus', function () {
        if (studentSearchResults.childElementCount) {
            studentSearchResults.hidden = false;
        }
    });
}

// ==========================================
// ACCESS SUBFORM TAB SWITCHING
// ==========================================
document.querySelectorAll('[data-access-tab]').forEach(function (btn) {
    btn.addEventListener('click', function () {
        var tab = this.getAttribute('data-access-tab');

        document.querySelectorAll('[data-access-tab]').forEach(function (b) {
            b.classList.remove('active');
        });
        this.classList.add('active');

        document.querySelectorAll('.access-pane').forEach(function (pane) {
            var paneName = pane.getAttribute('data-pane');
            var show = (tab === 'main' && (paneName === 'courses' || paneName === 'payments')) || (paneName === tab);
            pane.classList.toggle('d-none', !show);
        });
    });
});

// ==========================================
// PAYMENT AMOUNT — Dropdown + Input sync
// ==========================================
var paymentValueSelect     = document.getElementById('paymentValueSelect');
var paymentValueInput      = document.getElementById('paymentValue');
var amountFormattedPreview = document.getElementById('amountFormattedPreview');
var amountInWords          = document.getElementById('amountInWords');
var amountWordsTimer;

if (paymentValueSelect && paymentValueInput) {
    paymentValueSelect.addEventListener('change', function () {
        var val = this.value;
        if (!val) return;

        if (val === '__remaining__') {
            var remaining = parseFloat(this.dataset.remaining || 0);
            paymentValueInput.value = remaining ? remaining.toFixed(2) : '';
        } else {
            paymentValueInput.value = val;
        }

        this.value = '';
        paymentValueInput.dispatchEvent(new Event('input'));
    });
}

if (paymentValueInput) {
    paymentValueInput.addEventListener('input', function () {
        var raw = this.value.replace(/,/g, '');
        var num = parseFloat(raw) || 0;

        clearTimeout(amountWordsTimer);

        if (num > 0) {
            amountFormattedPreview.textContent = num.toLocaleString('en-US') + ' ل.س';
            amountFormattedPreview.style.display = 'inline';
        } else {
            amountFormattedPreview.style.display = 'none';
        }

        if (num <= 0) {
            amountInWords.style.display = 'none';
            return;
        }

        amountWordsTimer = setTimeout(function () {
            fetch(`/api/number-to-words/${num}`)
                .then(r => r.json())
                .then(data => {
                    amountInWords.textContent = `(${data.words} ليرة سورية فقط)`;
                    amountInWords.style.display = 'inline';
                })
                .catch(() => {
                    amountInWords.style.display = 'none';
                });
        }, 400);
    });
}

// ==========================================
// DELETE MODAL
// ==========================================
var deleteModal = document.getElementById('deleteModal');
if (deleteModal) {
    deleteModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        var studentId = button.getAttribute('data-id');
        var form = deleteModal.querySelector('#deleteForm');
        form.action = "<?php echo e(url('/student')); ?>/" + studentId;
    });
}

// ==========================================
// CONFIRM DELETE FROM COURSE
// ==========================================
function confirmDelete(studentId, courseId) {
    Swal.fire({
        title: 'هل أنت متأكد؟',
        text: "سيتم حذف الطالب من هذه الدورة!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'نعم، احذف',
        cancelButtonText: 'إلغاء'
    }).then((result) => {
        if (result.isConfirmed) {
            const actionUrl = "<?php echo e(url('/delete-student-course')); ?>/" + studentId + "/" + courseId;
            let form = document.getElementById('deleteCourseForm');
            if (!form) {
                form = document.createElement('form');
                form.id = 'deleteCourseForm';
                form.method = 'POST';
                form.style.display = 'none';
                document.body.appendChild(form);
            }
            form.action = actionUrl;

            let csrfInput = form.querySelector('input[name="_token"]');
            if (!csrfInput) {
                csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                form.appendChild(csrfInput);
            }
            csrfInput.value = "<?php echo e(csrf_token()); ?>";

            let methodInput = form.querySelector('input[name="_method"]');
            if (!methodInput) {
                methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                form.appendChild(methodInput);
            }
            methodInput.value = 'DELETE';

            form.submit();
        }
    });
}

// ==========================================
// LOAD COURSES BY NUMBER
// ==========================================
var courseNumberInput = document.getElementById("course_number");
if (courseNumberInput) {
    courseNumberInput.addEventListener("input", function () {
        let courseNumber = this.value;
        if (courseNumber) {
            fetch(`/get-courses/${courseNumber}`)
                .then(response => response.json())
                .then(data => {
                    let select = document.getElementById("subject_selector");
                    select.innerHTML = "";
                    if (data.courses && data.courses.length > 0) {
                        data.courses.forEach(course => {
                            let option = document.createElement("option");
                            option.value = course.id;
                            option.textContent = (course.subject && course.subject.name) ? course.subject.name : course.subject_name;
                            select.appendChild(option);
                        });
                    } else {
                        let option = document.createElement("option");
                        option.value = "";
                        option.textContent = "لا توجد مواد لهذه الدورة";
                        select.appendChild(option);
                    }
                })
                .catch(error => console.error("Error fetching courses:", error));
        }
    });
}

// ==========================================
// ADD STUDENT TO COURSE
// ==========================================
var addToCourseBtn = document.getElementById("add_student_to_course");
if (addToCourseBtn) {
    addToCourseBtn.addEventListener("click", function () {
        let selectedCourseId = document.getElementById("subject_selector").value;
        let studentId = "<?php echo e($students->id); ?>";

        if (selectedCourseId) {
            fetch(`/addtocourse/${studentId}`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content")
                },
                body: JSON.stringify({
                    course_id: selectedCourseId,
                    id: studentId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    document.getElementById("status_message").innerText = data.error;
                    document.getElementById("status_message").style.color = "#dc3545";
                    return;
                }

                document.getElementById("status_message").innerText = "✅ تم التسجيل!";
                document.getElementById("status_message").style.color = "#059669";
                location.reload();
            })
            .catch(error => console.error("Error:", error));
        }
    });
}

// ==========================================
// TRANSFER MODAL
// ==========================================
function showTransferModal(studentId, currentCourseId, currentCourseNumber, currentCourseName) {
    let existingModal = document.getElementById("transferModal");
    if (existingModal) {
        existingModal.remove();
    }

    let modalHTML = `
        <div class="modal fade" id="transferModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="border: none; border-radius: 14px; overflow: hidden;">
                    <div class="modal-header" style="background: linear-gradient(135deg, #667eea, #764ba2); padding: 14px 20px; border: none;">
                        <h5 class="modal-title" style="color: #ffffff; font-weight: 700; font-size: 1rem;">
                            <i class="fas fa-exchange-alt"></i> نقل الطالب إلى دورة جديدة
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق" style="filter: brightness(0) invert(1);"></button>
                    </div>
                    <div class="modal-body p-3">
                        <div class="form-group-modern">
                            <label for="new_course_number">رقم الدورة الجديدة</label>
                            <input type="text" id="new_course_number" class="form-control" placeholder="أدخل رقم الدورة الجديدة">
                        </div>
                        <div class="form-group-modern">
                            <label for="new_course_name">اسم المادة الجديدة</label>
                            <input type="text" id="new_course_name" class="form-control" placeholder="أدخل اسم المادة الجديدة">
                        </div>
                    </div>
                    <div class="modal-footer" style="padding: 12px 20px;">
                        <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">إلغاء</button>
                        <button type="button" class="btn btn-primary btn-sm px-3" onclick="transferStudent(${studentId}, ${currentCourseId})">
                            <i class="fas fa-exchange-alt"></i> نقل
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;

    document.body.insertAdjacentHTML('beforeend', modalHTML);
    let modalElement = new bootstrap.Modal(document.getElementById('transferModal'));
    modalElement.show();
}

function transferStudent(studentId, currentCourseId) {
    let newCourseNumber = document.getElementById("new_course_number").value;
    let newCourseName = document.getElementById("new_course_name").value;

    fetch(`/transfer-student/${studentId}`, {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content")
        },
        body: JSON.stringify({
            current_course_id: currentCourseId,
            new_course_number: newCourseNumber,
            new_course_name: newCourseName
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.error) {
            alert(data.error);
        } else {
            alert("✅ تم نقل الطالب بنجاح!");
            location.reload();
        }
    })
    .catch(error => console.error("Error:", error));
}

// ==========================================
// PAYMENT HANDLING
// ==========================================
var addPaymentBtn = document.getElementById('addPaymentButton');
if (addPaymentBtn) {
    addPaymentBtn.addEventListener('click', function () {
        let form = document.getElementById('addPaymentForm');
        if (form) {
            if (form.style.display === 'none' || form.style.display === '') {
                form.style.display = 'block';
                this.innerHTML = '<i class="fas fa-times"></i> إلغاء الإضافة';
                this.className = 'table-action-btn btn-danger-sm';
            } else {
                form.style.display = 'none';
                this.innerHTML = '<i class="fas fa-plus-circle"></i> إضافة دفعة جديدة';
                this.className = 'table-action-btn btn-success-sm';
            }
        }
    });

    var categorySelect = document.getElementById('paymentCategory');
    var courseWrapper  = document.getElementById('courseSelectWrapper');
    var courseSelect   = document.getElementById('paymentCourse');
    var courseRequired = document.getElementById('courseRequired');

    if (categorySelect) {
        categorySelect.addEventListener('change', function () {
            if (this.value === 'course') {
                courseWrapper.style.display = 'block';
                courseSelect.setAttribute('required', 'required');
                courseRequired.style.display = 'inline';
                if (courseSelect.value) {
                    courseSelect.dispatchEvent(new Event('change'));
                }
            } else {
                courseWrapper.style.display = 'none';
                courseSelect.removeAttribute('required');
                courseRequired.style.display = 'none';
                courseSelect.value = '';
                document.getElementById('paymentCourseInfo').style.display = 'none';
            }
        });
    }

    var cancelBtn = document.getElementById('cancelAddPayment');
    if (cancelBtn) {
        cancelBtn.addEventListener('click', function () {
            var form = document.getElementById('addPaymentForm');
            if (form) form.style.display = 'none';
            var btn = document.getElementById('addPaymentButton');
            if (btn) {
                btn.innerHTML = '<i class="fas fa-plus-circle"></i> إضافة دفعة جديدة';
                btn.className = 'table-action-btn btn-success-sm';
            }
        });
    }

    var paymentCourse = document.getElementById('paymentCourse');
    if (paymentCourse) {
        paymentCourse.addEventListener('change', function () {
            var infoDiv  = document.getElementById('paymentCourseInfo');
            var infoText = document.getElementById('courseInfoText');
            var category = document.getElementById('paymentCategory').value;
            var courseId = this.value;

            if (category !== 'course' || !courseId) {
                infoDiv.style.display = 'none';
                return;
            }

            var selectedOption = this.options[this.selectedIndex];
            var coursePrice = selectedOption ? (selectedOption.dataset.price || 0) : 0;
            var courseName  = selectedOption ? (selectedOption.dataset.coursename || '') : '';
            var studentId   = <?php echo e($students->id ?? 0); ?>;

            infoDiv.style.display = 'block';
            infoText.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري تحميل البيانات...';

            fetch(`/get-remaining-balance/${studentId}/${courseId}`, {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok');
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    let remaining   = data.remaining;
                    let totalPaid   = data.total_paid;
                    let isFullyPaid = data.is_fully_paid;

                    var remainingOpt = document.getElementById('remainingOption');
                    if (paymentValueSelect && remainingOpt) {
                        paymentValueSelect.dataset.remaining = remaining;
                        remainingOpt.style.display = remaining > 0 ? 'block' : 'none';
                    }

                    let html = `
                        <strong>${courseName}</strong> |
                        سعر الدورة: <strong>${Number(coursePrice).toLocaleString()}</strong> ل.س |
                        المدفوع: <strong>${Number(totalPaid).toLocaleString()}</strong> ل.س |
                        المتبقي: <strong style="color: ${remaining > 0 ? '#d97706' : '#059669'};">${Number(remaining).toLocaleString()}</strong> ل.س
                    `;
                    if (isFullyPaid) {
                        html += ' ✅ <span style="color: #059669; font-weight: bold;">(مسدد بالكامل)</span>';
                    } else if (remaining > 0) {
                        html += ' ⚠️ <span style="color: #d97706; font-weight: bold;">(متبقي)</span>';
                    }
                    infoText.innerHTML = html;
                } else {
                    infoText.innerHTML = '<span style="color: #dc3545;">❌ ' + (data.message || 'حدث خطأ') + '</span>';
                }
            })
            .catch(error => {
                console.error('Error fetching remaining balance:', error);
                infoText.innerHTML = '<span style="color: #dc3545;">❌ حدث خطأ في تحميل البيانات</span>';
            });
        });
    }

    var paymentForm = document.getElementById('paymentForm');
    if (paymentForm) {
        paymentForm.addEventListener('submit', function (e) {
            e.preventDefault();

            var studentId     = <?php echo e($students->id ?? 0); ?>;
            var category      = document.getElementById('paymentCategory').value;
            var courseId      = (category === 'course') ? document.getElementById('paymentCourse').value : null;
            var paymentValue  = document.getElementById('paymentValue')?.value;
            var paymentType   = document.getElementById('paymentType')?.value;
            var receiptNumber = document.getElementById('receipt_number').value.trim();
            var collectedAt   = document.getElementById('collected_at').value;

            if (category === 'course' && !courseId) {
                Swal.fire({ icon: 'warning', title: 'تنبيه', text: 'يرجى اختيار دورة', confirmButtonColor: '#667eea' });
                return;
            }

            var paymentValueNum = parseFloat(paymentValue) || 0;
            var discountNum     = parseFloat(document.getElementById('discount').value) || 0;

            if (paymentValueNum <= 0 && discountNum <= 0) {
                Swal.fire({ icon: 'warning', title: 'تنبيه', text: 'يجب إدخال قيمة دفعة أو حسم واحد على الأقل', confirmButtonColor: '#667eea' });
                return;
            }

            if (discountNum < 0) {
                Swal.fire({ icon: 'warning', title: 'تنبيه', text: 'الحسم لا يمكن أن يكون سالباً', confirmButtonColor: '#667eea' });
                return;
            }

            if (!receiptNumber) {
                Swal.fire({ icon: 'warning', title: 'تنبيه', text: 'يرجى إدخال رقم الوصل' });
                return;
            }
            if (!collectedAt) {
                Swal.fire({ icon: 'warning', title: 'تنبيه', text: 'يرجى إدخال تاريخ التحصيل' });
                return;
            }

            var departmentId = <?php echo json_encode(auth()->user()->department_id ?? null, 15, 512) ?>;
            var submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري الإضافة...';

            fetch('<?php echo e(route("payment.store")); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    student_id:       studentId,
                    course_id:        courseId,
                    receipt_number:   receiptNumber,
                    collected_at:     collectedAt,
                    payment_value:    paymentValueNum,
                    payment_type:     paymentType,
                    payment_category: category,
                    department_id:    departmentId,
                    discount:         discountNum,
                })
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(err => { throw err; });
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    Swal.fire({ icon: 'success', title: 'تمت الإضافة بنجاح! ✅', timer: 1200, showConfirmButton: false });
                    var formDiv = document.getElementById('addPaymentForm');
                    if (formDiv) formDiv.style.display = 'none';
                    var btn = document.getElementById('addPaymentButton');
                    if (btn) {
                        btn.innerHTML = '<i class="fas fa-plus-circle"></i> إضافة دفعة جديدة';
                        btn.className = 'table-action-btn btn-success-sm';
                    }
                    setTimeout(() => location.reload(), 1200);
                } else {
                    throw new Error(data.message || 'فشل إضافة الدفعة');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({ icon: 'error', title: 'حدث خطأ ❌', text: error.message || 'حدث خطأ في الاتصال بالخادم', confirmButtonColor: '#eb3349' });
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-save"></i> إضافة';
            });
        });
    }
}

// ==========================================
// DELETE PAYMENT
// ==========================================
function deletePayment(paymentId, studentId) {
    Swal.fire({
        title: 'هل أنت متأكد؟',
        text: "سيتم حذف هذه الدفعة نهائياً!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'نعم، احذف',
        cancelButtonText: 'إلغاء'
    }).then((result) => {
        if (result.isConfirmed) {
            let token = document.querySelector('meta[name="csrf-token"]').content;

            fetch(`/payment/delete/${paymentId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({ icon: 'success', title: 'تم الحذف بنجاح', timer: 1200, showConfirmButton: false });
                    let row = document.getElementById(`payment-row-${paymentId}`);
                    if (row) row.remove();
                    setTimeout(() => location.reload(), 1200);
                } else {
                    throw new Error(data.message || 'فشل حذف الدفعة');
                }
            })
            .catch(error => {
                Swal.fire({ icon: 'error', title: 'حدث خطأ', text: error.message });
            });
        }
    });
}

// ==========================================
// EDIT PAYMENT MODAL
// ==========================================
var editPaymentModalEl = document.getElementById('editPaymentModal');
var editPaymentModal = editPaymentModalEl ? new bootstrap.Modal(editPaymentModalEl) : null;

function openEditPaymentModal(data) {
    if (!editPaymentModal) return;

    document.getElementById('edit_payment_id').value       = data.id;
    document.getElementById('edit_receipt_number').value   = data.receipt_number || '';
    document.getElementById('edit_collected_at').value     = data.collected_at || '';
    document.getElementById('edit_payment_category').value = data.payment_category || 'course';
    document.getElementById('edit_course_id').value        = data.course_id || '';
    document.getElementById('edit_payment_value').value    = data.payment_value || 0;
    document.getElementById('edit_discount').value         = data.discount || 0;
    document.getElementById('edit_payment_type').value     = data.payment_type || 'cash';

    toggleEditCourseVisibility();
    editPaymentModal.show();
}

function toggleEditCourseVisibility() {
    var cat  = document.getElementById('edit_payment_category').value;
    var wrap = document.getElementById('edit_course_wrapper');
    var sel  = document.getElementById('edit_course_id');
    var req  = document.getElementById('edit_course_required');

    if (cat === 'course') {
        wrap.style.display = 'block';
        sel.setAttribute('required', 'required');
        req.style.display = 'inline';
    } else {
        wrap.style.display = 'none';
        sel.removeAttribute('required');
        req.style.display = 'none';
    }
}

document.getElementById('edit_payment_category')?.addEventListener('change', toggleEditCourseVisibility);

document.getElementById('editPaymentForm')?.addEventListener('submit', function (e) {
    e.preventDefault();

    var id           = document.getElementById('edit_payment_id').value;
    var category     = document.getElementById('edit_payment_category').value;
    var paymentValue = parseFloat(document.getElementById('edit_payment_value').value) || 0;
    var discount     = parseFloat(document.getElementById('edit_discount').value) || 0;

    if (paymentValue <= 0 && discount <= 0) {
        Swal.fire({ icon: 'warning', title: 'تنبيه', text: 'يجب إدخال قيمة دفعة أو حسم واحد على الأقل' });
        return;
    }

    if (category === 'course' && !document.getElementById('edit_course_id').value) {
        Swal.fire({ icon: 'warning', title: 'تنبيه', text: 'يرجى اختيار دورة' });
        return;
    }

    var payload = {
        receipt_number:   document.getElementById('edit_receipt_number').value.trim(),
        collected_at:     document.getElementById('edit_collected_at').value,
        payment_category: category,
        payment_value:    paymentValue,
        discount:         discount,
        payment_type:     document.getElementById('edit_payment_type').value,
        course_id:        category === 'course' ? document.getElementById('edit_course_id').value : null,
    };

    var submitBtn = document.getElementById('editSubmitBtn');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري الحفظ...';

    fetch(`/payment/update/${id}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        },
        body: JSON.stringify(payload)
    })
    .then(response => response.json().then(json => ({ ok: response.ok, json })))
    .then(({ ok, json }) => {
        if (ok && json.success) {
            Swal.fire({ icon: 'success', title: 'تم التحديث بنجاح ✅', timer: 1200, showConfirmButton: false });
            editPaymentModal.hide();
            setTimeout(() => location.reload(), 1200);
        } else {
            throw new Error(json.message || 'فشل تحديث الدفعة');
        }
    })
    .catch(err => {
        Swal.fire({ icon: 'error', title: 'حدث خطأ ❌', text: err.message || 'تعذر تحديث الدفعة', confirmButtonColor: '#eb3349' });
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-save"></i> حفظ التعديلات';
    });
});

// ==========================================
// AUTO-CLOSE ALERTS
// ==========================================
setTimeout(function () {
    document.querySelectorAll('.alert-modern').forEach(function (alert) {
        alert.style.transition = 'opacity 0.5s ease';
        alert.style.opacity = '0';
        setTimeout(function () {
            alert.remove();
        }, 500);
    });
}, 5000);
</script>
<?php $__env->stopSection(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\wanli\Desktop\mic\resources\views/student/profile.blade.php ENDPATH**/ ?>