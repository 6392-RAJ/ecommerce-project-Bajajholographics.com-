@extends('admin.layouts.app')

@section('content')
@php
    $total    = $enquiries->count();
    $newCount = $enquiries->where('status', 'new')->count();
    $contacted = $enquiries->where('status', 'contacted')->count();
    $closed   = $enquiries->where('status', 'closed')->count();

    $statusClass = [
        'new'       => 'enq-badge-new',
        'contacted' => 'enq-badge-contacted',
        'closed'    => 'enq-badge-closed',
    ];
@endphp

<style>
    .enq-wrap { padding: 4px 0 24px; }
    .enq-header { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:18px; }
    .enq-header h2 { margin:0; font-size:22px; font-weight:700; color:#111827; }
    .enq-header p { margin:2px 0 0; font-size:13px; color:#6b7280; }

    .enq-stats { display:grid; grid-template-columns:repeat(auto-fit,minmax(170px,1fr)); gap:14px; margin-bottom:18px; }
    .enq-stat { background:#fff; border-radius:12px; padding:16px 18px; box-shadow:0 1px 3px rgba(0,0,0,.06); border-left:4px solid #9ca3af; }
    .enq-stat span { display:block; font-size:12px; color:#6b7280; text-transform:uppercase; letter-spacing:.04em; }
    .enq-stat strong { font-size:24px; color:#111827; }
    .enq-stat.new { border-left-color:#dc2626; }
    .enq-stat.contacted { border-left-color:#f59e0b; }
    .enq-stat.closed { border-left-color:#16a34a; }

    .enq-card { background:#fff; border-radius:12px; box-shadow:0 1px 3px rgba(0,0,0,.06); overflow:hidden; }
    .enq-table-wrap { overflow-x:auto; }
    .enq-table { width:100%; border-collapse:collapse; font-size:13px; min-width:1000px; }
    .enq-table th { background:#f9fafb; color:#6b7280; font-size:11px; text-transform:uppercase; letter-spacing:.05em; text-align:left; padding:12px 14px; border-bottom:1px solid #e5e7eb; }
    .enq-table td { padding:14px; border-bottom:1px solid #f1f5f9; vertical-align:top; color:#111827; }
    .enq-table tr:hover td { background:#fafafa; }

    .enq-id { font-weight:700; color:#6b7280; }
    .enq-product { font-weight:600; color:#111827; line-height:1.4; }
    .enq-link { color:#dc2626; font-size:12px; font-weight:600; text-decoration:none; }
    .enq-link:hover { text-decoration:underline; }
    .enq-muted { color:#9ca3af; font-size:12px; }
    .enq-customer strong { display:block; font-weight:600; }
    .enq-price { font-weight:700; white-space:nowrap; }
    .enq-msg { max-width:220px; color:#374151; line-height:1.5; }
    .enq-specs { max-width:240px; font-size:12px; color:#4b5563; line-height:1.6; white-space:pre-line; }

    .enq-badge { display:inline-block; padding:4px 10px; border-radius:999px; font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.03em; }
    .enq-badge-new { background:#fee2e2; color:#b91c1c; }
    .enq-badge-contacted { background:#fef3c7; color:#92400e; }
    .enq-badge-closed { background:#dcfce7; color:#166534; }

    .enq-empty { text-align:center; padding:48px 16px; color:#6b7280; }
</style>

<div class="enq-wrap">

    <div class="enq-header">
        <div>
            <h2>Product Enquiries</h2>
            <p>Enquiries submitted from product pages</p>
        </div>
    </div>

    <div class="enq-stats">
        <div class="enq-stat">
            <span>Total</span>
            <strong>{{ $total }}</strong>
        </div>
        <div class="enq-stat new">
            <span>New</span>
            <strong>{{ $newCount }}</strong>
        </div>
        <div class="enq-stat contacted">
            <span>Contacted</span>
            <strong>{{ $contacted }}</strong>
        </div>
        <div class="enq-stat closed">
            <span>Closed</span>
            <strong>{{ $closed }}</strong>
        </div>
    </div>

    <div class="enq-card">
        <div class="enq-table-wrap">
            <table class="enq-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Customer</th>
                        <th>Contact</th>
                        <th>Company</th>
                        <th>Message</th>
                        <th>Specifications</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                     @php $i = 1; @endphp
                    @forelse ($enquiries as $enquiry)
                        <tr>
                            <td class="enq-id">#{{ $i++ }}</td>

                            @php
                                $istTime = \Carbon\Carbon::parse($enquiry->created_at, 'UTC')->setTimezone('Asia/Kolkata');
                            @endphp
                            <td>
                                {{ $istTime->format('d M Y') }}
                                <div class="enq-muted">{{ $istTime->format('h:i A') }} IST</div>
                            </td>

                            <td>
                                <div class="enq-product">{{ $enquiry->product_name }}</div>
                                <div class="enq-muted">ID {{ $enquiry->product_id }}</div>
                                @if ($enquiry->product_url)
                                    <a class="enq-link" href="{{ $enquiry->product_url }}" target="_blank">View product</a>
                                @endif
                            </td>

                            <td class="enq-price">₹{{ number_format($enquiry->price, 2) }}</td>

                            <td>{{ $enquiry->quantity }}</td>

                            <td class="enq-customer">
                                <strong>{{ $enquiry->customer_name }}</strong>
                            </td>

                            <td>
                                <a class="enq-link" href="mailto:{{ $enquiry->customer_email }}">{{ $enquiry->customer_email }}</a>
                                @if ($enquiry->customer_phone)
                                    <div class="enq-muted">{{ $enquiry->customer_phone }}</div>
                                @endif
                            </td>

                            <td>{{ $enquiry->company ?: '-' }}</td>

                            <td class="enq-msg">{{ $enquiry->message ?: '-' }}</td>

                            <td class="enq-specs">{{ $enquiry->specifications ?: '-' }}</td>

                            <td>
                                <span class="enq-badge {{ $statusClass[$enquiry->status] ?? '' }}">
                                    {{ $enquiry->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="enq-empty">No enquiries yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection