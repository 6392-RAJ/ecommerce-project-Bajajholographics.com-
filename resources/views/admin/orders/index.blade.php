@extends('admin.layouts.app')

@section('content')
<style>
    .card .form-label {
        font-size: 14px;
        color: #343a40;
    }

    .card .form-control,
    .card .form-select,
    .card .input-group-text {
        min-height: 44px;
        font-size: 14px;
        border-color: #ced4da;
        border-radius: 5px;
    }

    .card .input-group-text {
        border-radius: 5px 0 0 5px;
    }

    .card .input-group .form-control {
        border-radius: 0 5px 5px 0;
    }

    .card .form-control:focus,
    .card .form-select:focus {
        border-color: #80bdff;
        box-shadow: 0 0 0 0.15rem rgba(0, 123, 255, 0.15);
    }

    .card .btn {
        min-height: 44px;
        padding: 10px 16px;
        border-radius: 5px;
        font-size: 14px;
        font-weight: 600;
        white-space: nowrap;
    }

    @media (max-width: 991.98px) {
        .card .btn {
            flex: 1;
        }
    }
</style>
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Order Management</h2>
            <p class="text-muted mb-0">Manage orders and delivery status</p>
        </div>
        <span class="badge bg-dark fs-6">
            Total Orders: {{ $orders->total() }}
        </span>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    @php
        $labels = [
            'confirmed' => 'Order Placed',
            'on_the_way' => 'On the way',
            'delivered' => 'Delivered',
            'cancelled' => 'Cancelled',
            'returned' => 'Returned',
        ];

        $badgeClasses = [
            'confirmed' => 'bg-secondary',
            'on_the_way' => 'bg-warning text-dark',
            'delivered' => 'bg-success',
            'cancelled' => 'bg-danger',
            'returned' => 'bg-info text-dark',
        ];
    @endphp

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg">
            <a href="{{ route('admin.orders.index') }}"
               class="text-decoration-none text-dark">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small">All Orders</div>
                        <h3>{{ $orders->total() }}</h3>
                    </div>
                </div>
            </a>
        </div>

        @foreach($statuses as $status)
            <div class="col-6 col-lg">
                <a href="{{ route('admin.orders.index', ['status' => $status]) }}"
                   class="text-decoration-none text-dark">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <div class="text-muted small">
                                {{ $labels[$status] ?? $status }}
                            </div>
                            <h3>{{ $counts[$status] ?? 0 }}</h3>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <div class="card border-0 shadow-sm mb-4"
                 style="border-radius: 8px;">
            
                <div class="card-body p-3 p-md-4">
            
                    <form method="GET"
                          action="{{ route('admin.orders.index') }}">
            
                        <div class="row g-3 align-items-end">
            
                            <div class="col-12 col-lg-4">
                            
            
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="fas fa-search text-secondary"></i>
                                    </span>
            
                                    <input type="text"
                                           id="search"
                                           name="search"
                                           class="form-control border-start-0 ps-0"
                                           placeholder="Order number, customer or mobile"
                                           value="{{ request('search') }}">
                                </div>
                            </div>
        
                            <div class="col-12 col-sm-6 col-lg-3">
                                <label for="status"
                                       class="form-label fw-semibold text-dark mb-2">
                                    Delivery Status
                                </label>
            
                                <select name="status"
                                        id="status"
                                        class="form-select">
                                    <option value="">All statuses</option>
            
                                    @foreach($statuses as $status)
                                        <option value="{{ $status }}"
                                            @selected(request('status') === $status)>
                                            {{ $labels[$status] ?? $status }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
            
                            <div class="col-12 col-sm-6 col-lg-2">
                                <label for="time"
                                       class="form-label fw-semibold text-dark mb-2">
                                    Order Date
                                </label>
            
                                <select name="time"
                                        id="time"
                                        class="form-select">
            
                                    <option value="">All time</option>
            
                                    <option value="30days"
                                        @selected(request('time') === '30days')>
                                        Last 30 days
                                    </option>
            
                                    <option value="2026"
                                        @selected(request('time') === '2026')>
                                        2026
                                    </option>
            
                                    <option value="2025"
                                        @selected(request('time') === '2025')>
                                        2025
                                    </option>
            
                                    <option value="older"
                                        @selected(request('time') === 'older')>
                                        Before 2025
                                    </option>
                                </select>
                            </div>
            
                            <div class="col-12 col-lg-3">
                                <div class="d-flex gap-2">
            
                                    <button type="submit"
                                            class="btn btn-primary flex-grow-2">
                                        <i class="fas fa-filter me-1"></i>
                                        Filter
                                    </button>
                                &nbsp;
                                    <a href="{{ route('admin.orders.index') }}"
                                       class="btn btn-outline-secondary">
                                        <i class="fas fa-undo me-1"></i>
                                        Reset
                                    </a>
                                    <a href="{{ route('admin.orders.export', request()->query()) }}"
                                       class="btn btn-success">
                                        <i class="fas fa-file-excel me-1"></i>
                                        Export
                                    </a>
            
                                </div>
                            </div>
            
                        </div>
            
                    </form>
            
                </div>
            </div>

        </div>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Order Number</th>
                        <th>Customer</th>
                        <th>Mobile</th>
                        <th>City</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Delivery Status</th>
                        <th>Order Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($orders as $order)
                        @php
                            $status = $order->order_status ?? 'confirmed';
                        @endphp

                        <tr>
                            <td class="fw-semibold">
                                {{ $order->order_number }}
                            </td>
                            <td>{{ $order->customer_name ?? 'Guest' }}</td>
                            <td>{{ $order->customer_mobile ?? '-' }}</td>
                            <td>{{ $order->customer_city ?? '-' }}</td>
                            <td class="fw-semibold">
                                ₹{{ number_format((float)$order->total_amount, 2) }}
                            </td>
                            <td>
                                <div>{{ $order->payment_method ?? '-' }}</div>
                                <small class="text-muted">
                                    {{ ucfirst($order->payment_status ?? 'unknown') }}
                                </small>
                            </td>
                            <td>
                                <span class="badge {{ $badgeClasses[$status] ?? 'bg-secondary' }}">
                                    {{ $labels[$status] ?? $status }}
                                </span>
                            </td>
                            <td>
                                {{ $order->created_at
                                    ? \Carbon\Carbon::parse($order->created_at)->format('d M Y, h:i A')
                                    : '-' }}
                            </td>
                            <td>
                                <a href="{{ route('admin.orders.show', $order->id) }}"
                                   class="btn btn-sm btn-primary">
                                    View / Manage
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                No orders found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3" >

            <div class="text-muted small">
                Showing {{ $orders->firstItem() ?? 0 }}
                to {{ $orders->lastItem() ?? 0 }}
                of {{ $orders->total() }} orders
            </div>
        
            <div style="margin-left:520px">
                {{ $orders->links('pagination::bootstrap-5') }}
            </div>
        
        </div>
    </div>
</div>
@endsection
