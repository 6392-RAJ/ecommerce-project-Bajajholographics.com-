@extends('admin.layouts.app')

@section('content')
<style>
    .qt-ref { font-weight: 700; letter-spacing: .3px; }
    .qt-toolbar .btn { margin-top: 4px; margin-bottom: 4px; }
    .qt-toolbar .btn + .btn { margin-left: 6px; }
    .qt-preview-body { background: #f4f6f9; position: relative; }
    .qt-preview-frame { width: 100%; height: 1100px; border: 0; background: #fff; display: block; }
    .qt-loader {
        position: absolute; top: 50%; left: 50%;
        transform: translate(-50%, -50%); z-index: 2;
    }
</style>

<div class="container-fluid py-3">

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
            <div class="mb-2 mb-md-0">
                <h3 class="card-title qt-ref mb-0">{{ $quotation->ref_no }}</h3>
                <small class="text-muted d-block">Quotation &middot; A4 portrait</small>
            </div>

            <div class="qt-toolbar">
                <a href="{{ route('admin.quotations.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
                <a href="{{ route('admin.quotations.edit', $quotation) }}" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-pen"></i> Edit
                </a>
                <button type="button" id="print-btn" class="btn btn-success btn-sm">
                    <i class="fas fa-print"></i> Print
                </button>
                <a href="{{ route('admin.quotations.template', $quotation) }}?print=1"
                   target="_blank"
                   class="btn btn-outline-secondary btn-sm"
                   title="Download PDF">
                    <i class="fas fa-file-pdf"></i>
                </a>
                @php
                    $waPhone = preg_replace('/\D/', '', $quotation->customer_contact ?? '');
                    if (strlen($waPhone) === 10) {
                        $waPhone = '91' . $waPhone;
                    }
                
                    $waMessage = "Hello {$quotation->customer_name},\n\n"
                        . "*Quotation No.:* {$quotation->ref_no}\n"
                        . "*Date:* " . optional($quotation->quotation_date)->format('d M Y') . "\n"
                        . "*Total (INR):* " . \App\Models\Quotation::inr($quotation->grand_total) . "\n\n"
                        . "Quotation PDF yahan dekh sakte hain:\n"
                        . \URL::temporarySignedRoute('quotations.share-pdf', now()->addDays(7), ['quotation' => $quotation]);
                
                    $waUrl = 'https://api.whatsapp.com/send/?'
                        . ($waPhone ? 'phone=' . $waPhone . '&' : '')
                        . 'text=' . urlencode($waMessage)
                        . '&type=phone_number&app_absent=0';
                @endphp
                
                <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="btn btn-success btn-sm">
                    <i class="fab fa-whatsapp"></i> WhatsApp
                </a>
            </div>
        </div>

        <div class="card-body p-0 qt-preview-body">
            <div id="qt-loader" class="qt-loader text-center">
                <div class="spinner-border text-primary" role="status"></div>
                <div class="small text-muted mt-2">Loading preview...</div>
            </div>

            <iframe id="qt-frame"
                    class="qt-preview-frame"
                    src="{{ route('admin.quotations.template', $quotation) }}"
                    title="Quotation {{ $quotation->ref_no }}"></iframe>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
(function () {
    const frame    = document.getElementById('qt-frame');
    const loader   = document.getElementById('qt-loader');
    const printBtn = document.getElementById('print-btn');

    function isTemplateLoaded() {
        try {
            const doc = frame.contentDocument;
            return doc && doc.readyState === 'complete'
                && doc.location.href !== 'about:blank';
        } catch (e) {
            return false;
        }
    }

    function hideLoader() {
        loader.classList.add('d-none');
        try {
            frame.style.height = frame.contentDocument.documentElement.scrollHeight + 'px';
        } catch (e) {}
    }

    frame.addEventListener('load', hideLoader);

    // If the iframe finished loading before this script ran, hide the spinner now
    if (isTemplateLoaded()) {
        hideLoader();
    }

    // Safety net: never leave the spinner on screen for more than 10 seconds
    setTimeout(function () {
        loader.classList.add('d-none');
    }, 10000);

    printBtn.addEventListener('click', function () {
        const url = frame.src.split('?')[0] + '?print=1';
        window.open(url, '_blank');
    });
})();
</script>
@endsection