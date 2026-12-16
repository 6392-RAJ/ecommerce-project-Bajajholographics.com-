<!DOCTYPE html>
@php
    $company     = $company ?? config('quotation.company');
    $bank        = $bank ?? config('quotation.bank');
    $title       = $title ?? config('quotation.document_title');
    $isPdf       = $isPdf ?? false;
    $logo        = $logo ?? '';
    $header      = $company['header'] ?? [];
    $terms       = $terms ?? \App\Models\Quotation::parseLines($quotation->terms);
    $exclusions  = $exclusions ?? \App\Models\Quotation::lines($quotation->exclusions);
    $privacyRows = collect($terms)
        ->filter(fn ($r) => $r['type'] === 'pair' && strtoupper($r['label']) === 'PRIVACY POLICY')
        ->values();
    $mainTerms = collect($terms)
        ->reject(fn ($r) => $r['type'] === 'pair' && strtoupper($r['label']) === 'PRIVACY POLICY')
        ->values();
@endphp
<html lang="en">
<head>
<meta charset="utf-8">
<title>{{ str_replace('/', '-', $quotation->ref_no) }}</title>

<style>
    @page {
        size: A4; margin: 12mm 16mm 24mm 16mm; 
    }

    body {
        font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
        font-size: 11px;
        color: #000;
        margin: 0;
    }

    .logo { text-align: right; margin-bottom: 10px; }
    .logo img { height: 38px; }

    .doc-title {
        text-align: center;
        font-family: "Times New Roman", serif;
        font-size: 20px;
        margin: 14px 0 18px;
    }
    .doc-subtitle { font-size: 14px; margin: 0 0 10px; }

    table { width: 98%; border-collapse: collapse; }
    td, th { border: 1px solid #000; padding: 5px 6px; vertical-align: top; }
    th { background: #f2f2f2; text-align: left; }

    .right { text-align: right; }
    .center { text-align: center; }
    .bold { font-weight: bold; }
    .label-cell { width: 20%; font-weight: bold; }
    .total-row td { font-weight: bold; }
    .section-title { font-weight: bold; text-decoration: underline; margin: 14px 0 6px; }
    .spec-section td { background: #e8eef7; font-weight: bold; }

    thead { display: table-header-group; }
    tr { page-break-inside: avoid; }

    .footer {
        border-top: 2px solid #3c6bb5;
        font-size: 9px;
        padding-top: 4px;
    }
    /* Browser preview: A4 jaisi chaudai */
    .browser-view {
        max-width: 794px;
        margin: 20px auto;
        padding: 40px 50px;
        background: #fff;
        box-sizing: border-box;
    }
    
    /* Print / Save as PDF ke time poori A4 width use ho */
    @media print {
        .browser-view {
            max-width: none !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        table { width: 100% !important; }
    }
</style>
</head>
<body class="{{ $isPdf ? '' : 'browser-view' }}">

    @if (!empty($logo))
        <div class="logo"><img src="{{ $logo }}" alt="{{ $company['name'] }}"></div>
    @endif

    <h1 class="doc-title">{{ $title }}</h1>

    {{-- Buyer / Consignee --}}
    <table>
         <tr>
        <td colspan="2" style="border-bottom:1px solid #000;">
            <table style="border:none; margin:0;">
                <tr>
                    <td style="border:none; width:70%; padding:4px 6px;">
                        <div class="bold" style="font-size:13px;">{{ $header['name'] ?? '' }}</div>
                        @foreach ($header['lines'] ?? [] as $line)
                            <div style="font-size:10px; line-height:1.35;">{{ $line }}</div>
                        @endforeach
                    </td>
                    <!--<td style="border:none; width:30%; text-align:right; vertical-align:top; padding:4px 6px;">-->
                    <!--    @if (!empty($logo))-->
                    <!--        <img src="{{ $logo }}" alt="{{ $company['name'] }}" style="height:40px;">-->
                    <!--    @endif-->
                    <!--</td>-->
                </tr>
            </table>
        </td>
    </tr>
        <tr>
            <td style="width:50%">
                <span class="bold">Consignee (Ship to)</span><br>
                <span class="bold">{{ $consignee['name'] }}</span><br>
                {!! nl2br(e($consignee['address'] ?? '')) !!}<br>
                GSTIN: {{ $consignee['gstin'] ?: '-' }}<br>
                State: {{ $consignee['state'] }}, Code: {{ $consignee['state_code'] }}
            </td>
           <td style="width:50%">
                <span class="bold">Buyer (Bill to)</span><br>
                <span class="bold">M/S {{ $buyer['name'] }}</span><br>
                {!! nl2br(e($buyer['address'] ?? '')) !!}<br>
                @if ($buyer['contact'])Contact: {{ $buyer['contact'] }}<br>@endif
                @if (!empty($buyer['email']))Email: {{ $buyer['email'] }}<br>@endif
                GSTIN: {{ $buyer['gstin'] ?: '-' }}<br>
                State: {{ $buyer['state'] }}, Code: {{ $buyer['state_code'] }}
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <span class="bold">OUR REF:</span> {{ $quotation->ref_no }} &nbsp;&nbsp;
                <span class="bold">DATE:</span> {{ $quotation->quotation_date->format('jS F Y') }}
            </td>
        </tr>
    </table>

    {{-- Items --}}
    <table style="margin-top:10px">
        <thead>
            <tr>
                <th style="width:5%">Sl</th>
                <th>Description of Goods</th>
                <th style="width:10%" class="center">HSN</th>
                <th style="width:8%" class="right">Qty</th>
                <th style="width:12%" class="right">Rate</th>
                <th style="width:12%" class="right">Taxable</th>
                <th style="width:7%" class="center">GST %</th>
                <th style="width:12%" class="right">GST Amt</th>
                <th style="width:12%" class="right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($gst['rows'] as $row)
                <tr>
                    <td class="center">{{ str_pad((string) $row['sl'], 2, '0', STR_PAD_LEFT) }}</td>
                    <td>
                        <span class="bold">{{ $row['name'] }}</span>
                        @if ($row['model'])<br><i>Model: {{ $row['model'] }}</i>@endif
                    </td>
                    <td class="center">{{ $row['hsn'] ?: '-' }}</td>
                    <td class="right">{{ rtrim(rtrim(number_format($row['qty'], 2), '0'), '.') }}</td>
                    <td class="right">{{ \App\Models\Quotation::inr($row['rate']) }}</td>
                    <td class="right">{{ \App\Models\Quotation::inr($row['taxable']) }}</td>
                    <td class="center">{{ rtrim(rtrim(number_format($row['gst_rate'], 2), '0'), '.') }}%</td>
                    <td class="right">{{ \App\Models\Quotation::inr($row['tax']) }}</td>
                    <td class="right">{{ \App\Models\Quotation::inr($row['total']) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="5" class="right">TOTAL</td>
                <td class="right">{{ \App\Models\Quotation::inr($gst['taxable']) }}</td>
                <td></td>
                <td class="right">{{ \App\Models\Quotation::inr($gst['tax']) }}</td>
                <td class="right">{{ \App\Models\Quotation::inr($gst['grand']) }}</td>
            </tr>
            @if ($quotation->isInterState())
                <tr>
                    <td colspan="6" align="right">IGST</td>
                    <td align="right">{{ number_format($quotation->gst_total, 2) }}</td>
                </tr>
            @else
                <tr>
                    <td colspan="6" align="right">CGST</td>
                    <td align="right">{{ number_format($quotation->gst_total / 2, 2) }}</td>
                </tr>
                <tr>
                    <td colspan="6" align="right">SGST</td>
                    <td align="right">{{ number_format($quotation->gst_total / 2, 2) }}</td>
                </tr>
            @endif
            <tr class="total-row">
                <td colspan="8" class="right">GRAND TOTAL (INR)</td>
                <td class="right">{{ \App\Models\Quotation::inr($gst['grand']) }}</td>
            </tr>
        </tfoot>
    </table>

    <p class="bold" style="margin:6px 0"><u>Amount in words: {{ $gst['grand_words'] }}</u></p>

    @if (count($exclusions))
        <p class="section-title">Machine will be supplied WITHOUT the following attachments</p>
        <ul style="margin:2px 0 2px 16px;padding:0">
            @foreach ($exclusions as $line)<li>{{ $line }}</li>@endforeach
        </ul>
    @endif

    {{-- Terms (privacy excluded, it is shown after machine details) --}}
    <table style="margin-top:14px">
        @foreach ($mainTerms as $row)
            @if ($row['type'] === 'pair')
                <tr><td class="label-cell">{{ strtoupper($row['label']) }}</td><td>{{ $row['value'] }}</td></tr>
            @elseif ($row['type'] === 'text')
                <tr><td colspan="2">{{ $row['text'] }}</td></tr>
            @endif
        @endforeach
        <tr>
            <td class="label-cell">BANK DETAILS</td>
            <td>
                <div>Bank: {{ $bank['bank'] }}</div>
                <div>RTGS/NEFT/IFSC: {{ $bank['rtgs_ifsc'] }} &nbsp;&nbsp; A/c No.: {{ $bank['account_no'] }}</div>
                <div>SWIFT CODE: {{ $bank['swift'] }}</div>
                <div>Favouring: {{ $bank['favouring'] }}</div>
            </td>
        </tr>
    </table>

    {{-- Technical specifications: each machine starts on a new page --}}
    @foreach ($quotation->items as $item)
        @php
            $specs = \App\Models\Quotation::parseLines($item->specifications);
            $parts = \App\Models\Quotation::parseLines($item->components);
        @endphp

        @if (count($specs) || count($parts))
            <h2 class="doc-subtitle" style="break-before: page; page-break-before: always; margin-top:0;">
                Technical Specifications: {{ $item->machine_name }}@if ($item->model) ({{ $item->model }})@endif
            </h2>

            @if (count($specs))
                <table>
                    @foreach ($specs as $row)
                        @if ($row['type'] === 'section')
                            <tr class="spec-section"><td colspan="2">{{ strtoupper($row['title']) }}</td></tr>
                        @elseif ($row['type'] === 'pair')
                            <tr><td class="label-cell" style="width:35%">{{ $row['label'] }}</td><td>{{ $row['value'] }}</td></tr>
                        @else
                            <tr><td colspan="2">{{ $row['text'] }}</td></tr>
                        @endif
                    @endforeach
                </table>
            @endif

            @if (count($parts))
                <p class="section-title">MACHINE DETAILS</p>
                <table>
                    <thead><tr><th style="width:12%">S.No.</th><th>Details</th><th>Make</th></tr></thead>
                    <tbody>
                        @foreach ($parts as $row)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $row['label'] ?? $row['text'] ?? '' }}</td>
                                <td>{{ $row['value'] ?? '' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        @endif
    @endforeach

    {{-- Privacy policy and signature: after machine details, one block --}}
    <div style="margin-top:20px; break-inside: avoid; page-break-inside: avoid;">
        @if (count($privacyRows))
            <p class="section-title">PRIVACY POLICY</p>
            @foreach ($privacyRows as $row)
                <p style="margin:0 0 4px 0; text-align:justify;">{{ $row['value'] }}</p>
            @endforeach
        @endif

        <table style="margin-top:30px; border:none;">
            <tr>
                <td style="border:none; width:50%; height:60px; vertical-align:bottom;">
                    <span class="bold">Customer / Owner's Seal and Signature</span>
                </td>
                <td style="border:none; width:50%; text-align:right; vertical-align:bottom;">
                    <!--<span class="bold">for {{ $company['name'] }}</span><br><br><br>-->
                    <span class="bold">{{ $company['signatory'] }}</span><br>
                    Authorised Signatory ({{ $company['signatory_title'] }})
                </td>
            </tr>
        </table>
    </div>

    {{-- Footer: repeats on each page in PDF --}}
    <div class="footer" style="margin-top:30px;">
        <div class="bold">M/S {{ $company['name'] }}</div>
        <div>ADD: {{ $company['address'] }}</div>
        <div>{{ $company['phone'] }} | Email: {{ $company['email'] }} | Web: {{ $company['web'] }}</div>
    </div>
<script>
(function () {
    var params = new URLSearchParams(location.search);
    if (params.get('print') !== '1') return;

    function startPrint() {
        window.focus();
        setTimeout(function () { window.print(); }, 500);
    }

    var img = document.querySelector('.logo img');

    if (document.readyState === 'complete') {
        if (!img || img.complete) {
            startPrint();
        } else {
            img.addEventListener('load', startPrint);
            img.addEventListener('error', startPrint);
        }
    } else {
        window.addEventListener('load', function () {
            if (!img || img.complete) {
                startPrint();
            } else {
                img.addEventListener('load', startPrint);
                img.addEventListener('error', startPrint);
            }
        });
    }
})();
</script>
</body>
</html>