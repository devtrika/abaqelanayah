@extends('admin.layout')

@section('title', trans('admin::dashboard.dashboard'))

@section('content_header')
    <h2 class="pull-left">{{ trans('admin::dashboard.dashboard') }}</h2>
@endsection

@php
    $canOrders = auth()->user()->hasAccess('admin.orders.index');
    $statusTotal = max($ordersByStatus->sum(), 1);
    $currencySymbol = trim(preg_replace('/\d[\d.,]*|\x{200F}|\x{200E}|\x{00A0}/u', '', \App\Support\Money::inDefaultCurrency(0)->format()));
@endphp

@section('content')
    <div class="stats">
        <div class="stats-kpis">
            @if ($canOrders)
                <div class="stats-kpi">
                    <span class="stats-kpi__icon"><i class="fa fa-money"></i></span>
                    <span class="stats-kpi__label">{{ trans('admin::dashboard.total_sales') }}</span>
                    <strong class="stats-kpi__value">{{ $totalSales->format() }}</strong>
                    <span class="stats-kpi__meta">{{ trans('dashboard.month_sales') }}: {{ $monthSales->format() }}</span>
                </div>

                <a class="stats-kpi" href="{{ route('admin.orders.index') }}">
                    <span class="stats-kpi__icon"><i class="fa fa-shopping-cart"></i></span>
                    <span class="stats-kpi__label">{{ trans('admin::dashboard.total_orders') }}</span>
                    <strong class="stats-kpi__value">{{ number_format($totalOrders) }}</strong>
                    <span class="stats-kpi__meta">{{ trans('dashboard.month_orders', ['count' => $monthOrders]) }}</span>
                </a>
            @endif

            @hasAccess('admin.products.index')
                <a class="stats-kpi" href="{{ route('admin.products.index') }}">
                    <span class="stats-kpi__icon"><i class="fa fa-cubes"></i></span>
                    <span class="stats-kpi__label">{{ trans('admin::dashboard.total_products') }}</span>
                    <strong class="stats-kpi__value">{{ number_format($totalProducts) }}</strong>
                </a>
            @endHasAccess

            @hasAccess('admin.users.index')
                <a class="stats-kpi" href="{{ route('admin.users.index') }}">
                    <span class="stats-kpi__icon"><i class="fa fa-users"></i></span>
                    <span class="stats-kpi__label">{{ trans('admin::dashboard.total_customers') }}</span>
                    <strong class="stats-kpi__value">{{ number_format($totalCustomers) }}</strong>
                </a>
            @endHasAccess

            @if ($canOrders)
                <div class="stats-kpi stats-kpi--soft">
                    <span class="stats-kpi__icon"><i class="fa fa-calculator"></i></span>
                    <span class="stats-kpi__label">{{ trans('dashboard.average_order') }}</span>
                    <strong class="stats-kpi__value">{{ $averageOrder->format() }}</strong>
                </div>

                <a class="stats-kpi stats-kpi--soft" href="{{ route('admin.orders.index') }}">
                    <span class="stats-kpi__icon"><i class="fa fa-clock-o"></i></span>
                    <span class="stats-kpi__label">{{ trans('dashboard.open_orders') }}</span>
                    <strong class="stats-kpi__value">{{ number_format($openOrders) }}</strong>
                </a>
            @endif
        </div>

        @if ($canOrders)
            <div class="stats-grid">
                <section class="stats-card stats-card--wide">
                    <header class="stats-card__head">
                        <h3><i class="fa fa-bar-chart"></i> {{ trans('admin::dashboard.sales_analytics_title') }}</h3>
                        <div class="stats-tabs" role="tablist">
                            @foreach (['week', 'month', 'year'] as $period)
                                <button type="button" class="stats-tab @if ($period === 'month') is-active @endif" data-period="{{ $period }}">{{ trans("dashboard.periods.{$period}") }}</button>
                            @endforeach
                        </div>
                    </header>

                    <div class="stats-chart__totals">
                        <div><span>{{ trans('dashboard.sales') }}</span><strong data-total="sales">0</strong></div>
                        <div><span>{{ trans('dashboard.orders') }}</span><strong data-total="orders">0</strong></div>
                    </div>

                    <div class="stats-chart">
                        <canvas id="stats-sales-chart"></canvas>
                    </div>
                </section>

                <section class="stats-card">
                    <header class="stats-card__head">
                        <h3><i class="fa fa-pie-chart"></i> {{ trans('dashboard.orders_by_status') }}</h3>
                    </header>

                    @forelse ($ordersByStatus as $status => $count)
                        <div class="stats-status">
                            <div class="stats-status__row">
                                <span class="stats-badge stats-badge--{{ $status }}">{{ trans("order::statuses.{$status}") }}</span>
                                <strong>{{ $count }}</strong>
                            </div>
                            <div class="stats-status__bar"><span class="stats-badge--{{ $status }}" style="width: {{ round($count / $statusTotal * 100, 1) }}%"></span></div>
                        </div>
                    @empty
                        <p class="stats-empty">{{ trans('admin::dashboard.no_data') }}</p>
                    @endforelse
                </section>

                <section class="stats-card stats-card--wide">
                    <header class="stats-card__head">
                        <h3><i class="fa fa-shopping-cart"></i> {{ trans('admin::dashboard.latest_orders') }}</h3>
                        <a href="{{ route('admin.orders.index') }}" class="stats-link">{{ trans('dashboard.view_all') }}</a>
                    </header>

                    <div class="table-responsive">
                        <table class="table stats-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ trans('admin::dashboard.table.customer') }}</th>
                                    <th>{{ trans('admin::dashboard.table.latest_orders.status') }}</th>
                                    <th>{{ trans('dashboard.date') }}</th>
                                    <th>{{ trans('admin::dashboard.table.latest_orders.total') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($latestOrders as $order)
                                    <tr data-href="{{ route('admin.orders.show', $order) }}">
                                        <td><a href="{{ route('admin.orders.show', $order) }}">{{ $order->id }}</a></td>
                                        <td>{{ $order->customer_full_name }}</td>
                                        <td><span class="stats-badge stats-badge--{{ $order->status }}">{{ $order->status() }}</span></td>
                                        <td class="text-muted">{{ $order->created_at->translatedFormat('j M Y') }}</td>
                                        <td><strong>{{ $order->total->format() }}</strong></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="stats-empty">{{ trans('admin::dashboard.no_data') }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                <section class="stats-card">
                    <header class="stats-card__head">
                        <h3><i class="fa fa-trophy"></i> {{ trans('dashboard.top_products') }}</h3>
                        @hasAccess('admin.reports.index')
                            <a href="{{ route('admin.reports.index', ['type' => 'products_purchase_report']) }}" class="stats-link">{{ trans('dashboard.view_reports') }}</a>
                        @endHasAccess
                    </header>

                    @forelse ($topProducts as $row)
                        <a class="stats-product" href="{{ route('admin.products.edit', $row->product_id) }}">
                            <span class="stats-product__rank">{{ $loop->iteration }}</span>
                            <span class="stats-product__name">{{ $row->product->name }}</span>
                            <span class="stats-product__meta">
                                <strong>{{ $row->total->format() }}</strong>
                                <small>{{ $row->qty }} {{ trans('dashboard.sold') }}</small>
                            </span>
                        </a>
                    @empty
                        <p class="stats-empty">{{ trans('admin::dashboard.no_data') }}</p>
                    @endforelse
                </section>
            </div>
        @endif

        <div class="stats-grid stats-grid--half">
            <section class="stats-card">
                <header class="stats-card__head">
                    <h3><i class="fa fa-search"></i> {{ trans('admin::dashboard.latest_search_terms') }}</h3>
                </header>

                <div class="table-responsive">
                    <table class="table stats-table">
                        <thead>
                            <tr>
                                <th>{{ trans('admin::dashboard.table.latest_search_terms.keyword') }}</th>
                                <th>{{ trans('admin::dashboard.table.latest_search_terms.results') }}</th>
                                <th>{{ trans('admin::dashboard.table.latest_search_terms.hits') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($latestSearchTerms as $term)
                                <tr>
                                    <td class="stats-table__clip">{{ $term->term }}</td>
                                    <td>{{ $term->results }}</td>
                                    <td>{{ $term->hits }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="stats-empty">{{ trans('admin::dashboard.no_data') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            @hasAccess('admin.reviews.index')
                <section class="stats-card">
                    <header class="stats-card__head">
                        <h3><i class="fa fa-star"></i> {{ trans('admin::dashboard.latest_reviews') }}</h3>
                        <a href="{{ route('admin.reviews.index') }}" class="stats-link">{{ trans('dashboard.view_all') }}</a>
                    </header>

                    <div class="table-responsive">
                        <table class="table stats-table">
                            <thead>
                                <tr>
                                    <th>{{ trans('admin::dashboard.table.latest_reviews.product') }}</th>
                                    <th>{{ trans('admin::dashboard.table.customer') }}</th>
                                    <th>{{ trans('admin::dashboard.table.latest_reviews.rating') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($latestReviews as $review)
                                    <tr>
                                        <td class="stats-table__clip"><a href="{{ route('admin.reviews.edit', $review) }}">{{ $review->product->name }}</a></td>
                                        <td>{{ $review->reviewer_name }}</td>
                                        <td class="stats-stars">
                                            @for ($i = 1; $i <= 5; $i++)<i class="fa fa-star{{ $i <= $review->rating ? '' : '-o' }}"></i>@endfor
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="stats-empty">{{ trans('admin::dashboard.no_data') }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            @endHasAccess
        </div>
    </div>
@endsection

@if ($canOrders)
    @push('scripts')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
        <script>
            (function ($) {
                var data = {!! json_encode($salesChart, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!};
                var labels = { sales: @json(trans('dashboard.sales')), orders: @json(trans('dashboard.orders')) };
                var money = new Intl.NumberFormat(document.documentElement.lang || 'ar', { maximumFractionDigits: 2 });
                var currency = @json($currencySymbol);
                var canvas = document.getElementById('stats-sales-chart');

                if (!canvas || typeof Chart === 'undefined') {
                    return;
                }

                Chart.defaults.font.family = getComputedStyle(document.body).fontFamily;
                Chart.defaults.color = '#7a7a7a';

                var chart = new Chart(canvas, {
                    data: { labels: [], datasets: [
                        { type: 'bar', label: labels.sales, data: [], yAxisID: 'y', backgroundColor: '#ffdd04', borderRadius: 6, maxBarThickness: 28, order: 2 },
                        { type: 'line', label: labels.orders, data: [], yAxisID: 'y1', borderColor: '#141414', backgroundColor: '#141414', cubicInterpolationMode: 'monotone', pointRadius: 3, borderWidth: 2, order: 1 }
                    ] },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        plugins: {
                            legend: { position: 'bottom', rtl: true, labels: { usePointStyle: true, boxWidth: 8 } },
                            tooltip: { rtl: true, callbacks: { label: function (ctx) {
                                return ctx.dataset.label + ': ' + (ctx.dataset.yAxisID === 'y' ? money.format(ctx.parsed.y) + ' ' + currency : ctx.parsed.y);
                            } } }
                        },
                        scales: {
                            x: { reverse: true, grid: { display: false }, ticks: { maxRotation: 0, autoSkipPadding: 12 } },
                            y: { position: 'right', beginAtZero: true, grid: { color: '#f0f0f0' }, ticks: { callback: function (v) { return money.format(v); } } },
                            y1: { position: 'left', beginAtZero: true, grid: { display: false }, ticks: { precision: 0 } }
                        }
                    }
                });

                function show(period) {
                    var series = data[period];
                    var sum = function (list) { return list.reduce(function (a, b) { return a + Number(b); }, 0); };

                    chart.data.labels = series.labels;
                    chart.data.datasets[0].data = series.sales;
                    chart.data.datasets[1].data = series.orders;
                    chart.update();

                    $('[data-total="sales"]').text(money.format(sum(series.sales)) + ' ' + currency);
                    $('[data-total="orders"]').text(sum(series.orders));
                    $('.stats-tab').removeClass('is-active').filter('[data-period="' + period + '"]').addClass('is-active');
                }

                $('.stats-tab').on('click', function () { show($(this).data('period')); });
                $('.stats-table tr[data-href]').on('click', function (e) {
                    if (!$(e.target).closest('a').length) {
                        window.location = $(this).data('href');
                    }
                });
                show(data.month.orders.some(Number) || !data.year.orders.some(Number) ? 'month' : 'year');
            })(jQuery);
        </script>
    @endpush
@endif
