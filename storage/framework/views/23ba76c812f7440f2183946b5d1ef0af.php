<style>
    /* ============================================
       SHARED MICROSOFT ACCESS SINGLE-SCREEN UI
       ============================================ */
    .access-shell {
        display: flex;
        flex-direction: column;
        gap: 8px;
        padding-bottom: 8px;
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
    .access-pill.pill-warn    { background: rgba(255, 193, 7, 0.92); color: #1b2a4a; border-color: transparent; }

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
    .btn-acc-slate   { background: #e2e8f0; color: #1e293b; }
    .btn-acc-slate:hover { color: #1e293b; }

    /* Compact Ribbon Search Inputs */
    .access-search-input {
        height: 28px !important;
        padding: 2px 10px !important;
        font-size: 0.78rem !important;
        border-radius: 6px !important;
        border: 1px solid rgba(255, 255, 255, 0.25) !important;
        background: rgba(255, 255, 255, 0.95) !important;
        color: #1e293b !important;
        min-width: 140px;
    }
    .access-search-input:focus {
        outline: none !important;
        box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.35) !important;
    }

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

    /* Datasheet Scroll Wrapper */
    .access-sheet-scroll {
        max-height: 195px;
        overflow: auto;
        background: #ffffff;
    }

    .access-sheet-scroll.sheet-full {
        max-height: calc(100vh - 205px);
        min-height: 280px;
    }

    .access-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.76rem;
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

    .access-table tbody tr.row-clickable {
        cursor: pointer;
    }

    .access-table .mini-input {
        width: 65px !important;
        height: 23px !important;
        padding: 1px 5px !important;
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
        padding: 2px 8px;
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
    .table-action-btn.btn-primary-sm,
    .table-action-btn.view-btn { background: #4f46e5; color: #fff; }
    .table-action-btn.btn-primary-sm:hover,
    .table-action-btn.view-btn:hover { color: #fff; }
    .table-action-btn.btn-danger-sm,
    .table-action-btn.delete-btn { background: #dc2626; color: #fff; }
    .table-action-btn.btn-danger-sm:hover,
    .table-action-btn.delete-btn:hover { color: #fff; }
    .table-action-btn.btn-success-sm { background: #059669; color: #fff; }
    .table-action-btn.btn-success-sm:hover { color: #fff; }
    .table-action-btn.btn-warning-sm,
    .table-action-btn.edit-btn { background: #f59e0b; color: #1f2937; }
    .table-action-btn.btn-warning-sm:hover,
    .table-action-btn.edit-btn:hover { color: #1f2937; }
    .table-action-btn.page-btn { background: #0284c7; color: #fff; }
    .table-action-btn.page-btn:hover { color: #fff; }

    /* Status & Data Badges */
    .status-badge,
    .badge-modern {
        padding: 2px 7px;
        border-radius: 4px;
        font-weight: 600;
        font-size: 0.69rem;
        display: inline-block;
    }
    .status-badge.success,
    .badge-modern.badge-success { background: #d1fae5; color: #065f46; }
    .status-badge.warning { background: #fef3c7; color: #92400e; }
    .status-badge.danger  { background: #fee2e2; color: #991b1b; }
    .status-badge.info,
    .badge-modern.badge-primary { background: #dbeafe; color: #1e40af; }

    .day-tag-modern {
        display: inline-block;
        background: #eef2ff;
        color: #4338ca;
        padding: 1px 5px;
        border-radius: 4px;
        font-size: 0.66rem;
        font-weight: 600;
        margin: 1px;
    }

    /* Compact Footer Pagination Strip */
    .access-footer-bar {
        background: #f8fafc;
        border-top: 1px solid #d5dce6;
        padding: 5px 10px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
        font-size: 0.74rem;
    }
    .access-footer-bar .pagination {
        margin: 0 !important;
    }
    .access-footer-bar .page-link {
        padding: 2px 8px;
        font-size: 0.74rem;
    }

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
    .alert-modern.alert-warning { background: #fef3c7 !important; color: #92400e !important; border-right: 4px solid #f59e0b !important; }

    .empty-state-modern {
        padding: 28px 15px;
        text-align: center;
        color: #94a3b8;
    }
    .empty-state-modern i {
        font-size: 2rem;
        margin-bottom: 6px;
        display: block;
    }
    .empty-state-modern h5 {
        font-size: 0.9rem;
        font-weight: 700;
        color: #475569;
        margin-bottom: 2px;
    }
    .empty-state-modern p {
        font-size: 0.76rem;
        margin: 0;
    }
</style>
<?php /**PATH C:\Users\wanli\Desktop\mic\resources\views/partials/access_styles.blade.php ENDPATH**/ ?>