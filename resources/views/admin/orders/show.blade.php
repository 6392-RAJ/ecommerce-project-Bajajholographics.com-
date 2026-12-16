@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-4">

    @php
        $labels = [
            'pending' => 'Order Placed',
            'on_the_way' => 'On the way',
            'delivered' => 'Delivered',
            'cancelled' => 'Cancelled',
            'returned' => 'Returned',
        ];

        $badgeClasses = [
            'pending' => 'bg-secondary',
            'on_the_way' => 'bg-warning text-dark',
            'delivered' => 'bg-success',
            'cancelled' => 'bg-danger',
            'returned' => 'bg-info text-dark',
        ];
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="mb-1">Order Details</h2>
            <div class="text-muted">
                {{ $order->order_number }}
            </div>
        </div>

        <a href="{{ route('admin.orders.index') }}"
           class="btn btn-outline-secondary">
            Back to Orders
        </a>
    </div>

    @if(session('success'))
        <div id="success-message" class="alert alert-success">
            {{ session('success') }}
        </div>
    
        <script>
            setTimeout(function () {
                const message = document.getElementById('success-message');
    
                if (message) {
                    message.style.transition = 'opacity 0.5s ease';
                    message.style.opacity = '0';
    
                    setTimeout(function () {
                        message.remove();
                    }, 500);
                }
            }, 5000);
        </script>
    @endif

    <div class="row g-4">

        <div class="col-lg-7">

            <div class="card shadow-sm mb-4">
                <div class="card-header fw-semibold">Customer & Order Information</div>

                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="text-muted small">Order Number</div>
                            <div class="fw-semibold">{{ $order->order_number }}</div>
                        </div>

                        <div class="col-sm-6">
                            <div class="text-muted small">Order Date</div>
                            <div>
                                {{ $order->created_at
                                    ? \Carbon\Carbon::parse($order->created_at)->format('d M Y, h:i A')
                                    : '-' }}
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="text-muted small">Customer</div>
                            <div>{{ $order->customer_name ?? 'Guest' }}</div>
                        </div>

                        <div class="col-sm-6">
                            <div class="text-muted small">Mobile</div>
                            <div>{{ $order->customer_mobile ?? '-' }}</div>
                        </div>

                        <div class="col-12">
                            <div class="text-muted small">Delivery Address</div>
                            <div>
                                {{ $order->delivery_address ?? 'Address not available' }}
                                @if(!empty($order->customer_landmark))
                                    , {{ $order->customer_landmark }}
                                @endif
                                <br>
                                {{ $order->customer_city ?? '' }}
                                @if(!empty($order->customer_state))
                                    , {{ $order->customer_state }}
                                @endif
                                @if(!empty($order->customer_pincode))
                                    - {{ $order->customer_pincode }}
                                @endif
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="text-muted small">Payment Method</div>
                            <div>{{ $order->payment_method ?? '-' }}</div>
                        </div>

                        <div class="col-sm-6">
                            <div class="text-muted small">Payment Status</div>
                            <div>{{ ucfirst($order->payment_status ?? 'unknown') }}</div>
                        </div>

                        <div class="col-sm-6">
                            <div class="text-muted small">Delivery Status</div>
                            <span class="badge {{ $badgeClasses[$order->order_status] ?? 'bg-secondary' }}">
                                {{ $labels[$order->order_status] ?? $order->order_status }}
                            </span>
                        </div>

                        <div class="col-sm-6">
                            <div class="text-muted small">Order Total</div>
                            <div class="fs-5 fw-bold">
                                ₹{{ number_format((float)$order->total_amount, 2) }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header fw-semibold">Ordered Products</div>

                <div class="table-responsive">
                    <table class="table table-striped align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Qty</th>
                                <th>Unit Price</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($items as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            @if(!empty($item->product_image))
                                                <img
                                                    src="{{ env('FRONTEND_URL') }}/products/{{ $item->product_image }}"
                                                    alt="{{ $item->product_name }}"
                                                    style="width:55px;height:55px;object-fit:contain"
                                                >
                                            @endif
                                            <span>{{ $item->product_name }}</span>
                                        </div>
                                    </td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>₹{{ number_format((float)$item->price, 2) }}</td>
                                    <td>
                                        ₹{{ number_format((float)$item->price * (int)$item->quantity, 2) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4">
                                        No products found for this order.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-header fw-semibold">Manage Delivery Status</div>

                <div class="card-body">
                    <p class="text-muted">
                        Update the order's delivery status below.
                        Payment status will not be changed.
                    </p>

                    <form method="POST"
                          action="{{ route('admin.orders.status', $order->id) }}">
                        @csrf
                        @method('PATCH')

                        <div class="mb-3">
                            <label for="order_status" class="form-label">
                                Delivery Status
                            </label>

                            <select name="order_status"
                                    id="order_status"
                                    class="form-select"
                                    required>
                                @foreach($statuses as $status)
                                    <option value="{{ $status }}"
                                        @selected($order->order_status === $status)>
                                        {{ $labels[$status] ?? $status }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="btn btn-success w-100">
                            Save Delivery Status
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
