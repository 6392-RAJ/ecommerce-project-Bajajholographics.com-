<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PaymentAnalyticsController extends Controller
{
    public function index()
    {
        
        $timezone = 'Asia/Kolkata';
        $now = Carbon::now($timezone);
        $paidStatuses = ['paid', 'success', 'successful', 'captured'];

        $period = request('period', 'today');

        $periods = [
            'today' => [
                'label' => 'Today',
                'start' => $now->copy()->startOfDay(),
                'end' => $now->copy()->endOfDay(),
                'color' => 'blue',
                'icon' => 'fas fa-calendar-day',
            ],
            'current_month' => [
                'label' => 'Current Month',
                'start' => $now->copy()->startOfMonth(),
                'end' => $now->copy()->endOfDay(),
                'color' => 'purple',
                'icon' => 'fas fa-calendar-alt',
            ],
            'last_month' => [
                'label' => 'Last Month',
                'start' => $now->copy()->subMonthNoOverflow()->startOfMonth(),
                'end' => $now->copy()->startOfMonth()->subSecond(),
                'color' => 'orange',
                'icon' => 'fas fa-calendar',
            ],
            '3_months' => [
                'label' => 'Last 3 Months',
                'start' => $now->copy()->subMonthsNoOverflow(3)->startOfDay(),
                'end' => $now->copy()->endOfDay(),
                'color' => 'cyan',
                'icon' => 'fas fa-chart-line',
            ],
            '6_months' => [
                'label' => 'Last 6 Months',
                'start' => $now->copy()->subMonthsNoOverflow(6)->startOfDay(),
                'end' => $now->copy()->endOfDay(),
                'color' => 'pink',
                'icon' => 'fas fa-wallet',
            ],
        ];

        if (!isset($periods[$period])) {
            $period = 'today';
        }

        $start = $periods[$period]['start']->copy();
        $end = $periods[$period]['end']->copy();
        ///dd($paidStatuses);
        $orderTotal = DB::table('orders')
            ->whereIn(DB::raw('LOWER(payment_status)'), $paidStatuses)
            ->sum('total_amount');
        
        $qrTotal = DB::table('razorpay_qr_checkouts')
            ->whereIn(DB::raw('LOWER(payment_status)'), $paidStatuses)
            ->sum('amount_paise');
      ///  dd($qrTotal);
        // $totalReceivedBalance = (float) $orderTotal + ((float) $qrTotal / 100);
        $totalReceivedBalance = (float) $orderTotal;
        $periodCards = [];

        foreach ($periods as $key => $item) {
            $from = $item['start']->format('Y-m-d H:i:s');
            $to = $item['end']->format('Y-m-d H:i:s');

            $orders = DB::table('orders')
                ->whereBetween('created_at', [$from, $to])
                ->whereIn(DB::raw('LOWER(payment_status)'), $paidStatuses);

            $qr = DB::table('razorpay_qr_checkouts')
                ->whereBetween('created_at', [$from, $to])
                ->whereIn(DB::raw('LOWER(payment_status)'), $paidStatuses);

            $orderAmount = (float) (clone $orders)->sum('total_amount');
            // $qrAmount = (float) (clone $qr)->sum('amount_paise') / 100;

            $periodCards[$key] = array_merge($item, [
                // 'amount' => $orderAmount + $qrAmount,
                 'amount' => $orderAmount ,
                'count' => (clone $orders)->count() + (clone $qr)->count(),
            ]);
        }

        $from = $start->format('Y-m-d H:i:s');
        $to = $end->format('Y-m-d H:i:s');

        $chartOrders = DB::table('orders')
            ->whereBetween('created_at', [$from, $to])
            ->whereIn(DB::raw('LOWER(payment_status)'), $paidStatuses)
            ->select('created_at', 'total_amount')
            ->get();

        $chartQr = DB::table('razorpay_qr_checkouts')
            ->whereBetween('created_at', [$from, $to])
            ->whereIn(DB::raw('LOWER(payment_status)'), $paidStatuses)
            ->select('created_at', 'amount_paise')
            ->get();

        $chartLabels = [];
        $orderData = [];
        $qrData = [];

        if ($period === 'today') {
            for ($hour = 0; $hour <= (int) $now->format('G'); $hour++) {
                $key = sprintf('%02d', $hour);
                $chartLabels[] = $key . ':00';
                $orderData[$key] = 0;
                $qrData[$key] = 0;
            }

            foreach ($chartOrders as $payment) {
                $key = Carbon::parse($payment->created_at, $timezone)->format('H');

                if (isset($orderData[$key])) {
                    $orderData[$key] += (float) $payment->total_amount;
                }
            }

            foreach ($chartQr as $payment) {
                $key = Carbon::parse($payment->created_at, $timezone)->format('H');

                if (isset($qrData[$key])) {
                    $qrData[$key] += (float) $payment->amount_paise / 100;
                }
            }
        } else {
            $cursor = $start->copy()->startOfDay();
            $lastDay = $end->copy()->startOfDay();

            while ($cursor->lte($lastDay)) {
                $key = $cursor->format('Y-m-d');
                $chartLabels[] = $cursor->format('d M');
                $orderData[$key] = 0;
                $qrData[$key] = 0;
                $cursor->addDay();
            }

            foreach ($chartOrders as $payment) {
                $key = Carbon::parse($payment->created_at, $timezone)->format('Y-m-d');

                if (isset($orderData[$key])) {
                    $orderData[$key] += (float) $payment->total_amount;
                }
            }

            foreach ($chartQr as $payment) {
                $key = Carbon::parse($payment->created_at, $timezone)->format('Y-m-d');

                if (isset($qrData[$key])) {
                    $qrData[$key] += (float) $payment->amount_paise / 100;
                }
            }
        }
        
        $from = $start->format('Y-m-d H:i:s');
        $to = $end->format('Y-m-d H:i:s');
        
        $orderTransactions = DB::table('orders')
            ->whereBetween('created_at', [$from, $to])
            ->select(
                'id',
                'order_number',
                'total_amount',
                'payment_status',
                'order_status',
                'paid_at',
                'created_at'
            )
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $chartOrderAmounts = array_values($orderData);
        $chartQrAmounts = array_values($qrData);
      //  dd($chartQrAmounts);
        return view('admin.transactions.payment-analytics', compact('period',
            'start','end','totalReceivedBalance','periodCards','chartLabels',
            'chartOrderAmounts','chartQrAmounts','orderTransactions'));
    }
    
    
   
}
