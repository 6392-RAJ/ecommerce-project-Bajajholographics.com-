@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Payment Transactions</h1>
            <p class="text-muted mb-0">
                Monitor payments, QR checkouts and order revenue.
            </p>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('transactions.index') }}">
                <div class="row align-items-end">

                    <div class="col-md-2 mb-3">
                        <label>Period</label>
                        <select name="period" id="period" class="form-control">
                            <option value="today" {{ $period === 'today' ? 'selected' : '' }}>Today</option>
                            <option value="week" {{ $period === 'week' ? 'selected' : '' }}>This Week</option>
                            <option value="month" {{ $period === 'month' ? 'selected' : '' }}>This Month</option>
                            <option value="year" {{ $period === 'year' ? 'selected' : '' }}>This Year</option>
                            <option value="custom" {{ $period === 'custom' ? 'selected' : '' }}>Custom Range</option>
                        </select>
                    </div>

                    <div class="col-md-2 mb-3">
                        <label>From Date</label>
                        <input type="date" name="from_date"
                               class="form-control"
                               value="{{ request('from_date', $start->format('Y-m-d')) }}">
                    </div>

                    <div class="col-md-2 mb-3">
                        <label>To Date</label>
                        <input type="date" name="to_date"
                               class="form-control"
                               value="{{ request('to_date', $end->format('Y-m-d')) }}">
                    </div>

                    <div class="col-md-2 mb-3">
                        <label>Order Payment Status</label>
                        <select name="status" class="form-control">
                            <option value="">All Statuses</option>
                            @foreach(['paid', 'success', 'captured', 'failed', 'pending', 'created'] as $status)
                                <option value="{{ $status }}"
                                    {{ request('status') === $status ? 'selected' : '' }}>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 mb-3">
                        <label>Search</label>
                        <input type="text" name="search"
                               class="form-control"
                               placeholder="Order / Payment / QR ID"
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-md-2 mb-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter"></i> 
                        </button>
                        <a href="{{ route('transactions.index') }}"
                           class="btn btn-secondary mt-1">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <div class="row">

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-left-success h-100">
                <div class="card-body">
                    <div class="text-muted text-uppercase small">
                        Successful Revenue
                    </div>
                    <h3 class="text-success mt-2 mb-1">
                        ₹{{ number_format((float) $successfulRevenue, 2) }}
                    </h3>
                    <div class="small text-muted">
                        {{ $successfulCount }} successful orders
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-left-danger h-100">
                <div class="card-body">
                    <div class="text-muted text-uppercase small">
                        Failed Payments
                    </div>
                    <h3 class="text-danger mt-2 mb-1">
                        {{ $failedOrderCount + $qrFailedCount }}
                    </h3>
                    <div class="small text-muted">
                        Orders: {{ $failedOrderCount }} |
                        QR: {{ $qrFailedCount }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-left-warning h-100">
                <div class="card-body">
                    <div class="text-muted text-uppercase small">
                        Pending Payments
                    </div>
                    <h3 class="text-warning mt-2 mb-1">
                        {{ $pendingOrderCount + $qrPendingCount }}
                    </h3>
                    <div class="small text-muted">
                        Orders: {{ $pendingOrderCount }} |
                        QR: {{ $qrPendingCount }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-left-primary h-100">
                <div class="card-body">
                    <div class="text-muted text-uppercase small">
                        QR Checkouts
                    </div>
                    <h3 class="mt-2 mb-1">{{ $qrTotalCount }}</h3>
                    <div class="small text-muted">
                        Paid: {{ $qrPaidCount }}
                    </div>
                </div>
            </div>
        </div>

    </div>

    <p class="text-muted small mb-4">
        Period:
        {{ $start->format('d M Y') }} –
        {{ $end->format('d M Y') }}
        (India time)
    </p>

    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">Order Payments</h3>
            <a href="{{ route('admin.transactions.payment-export', request()->except('orders_page', 'qr_page')) }}"
               class="btn btn-success btn-sm ml-auto">
                <i class="fas fa-file-excel mr-1"></i>
                Export to Excel
            </a>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>Order No.</th>
                        <th>Amount</th>
                        <th>Payment Status</th>
                        <th>Order Status</th>
                        <th>Paid At</th>
                        <th>Created At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orderTransactions as $transaction)
                        @php
                            $paymentStatus = strtolower($transaction->payment_status ?? 'unknown');

                            $badgeClass = in_array($paymentStatus, [
                                'paid', 'success', 'successful', 'captured'
                            ]) ? 'success' : (
                                in_array($paymentStatus, ['failed', 'failure'])
                                    ? 'danger'
                                    : 'warning'
                            );
                        @endphp

                        <tr>
                            <td>{{ $transaction->order_number }}</td>
                            <td>₹{{ number_format((float) $transaction->total_amount, 2) }}</td>
                            <td>
                                <span class="badge badge-{{ $badgeClass }}">
                                    {{ ucfirst($paymentStatus) }}
                                </span>
                            </td>
                            <td>{{ ucfirst($transaction->order_status ?? 'N/A') }}</td>
                            <td>
                                {{ $transaction->paid_at
                                    ? \Carbon\Carbon::parse($transaction->paid_at)->format('d M Y, h:i:s A')
                                    : '—' }}
                            </td>
                            <td>
                                {{ $transaction->created_at
                                    ? \Carbon\Carbon::parse($transaction->created_at)->format('d M Y, h:i:s A')
                                    : '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                No orders found for this period.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3">

                <div class="text-muted small">
                    Showing {{ $orderTransactions->firstItem() ?? 0 }}
                    to {{ $orderTransactions->lastItem() ?? 0 }}
                    of {{ $orderTransactions->total() }} transactions
                </div>
            
                <div>
                    {{ $orderTransactions->links('pagination::bootstrap-4') }}
                </div>
            
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">Razorpay QR Transactions</h3>
        </div>

        <div class="card-body">

            <form method="GET" action="{{ route('transactions.index') }}"
                  class="form-inline mb-3">

                <input type="hidden" name="period" value="{{ $period }}">
                <input type="hidden" name="from_date" value="{{ request('from_date', $start->format('Y-m-d')) }}">
                <input type="hidden" name="to_date" value="{{ request('to_date', $end->format('Y-m-d')) }}">
                <input type="hidden" name="search" value="{{ request('search') }}">

                <label class="mr-2">QR Status</label>

                <select name="qr_status" class="form-control mr-2 mb-2">
                    <option value="">All QR statuses</option>
                    @foreach(['paid', 'failed', 'failure', 'expired', 'pending', 'created', 'active'] as $qrStatus)
                        <option value="{{ $qrStatus }}"
                            {{ request('qr_status') === $qrStatus ? 'selected' : '' }}>
                            {{ ucfirst($qrStatus) }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="btn btn-primary mb-2">
                    Filter QR
                </button>
                &nbsp;
                 <a href="{{ route('admin.transactions.qr-export', request()->query()) }}"
                   class="btn btn-success">
                    <i class="fas fa-file-excel"></i>
                     Export QR Transactions
                </a>
            </form>
            

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>QR ID</th>
                            <th>Payment ID</th>
                            <th>Order ID</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Updated At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($qrTransactions as $transaction)
                            @php
                                $qrStatusValue = strtolower($transaction->payment_status ?? 'unknown');

                                $qrBadge = in_array($qrStatusValue, [
                                    'paid', 'success', 'successful', 'captured'
                                ]) ? 'success' : (
                                    in_array($qrStatusValue, ['failed', 'failure', 'expired'])
                                        ? 'danger'
                                        : 'warning'
                                );
                            @endphp

                            <tr>
                                <td>{{ $transaction->qr_id }}</td>
                                <td>{{ $transaction->payment_id ?: '—' }}</td>
                                <td>{{ $transaction->order_id ?: '—' }}</td>
                                <td>₹{{ number_format(((float) $transaction->amount_paise) / 100, 2) }}</td>
                                <td>
                                    <span class="badge badge-{{ $qrBadge }}">
                                        {{ ucfirst($qrStatusValue) }}
                                    </span>
                                </td>
                                <td>
                                    {{ $transaction->created_at
                                        ? \Carbon\Carbon::parse($transaction->created_at)->format('d M Y, h:i:s A')
                                        : '—' }}
                                </td>
                                <td>
                                    {{ $transaction->updated_at
                                        ? \Carbon\Carbon::parse($transaction->updated_at)->format('d M Y, h:i:s A')
                                        : '—' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    No QR checkout records found for this period.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

          <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3">

            <div class="text-muted small">
                Showing {{ $qrTransactions->firstItem() ?? 0 }}
                to {{ $qrTransactions->lastItem() ?? 0 }}
                of {{ $qrTransactions->total() }} QR transactions
            </div>
        
            <div>
                {{ $qrTransactions->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>
        
        </div>

        </div>
    </div>

</div>

@endsection