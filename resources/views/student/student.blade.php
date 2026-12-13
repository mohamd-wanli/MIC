@extends('layouts.master')

@section('title', 'قائمة الطلاب')

@section('css')
@include('partials.access_styles')
@endsection

@section('content')
<div class="container-fluid px-2 px-md-3">

    @if (session()->has('Add'))
        <div class="alert-modern alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i>
            <span>{{ session()->get('Add') }}</span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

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

    <div class="access-shell">

        {{-- Top Access Ribbon --}}
        <div class="access-ribbon">
            <div class="access-ribbon-title">
                <h5>
                    <i class="fas fa-users"></i>
                    قائمة الطلاب
                </h5>
                <span class="access-pill">
                    <i class="fas fa-user-graduate"></i>
                    المعروض: {{ $students->count() }} / الإجمالي: {{ method_exists($students, 'total') ? $students->total() : $students->count() }}
                </span>
                <span class="access-pill">
                    <i class="fas fa-calendar-alt"></i>
                    {{ date('Y-m-d') }}
                </span>
            </div>

            <div class="access-ribbon-actions">
                <form method="GET" action="{{ route('student.index') }}" class="search-box-modern d-flex align-items-center gap-1">
                    <input type="text"
                           name="search"
                           class="form-control access-search-input"
                           style="width: 240px;"
                           placeholder="ابحث بالاسم، الكنية، الرقم الوطني..."
                           value="{{ request('search') }}">
                    <button type="submit" class="btn-acc btn-acc-light" title="بحث">
                        <i class="fas fa-search"></i>
                    </button>
                </form>

                <a href="{{ route('student.create') }}" class="btn-acc btn-acc-primary">
                    <i class="fas fa-plus-circle"></i> إضافة طالب جديد
                </a>
                <a href="{{ route('student.index') }}" class="btn-acc btn-acc-success">
                    <i class="fas fa-sync-alt"></i> تحديث
                </a>
            </div>
        </div>

        {{-- Access Datasheet --}}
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
                        @forelse ($students as $student)
                            @php $age = $student->getAge(); @endphp
                            <tr class="row-clickable" data-url="{{ route('student.show', $student->id) }}">
                                <td class="text-muted">{{ $loop->iteration }}</td>
                                <td class="fw-semibold">{{ $student->firstname }}</td>
                                <td>{{ $student->fathername }}</td>
                                <td>{{ $student->lastname }}</td>
                                <td>
                                    <a href="{{ route('student.show', $student->id) }}" class="fw-bold text-decoration-none" style="color: #1b2a4a;">
                                        {{ $student->fullname }}
                                    </a>
                                </td>
                                <td>
                                    <span style="font-family: monospace; font-weight: 700; color: #4f46e5;">
                                        {{ $student->national_number ?? '—' }}
                                    </span>
                                </td>
                                <td>
                                    @if($age !== null)
                                        <span class="fw-bold">{{ $age }} سنة</span>
                                        @if($student->isCertificateEligible())
                                            <span class="status-badge success">مؤهل</span>
                                        @else
                                            <span class="status-badge danger">أقل من 15</span>
                                        @endif
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('student.show', $student->id) }}" class="table-action-btn view-btn">
                                        <i class="fas fa-eye"></i> تفاصيل
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">
                                    <div class="empty-state-modern">
                                        <i class="fas fa-inbox"></i>
                                        <h5>لا يوجد طلاب حالياً</h5>
                                        <p>قم بإضافة طالب جديد باستخدام زر "إضافة طالب جديد"</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="access-footer-bar">
                <span class="text-muted">
                    عرض {{ $students->firstItem() ?? 0 }} – {{ $students->lastItem() ?? 0 }} من أصل {{ method_exists($students, 'total') ? $students->total() : $students->count() }}
                </span>
                <div>
                    {{ $students->appends(request()->all())->links() }}
                </div>
            </div>
        </div>

    </div>
</div>

@section('js')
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
@endsection
@endsection
