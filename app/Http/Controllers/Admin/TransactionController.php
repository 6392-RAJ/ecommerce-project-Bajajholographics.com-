<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $timezone = 'Asia/Kolkata';

        // Selected reporting period
        $period = $request->input('period', 'today');

        $now = Carbon::now($timezone);

        switch ($period) {
            case 'week':
                $start = $now->copy()->startOfWeek();
                $end = $now->copy()->endOfWeek();
                break;

            case 'month':
                $start = $now->copy()->startOfMonth();
                $end = $now->copy()->endOfMonth();
                break;

            case 'year':
                $start = $now->copy()->startOfYear();
                $end = $now->copy()->endOfYear();
                break;

            case 'custom':
                $start = Carbon::parse(
                    $request->input('from_date', $now->toDateString()),
                    $timezone
                )->startOfDay();

                $end = Carbon::parse(
                    $request->input('to_date', $now->toDateString()),
                    $timezone
                )->endOfDay();

                if ($start->gt($end)) {
                    [$start, $end] = [
                        $end->copy()->startOfDay(),
                        $start->copy()->endOfDay()
                    ];
                }
                break;

            default:
                $period = 'today';
                $start = $now->copy()->startOfDay();
                $end = $now->copy()->endOfDay();
        }

        $from = $start->format('Y-m-d H:i:s');
        $to = $end->format('Y-m-d H:i:s');

        $orders = DB::table('orders')
            ->whereBetween('created_at', [$from, $to]);

        $totalOrders = (clone $orders)->count();

        $successfulOrders = (clone $orders)
            ->whereIn(DB::raw('LOWER(payment_status)'), [
                'paid', 'success', 'successful', 'captured'
            ]);

        $successfulCount = (clone $successfulOrders)->count();

        $successfulRevenue = (clone $successfulOrders)
            ->sum('total_amount');

        $failedOrders = (clone $orders)
            ->whereIn(DB::raw('LOWER(payment_status)'), [
                'failed', 'failure'
            ]);

        $failedOrderCount = (clone $failedOrders)->count();

        $pendingOrders = (clone $orders)
            ->whereIn(DB::raw('LOWER(payment_status)'), [
                'pending', 'created', 'processing'
            ]);

        $pendingOrderCount = (clone $pendingOrders)->count();

        $qrCheckouts = DB::table('razorpay_qr_checkouts')
            ->whereBetween('created_at', [$from, $to]);

        $qrTotalCount = (clone $qrCheckouts)->count();

        $qrFailedCount = (clone $qrCheckouts)
            ->whereIn(DB::raw('LOWER(payment_status)'), [
                'failed', 'failure', 'expired'
            ])
            ->count();

        $qrPendingCount = (clone $qrCheckouts)
            ->whereIn(DB::raw('LOWER(payment_status)'), [
                'pending', 'created', 'active'
            ])
            ->count();

        $qrPaidCount = (clone $qrCheckouts)
            ->whereIn(DB::raw('LOWER(payment_status)'), [
                'paid', 'success', 'successful', 'captured'
            ])
            ->count();

        $orderQuery = DB::table('orders')
            ->select(
                'id',
                'order_number',
                'total_amount',
                'payment_status',
                'order_status',
                'paid_at',
                'created_at'
            )
            ->whereBetween('created_at', [$from, $to]);

        if ($request->filled('status')) {
            $orderQuery->where(
                'payment_status',
                $request->input('status')
            );
        }

        if ($request->filled('search')) {
            $search = $request->input('search');

            $orderQuery->where(function ($query) use ($search) {
                $query->where('order_number', 'like', "%{$search}%")
                    ->orWhere('payment_status', 'like', "%{$search}%");
            });
        }

        $orderTransactions = $orderQuery
            ->orderByDesc('created_at')
            ->paginate(15, ['*'], 'orders_page')
            ->withQueryString();

        $qrQuery = DB::table('razorpay_qr_checkouts')
            ->select(
                'id',
                'qr_id',
                'payment_id',
                'order_id',
                'amount_paise',
                'payment_status',
                'created_at',
                'updated_at'
            )
            ->whereBetween('created_at', [$from, $to]);

        if ($request->filled('qr_status')) {
            $qrQuery->where(
                'payment_status',
                $request->input('qr_status')
            );
        }

        if ($request->filled('search')) {
            $search = $request->input('search');

            $qrQuery->where(function ($query) use ($search) {
                $query->where('qr_id', 'like', "%{$search}%")
                    ->orWhere('payment_id', 'like', "%{$search}%")
                    ->orWhere('order_id', 'like', "%{$search}%")
                    ->orWhere('payment_status', 'like', "%{$search}%");
            });
        }

        $qrTransactions = $qrQuery
            ->orderByDesc('created_at')
            ->paginate(15, ['*'], 'qr_page')
            ->withQueryString();

        return view('admin.transactions.index', compact(
            'period','start','end','totalOrders','successfulCount',
            'successfulRevenue','failedOrderCount','pendingOrderCount',
            'qrTotalCount','qrFailedCount','qrPendingCount','qrPaidCount',
            'orderTransactions','qrTransactions'));
    }
    public function exportQrTransactions(Request $request)
    {
        $timezone = 'Asia/Kolkata';
        $now = Carbon::now($timezone);
    
        // Use the same reporting period as index()
        $period = $request->input('period', 'today');
    
        switch ($period) {
            case 'week':
                $start = $now->copy()->startOfWeek();
                $end = $now->copy()->endOfWeek();
                break;
    
            case 'month':
                $start = $now->copy()->startOfMonth();
                $end = $now->copy()->endOfMonth();
                break;
    
            case 'year':
                $start = $now->copy()->startOfYear();
                $end = $now->copy()->endOfYear();
                break;
    
            case 'custom':
                $start = Carbon::parse(
                    $request->input('from_date', $now->toDateString()),
                    $timezone
                )->startOfDay();
    
                $end = Carbon::parse(
                    $request->input('to_date', $now->toDateString()),
                    $timezone
                )->endOfDay();
    
                if ($start->gt($end)) {
                    [$start, $end] = [
                        $end->copy()->startOfDay(),
                        $start->copy()->endOfDay(),
                    ];
                }
                break;
    
            default:
                $start = $now->copy()->startOfDay();
                $end = $now->copy()->endOfDay();
        }
    
        $from = $start->format('Y-m-d H:i:s');
        $to = $end->format('Y-m-d H:i:s');
    
        // Same QR transaction query as index()
        $query = DB::table('razorpay_qr_checkouts')
            ->select(
                'id',
                'qr_id',
                'payment_id',
                'order_id',
                'amount_paise',
                'payment_status',
                'created_at',
                'updated_at'
            )
            ->whereBetween('created_at', [$from, $to]);
    
        if ($request->filled('qr_status')) {
            $query->where(
                'payment_status',
                $request->input('qr_status')
            );
        }
    
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
    
            $query->where(function ($q) use ($search) {
                $q->where('qr_id', 'like', "%{$search}%")
                    ->orWhere('payment_id', 'like', "%{$search}%")
                    ->orWhere('order_id', 'like', "%{$search}%")
                    ->orWhere('payment_status', 'like', "%{$search}%");
            });
        }
    
        $fileName = 'qr_transactions_'
            . now()->format('Y-m-d_H-i-s') . '.csv';
    
        return response()->streamDownload(function () use ($query) {
            $file = fopen('php://output', 'w');
    
            // UTF-8 BOM for Microsoft Excel
            fwrite($file, "\xEF\xBB\xBF");
    
            fputcsv($file, [
                'ID',
                'QR ID',
                'Payment ID',
                'Order ID',
                'Amount (INR)',
                'Payment Status',
                'Created At',
                'Updated At',
            ]);
    
            $query->orderByDesc('created_at')
                ->chunk(500, function ($transactions) use ($file) {
                    foreach ($transactions as $transaction) {
                        fputcsv($file, [
                            $transaction->id,
                            $transaction->qr_id ?? '',
                            $transaction->payment_id ?? '',
                            $transaction->order_id ?? '',
                            number_format(
                                (float) ($transaction->amount_paise ?? 0) / 100,
                                2,
                                '.',
                                ''
                            ),
                            $transaction->payment_status ?? '',
                            $transaction->created_at ?? '',
                            $transaction->updated_at ?? '',
                        ]);
                    }
                });
    
            fclose($file);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
    
    
    public function exportOrderTransactions(Request $request)
    {
        $timezone = 'Asia/Kolkata';
        $now = Carbon::now($timezone);
    
        $period = $request->input('period', 'today');
    
        switch ($period) {
            case 'week':
                $start = $now->copy()->startOfWeek();
                $end = $now->copy()->endOfWeek();
                break;
    
            case 'month':
                $start = $now->copy()->startOfMonth();
                $end = $now->copy()->endOfMonth();
                break;
    
            case 'year':
                $start = $now->copy()->startOfYear();
                $end = $now->copy()->endOfYear();
                break;
    
            case 'custom':
                $start = Carbon::parse(
                    $request->input('from_date', $now->toDateString()),
                    $timezone
                )->startOfDay();
    
                $end = Carbon::parse(
                    $request->input('to_date', $now->toDateString()),
                    $timezone
                )->endOfDay();
    
                if ($start->gt($end)) {
                    [$start, $end] = [
                        $end->copy()->startOfDay(),
                        $start->copy()->endOfDay()
                    ];
                }
                break;
    
            default:
                $start = $now->copy()->startOfDay();
                $end = $now->copy()->endOfDay();
                break;
        }
    
        $from = $start->format('Y-m-d H:i:s');
        $to = $end->format('Y-m-d H:i:s');
    
        // Same query and filters as the Order Payments table
        $query = DB::table('orders')
            ->select(
                'id',
                'order_number',
                'total_amount',
                'payment_status',
                'order_status',
                'paid_at',
                'created_at'
            )
            ->whereBetween('created_at', [$from, $to]);
    
        if ($request->filled('status')) {
            $query->where(
                'payment_status',
                $request->input('status')
            );
        }
    
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
    
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('payment_status', 'like', "%{$search}%");
            });
        }
    
        $fileName = 'order_payments_'
            . now()->format('Y-m-d_H-i-s') . '.csv';
    
        return response()->streamDownload(function () use ($query) {
            $file = fopen('php://output', 'w');
    
            fwrite($file, "\xEF\xBB\xBF");
    
            fputcsv($file, [
                'Order No.',
                'Amount (INR)',
                'Payment Status',
                'Order Status',
                'Paid At',
                'Created At'
            ]);
    
            $query->orderByDesc('id')
                ->chunk(500, function ($orders) use ($file) {
                    foreach ($orders as $order) {
                        fputcsv($file, [
                            $order->order_number ?? '',
                            number_format(
                                (float) $order->total_amount,
                                2,
                                '.',
                                ''
                            ),
                            $order->payment_status ?? '',
                            $order->order_status ?? '',
                            $order->paid_at ?? '',
                            $order->created_at ?? ''
                        ]);
                    }
                });
    
            fclose($file);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8'
        ]);
    }

}