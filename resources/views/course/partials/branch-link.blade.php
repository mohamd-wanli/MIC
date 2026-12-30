@can('central-certificates')
    <a class="btn btn-outline-primary mb-3" href="{{ route('branch.courses') }}">دورات المبنى B وأرقام الصفحات</a>
@else
    @if(config('registry.branch') === 'B')
        <div class="alert alert-info" dir="rtl">للتسجيلات من سنة {{ \App\Services\CertificateSnapshot::FIRST_YEAR }}، يتولى قسم الشهادات في المبنى A تخصيص الصفحات والشهادات والمجموعات وطباعة القوائم الرسمية بعد استيراد الملف.</div>
    @endif
@endcan
