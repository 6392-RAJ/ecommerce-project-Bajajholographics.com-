
@extends('admin.layouts.app')

@section('content')

<style>
.analytics-page {
    color: #192640;
}
.analytics-page .analytics-card {
    background: #fff;
    border: 1px solid #e8edf5;
    border-radius: 14px;
    box-shadow: 0 4px 15px rgba(30, 50, 90, .05);
    height: 100%;
}
.analytics-page .balance-card {
    background: linear-gradient(135deg, #126b48, #159765);
    color: white;
    border: 0;
}
.analytics-page .card-inner {
    padding: 22px;
}
.analytics-page .metric-icon {
    height: 48px;
    width: 48px;
    flex: 0 0 48px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 21px;
}
.analytics-page .metric-label {
    color: #738098;
    font-size: 12px;
    margin-bottom: 7px;
}
.analytics-page .metric-value {
    font-size: 20px;
    font-weight: 700;
    overflow-wrap: anywhere;
    margin: 0;
}
.analytics-page .metric-count {
    font-size: 11px;
    color: #8792a6;
    margin-top: 7px;
}
.analytics-page .balance-card .metric-label,
.analytics-page .balance-card .metric-count {
    color: rgba(255,255,255,.8);
}
.analytics-page .blue { background: #e6efff; color: #2563eb; }
.analytics-page .purple { background: #f0e8ff; color: #7c3aed; }
.analytics-page .orange { background: #fff0df; color: #db741b; }
.analytics-page .cyan { background: #e0f8fa; color: #078b9c; }
.analytics-page .pink { background: #ffe8ef; color: #df4269; }
.analytics-page .chart-panel {
    background: white;
    border: 1px solid #e8edf5;
    border-radius: 14px;
    padding: 24px;
    box-shadow: 0 4px 15px rgba(30, 50, 90, .05);
}
.analytics-page .chart-area {
    height: 360px;
    position: relative;
}
.analytics-page .period-link {
    display: block;
    color: inherit;
    text-decoration: none;
}
.analytics-page .period-link:hover .analytics-card {
    border-color: #9bbcf8;
    transform: translateY(-2px);
    transition: .2s;
}
.analytics-page .filter-select {
    max-width: 230px;
    min-height: 42px;
    border: 1px solid #dce3ee;
    border-radius: 8px;
}
@media(max-width:767px) {
    .analytics-page .chart-area { height: 280px; }
    .analytics-page .metric-value { font-size: 17px; }
    .analytics-page .chart-panel { padding: 15px; }
}
</style>

<div class="container-fluid analytics-page">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h2 class="font-weight-bold mb-1">Payment Analytics</h2>
            <p class="text-muted mb-0">
                Payment collection overview and trends
            </p>
        </div>

        <form method="GET" action="{{ route('admin.payment-analytics') }}">
            <select name="period" class="form-control filter-select"
                    onchange="this.form.submit()">
                @foreach($periodCards as $key => $card)
                    <option value="{{ $key }}"
                        {{ $period === $key ? 'selected' : '' }}>
                        {{ $card['label'] }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="row mb-4">
        <div class="col-xl-4 col-lg-6 col-md-8 mb-3">
            <div class="analytics-card balance-card">
                <div class="card-inner">
                    <div class="d-flex align-items-center">
                        <div class="metric-icon mr-3"
                             style="background:rgba(255,255,255,.17);color:white;">
                            <i class="fas fa-wallet"></i>
                        </div>
                        <div>
                            <div class="metric-label">
                                TOTAL RECEIVED BALANCE
                            </div>
                            <h2 class="metric-value">
                                ₹{{ number_format((float)$totalReceivedBalance, 2) }}
                            </h2>
                            <div class="metric-count">
                                All-time successful payment records
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        @foreach($periodCards as $key => $card)
            <div class="col-xl-2 col-lg-4 col-md-6 mb-3">
                <a class="period-link"
                   href="{{ route('admin.payment-analytics', ['period' => $key]) }}">
                    <div class="analytics-card">
                        <div class="card-inner">
                            <div class="d-flex align-items-center mb-3">
                                <div class="metric-icon {{ $card['color'] }} mr-3">
                                    <i class="{{ $card['icon'] }}"></i>
                                </div>
                                <div class="metric-label mb-0">
                                    {{ $card['label'] }}
                                </div>
                            </div>

                            <h4 class="metric-value">
                                ₹{{ number_format((float)$card['amount'], 2) }}
                            </h4>

                            <div class="metric-count">
                                {{ $card['count'] }} successful records
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <div class="chart-panel mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div>
                <h4 class="font-weight-bold mb-1">
                    <i class="fas fa-chart-line text-primary mr-2"></i>
                    Payment Received Chart
                </h4>
                <p class="text-muted small mb-0">
                    {{ $start->format('d M Y') }}
                    –
                    {{ $end->format('d M Y') }}
                    (India time)
                </p>
            </div>

            <span class="badge badge-light p-2">
                {{ $periodCards[$period]['label'] }}
            </span>
        </div>

        <div class="chart-area">
            <canvas id="paymentAnalyticsChart"></canvas>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('paymentAnalyticsChart');

    if (!canvas || typeof Chart === 'undefined') {
        return;
    }

    const labels = @json($chartLabels);
    const orderAmounts = @json($chartOrderAmounts);
    const qrAmounts = @json($chartQrAmounts);

    new Chart(canvas, {
        type: 'line',

        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Order Payments',
                    data: orderAmounts,
                    borderColor: '#159765',
                    backgroundColor: 'rgba(21,151,101,.12)',
                    fill: true,
                    tension: .35,
                    pointRadius: 2,
                    borderWidth: 2
                },
                {
                    label: 'QR Payments',
                    data: qrAmounts,
                    borderColor: '#3978ee',
                    backgroundColor: 'rgba(57,120,238,.08)',
                    fill: true,
                    tension: .35,
                    pointRadius: 2,
                    borderWidth: 2
                }
            ]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            interaction: {
                intersect: false,
                mode: 'index'
            },

            plugins: {
                legend: {
                    position: 'top',
                    align: 'start'
                },

                tooltip: {
                    callbacks: {
                        label: function (context) {
                            return context.dataset.label + ': ' +
                                Number(context.parsed.y || 0).toLocaleString(
                                    'en-IN',
                                    {
                                        style: 'currency',
                                        currency: 'INR',
                                        minimumFractionDigits: 2
                                    }
                                );
                        }
                    }
                }
            },

            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Amount Received (₹)'
                    },
                    ticks: {
                        callback: function (value) {
                            return '₹' + Number(value).toLocaleString('en-IN');
                        }
                    }
                },

                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        maxTicksLimit: 12
                    }
                }
            }
        }
    });
});
</script>

@endsection
