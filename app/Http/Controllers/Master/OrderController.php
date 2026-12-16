<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class OrderController extends Controller
{
    private array $statuses = [
        'confirmed',
        'on_the_way',
        'delivered',
        'cancelled',
        'returned',
    ];

    public function index(Request $request)
    {
        $query = DB::table('orders')
            ->leftJoin('order_addresses', function ($join) {
                $join->on('order_addresses.order_id', '=', 'orders.id');
            })
            ->select(
                'orders.*',
                'order_addresses.name as customer_name',
                'order_addresses.phone as customer_mobile',
                'order_addresses.city as customer_city'
            );

        if ($request->filled('status') &&
            in_array($request->status, $this->statuses, true)) {
            $query->where('orders.order_status', $request->status);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('orders.order_number', 'like', "%{$search}%")
                  ->orWhere('order_addresses.name', 'like', "%{$search}%")
                  ->orWhere('order_addresses.phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('time')) {
            switch ($request->time) {
                case '30days':
                    $query->where(
                        'orders.created_at',
                        '>=',
                        now()->subDays(30)
                    );
                    break;

                case '2026':
                    $query->whereYear('orders.created_at', 2026);
                    break;

                case '2025':
                    $query->whereYear('orders.created_at', 2025);
                    break;

                case 'older':
                    $query->whereYear('orders.created_at', '<', 2025);
                    break;
            }
        }

        $orders = $query
            ->orderByDesc('orders.id')
            ->paginate(15)
            ->withQueryString();

        $counts = DB::table('orders')
            ->select('order_status', DB::raw('COUNT(*) as total'))
            ->groupBy('order_status')
            ->pluck('total', 'order_status');

        return view('admin.orders.index', [
            'orders' => $orders,
            'counts' => $counts,
            'statuses' => $this->statuses,
        ]);
    }

    public function show($id)
    {
        $order = DB::table('orders')
            ->leftJoin('order_addresses', function ($join) {
                $join->on('order_addresses.order_id', '=', 'orders.id');
            })
            ->select(
                'orders.*',
                'order_addresses.name as customer_name',
                'order_addresses.phone as customer_mobile',
                'order_addresses.pincode as customer_pincode',
                'order_addresses.address as delivery_address',
                'order_addresses.landmark as customer_landmark',
                'order_addresses.city as customer_city',
                'order_addresses.state as customer_state'
            )
            ->where('orders.id', $id)
            ->first();

        abort_if(!$order, 404);

        $items = DB::table('order_items')
            ->where('order_id', $id)
            ->orderBy('id')
            ->get();

        return view('admin.orders.show', [
            'order' => $order,
            'items' => $items,
            'statuses' => $this->statuses,
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'order_status' => [
                'required',
                'string',
                Rule::in($this->statuses),
            ],
        ]);

        $exists = DB::table('orders')
            ->where('id', $id)
            ->exists();

        abort_if(!$exists, 404, 'Order not found.');

        DB::table('orders')->where('id', $id)->update([
            'order_status' => $validated['order_status'],
            'updated_at' => now(),
        ]);
        
        

        return redirect()
            ->route('admin.orders.show', $id)
            ->with('success', 'Order status updated successfully.');
    }
    
    public function export(Request $request)
{
    $query = DB::table('orders')
        ->leftJoin(
            'order_addresses',
            'order_addresses.order_id',
            '=',
            'orders.id'
        )
        ->select(
            'orders.id',
            'orders.order_number',
            'order_addresses.name as customer_name',
            'order_addresses.phone as customer_mobile',
            'order_addresses.city as customer_city',
            'orders.total_amount',
            'orders.payment_method',
            'orders.payment_status',
            'orders.order_status',
            'orders.created_at'
        );

    // Search filter
    if ($request->filled('search')) {
        $search = trim($request->search);

        $query->where(function ($q) use ($search) {
            $q->where('orders.order_number', 'like', "%{$search}%")
                ->orWhere('order_addresses.name', 'like', "%{$search}%")
                ->orWhere('order_addresses.phone', 'like', "%{$search}%");
        });
    }

    // Delivery status filter
    if (
        $request->filled('status') &&
        in_array($request->status, $this->statuses, true)
    ) {
        $query->where('orders.order_status', $request->status);
    }

    // Date filter
    if ($request->filled('time')) {
        switch ($request->time) {
            case '30days':
                $query->where(
                    'orders.created_at',
                    '>=',
                    now()->subDays(30)
                );
                break;

            case '2026':
                $query->whereYear('orders.created_at', 2026);
                break;

            case '2025':
                $query->whereYear('orders.created_at', 2025);
                break;

            case 'older':
                $query->whereYear('orders.created_at', '<', 2025);
                break;
        }
    }

    $fileName = 'orders_' . now()->format('Y-m-d_H-i-s') . '.csv';

    return response()->streamDownload(function () use ($query) {
        $file = fopen('php://output', 'w');

        // Make CSV compatible with Excel
        fwrite($file, "\xEF\xBB\xBF");

        fputcsv($file, [
            'Order ID',
            'Order Number',
            'Customer Name',
            'Mobile',
            'City',
            'Total Amount',
            'Payment Method',
            'Payment Status',
            'Delivery Status',
            'Order Date',
        ]);

        $query->orderBy('orders.id', 'asc')
            ->chunk(500, function ($orders) use ($file) {
                foreach ($orders as $order) {
                    fputcsv($file, [
                        $order->id,
                        $order->order_number,
                        $order->customer_name ?? 'Guest',
                        $order->customer_mobile ?? '-',
                        $order->customer_city ?? '-',
                        $order->total_amount,
                        $order->payment_method ?? '-',
                        $order->payment_status ?? 'unknown',
                        $order->order_status ?? 'confirmed',
                        $order->created_at ?? '',
                    ]);
                }
            });

        fclose($file);
    }, $fileName, [
        'Content-Type' => 'text/csv; charset=UTF-8',
    ]);
}
}
