@extends('layouts.admin')

@section('title', 'Analytics & Visitor Traffic')

@section('content')
<div class="space-y-8" x-data="analyticsApp()">

    <!-- Header & Quick Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2">
        <div>
            <h1 class="text-xl font-black text-slate-900 flex items-center">
                <i class="fa-solid fa-chart-pie text-brandOrange-500 mr-2.5"></i> Website Analytics & Visitors
            </h1>
            <p class="text-xs text-slate-500 mt-1">Real-time privacy-compliant visitor telemetry, page impressions, and traffic diagnostics.</p>
        </div>
        <div class="flex items-center space-x-2">
            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse mr-2"></span> Live Telemetry Active
            </span>
        </div>
    </div>

    <!-- 4 Top KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Today's Unique Visitors -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs hover:border-brandOrange-300 transition-all">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[10px] font-black uppercase tracking-wider text-slate-400">Today's Unique Visitors</span>
                <div class="w-8 h-8 rounded-xl bg-brandOrange-50 text-brandOrange-500 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-user-check"></i>
                </div>
            </div>
            <div class="text-3xl font-black text-slate-900">{{ number_format($todayUnique) }}</div>
            <div class="text-[11px] text-brandOrange-600 font-bold mt-2 flex items-center">
                <i class="fa-solid fa-fingerprint mr-1"></i> Unique IPs today
            </div>
        </div>

        <!-- All-Time Unique Visitors -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs hover:border-brandOrange-300 transition-all">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[10px] font-black uppercase tracking-wider text-slate-400">All-Time Unique Visitors</span>
                <div class="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>
            <div class="text-3xl font-black text-slate-900">{{ number_format($allTimeUnique) }}</div>
            <div class="text-[11px] text-purple-600 font-bold mt-2 flex items-center">
                <i class="fa-solid fa-earth-americas mr-1"></i> Distinct daily visitor records
            </div>
        </div>

        <!-- Today's Page Views -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs hover:border-brandOrange-300 transition-all">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[10px] font-black uppercase tracking-wider text-slate-400">Today's Page Views</span>
                <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-eye"></i>
                </div>
            </div>
            <div class="text-3xl font-black text-slate-900">{{ number_format($todayPageViews) }}</div>
            <div class="text-[11px] text-blue-600 font-bold mt-2 flex items-center">
                <i class="fa-solid fa-arrow-trend-up mr-1"></i> Impressions logged today
            </div>
        </div>

        <!-- Total Page Views -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs hover:border-brandOrange-300 transition-all">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[10px] font-black uppercase tracking-wider text-slate-400">Total Page Views (All Time)</span>
                <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-chart-line"></i>
                </div>
            </div>
            <div class="text-3xl font-black text-slate-900">{{ number_format($totalPageViews) }}</div>
            <div class="text-[11px] text-emerald-600 font-bold mt-2 flex items-center">
                <i class="fa-solid fa-globe mr-1"></i> Cumulative traffic impressions
            </div>
        </div>
    </div>

    <!-- Chart Section: Line & Bar Graph with 7d / 30d Toggle -->
    <div class="bg-white p-6 md:p-8 rounded-3xl border border-slate-200 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h3 class="text-sm font-black uppercase tracking-wider text-slate-900">Traffic Trend: Unique Visitors vs. Total Page Views</h3>
                <p class="text-xs text-slate-400 mt-0.5">Dual-axis telemetry tracking genuine user footprint and engagement frequency.</p>
            </div>
            <div class="inline-flex p-1 bg-slate-100 rounded-2xl border border-slate-200 self-start sm:self-auto">
                <button type="button" @click="setTimeframe(7)" 
                        :class="activeDays === 7 ? 'bg-white shadow-xs text-brandOrange-500 font-black' : 'text-slate-600 font-semibold hover:text-slate-900'"
                        class="px-4 py-1.5 rounded-xl text-xs transition-all">
                    Last 7 Days
                </button>
                <button type="button" @click="setTimeframe(30)" 
                        :class="activeDays === 30 ? 'bg-white shadow-xs text-brandOrange-500 font-black' : 'text-slate-600 font-semibold hover:text-slate-900'"
                        class="px-4 py-1.5 rounded-xl text-xs transition-all">
                    Last 30 Days
                </button>
            </div>
        </div>

        <div class="h-80 relative">
            <canvas id="trafficTrendChart"></canvas>
        </div>
    </div>

    <!-- Breakdowns Grid: Top Pages, Devices Doughnut, Browsers, Referrers -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Column 1: Top Visited Pages (spans 2 on lg) -->
        <div class="lg:col-span-2 bg-white p-6 rounded-3xl border border-slate-200 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4 pb-2 border-b border-slate-100">
                    <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 flex items-center">
                        <i class="fa-solid fa-fire-flame-curved text-brandOrange-500 mr-2"></i> Top Visited Pages
                    </h3>
                    <span class="text-[10px] text-slate-400 uppercase font-bold">Impressions</span>
                </div>

                @if($topPages->isEmpty())
                    <div class="p-8 text-center text-xs text-slate-400">
                        <i class="fa-solid fa-chart-simple text-3xl text-slate-300 mb-2 block"></i>
                        No page views recorded yet. Public visits will populate here automatically.
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach($topPages as $page)
                            @php
                                $percent = $totalPageViews > 0 ? round(($page->total / $totalPageViews) * 100, 1) : 0;
                            @endphp
                            <div class="group">
                                <div class="flex justify-between items-center text-xs mb-1">
                                    <a href="{{ $page->page_url }}" target="_blank" class="font-semibold text-slate-700 hover:text-brandOrange-500 truncate max-w-[70%] transition-colors flex items-center" title="{{ $page->page_url }}">
                                        <i class="fa-solid fa-link text-[10px] text-slate-400 mr-1.5 group-hover:text-brandOrange-500"></i>
                                        {{ Str::limit($page->page_url, 65) }}
                                    </a>
                                    <div class="flex items-center space-x-2">
                                        <span class="font-black text-slate-900">{{ number_format($page->total) }}</span>
                                        <span class="text-[10px] text-slate-400 w-12 text-right">({{ $percent }}%)</span>
                                    </div>
                                </div>
                                <div class="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden">
                                    <div class="bg-brandOrange-500 h-full rounded-full transition-all duration-500" style="width: {{ $percent }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Column 2: Device Split Doughnut -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4 pb-2 border-b border-slate-100">
                    <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 flex items-center">
                        <i class="fa-solid fa-mobile-screen-button text-purple-600 mr-2"></i> Device Split
                    </h3>
                </div>

                <div class="h-52 relative flex items-center justify-center my-2">
                    <canvas id="deviceChart"></canvas>
                </div>

                <div class="mt-4 pt-4 border-t border-slate-100 space-y-2 text-xs">
                    @foreach($deviceSplit as $dev)
                        @php
                            $devPercent = $totalPageViews > 0 ? round(($dev->total / $totalPageViews) * 100, 1) : 0;
                            $icon = match(strtolower($dev->device_type)) {
                                'mobile' => 'fa-mobile-screen',
                                'tablet' => 'fa-tablet-screen-button',
                                default => 'fa-laptop'
                            };
                        @endphp
                        <div class="flex items-center justify-between font-medium text-slate-700">
                            <span class="flex items-center capitalize">
                                <i class="fa-solid {{ $icon }} text-slate-400 mr-2 w-4"></i> {{ $dev->device_type }}
                            </span>
                            <span class="font-bold text-slate-900">{{ number_format($dev->total) }} ({{ $devPercent }}%)</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>

    <!-- Secondary Breakdowns: Top Browsers & Top Referrers -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- Top Browsers -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs">
            <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 mb-4 pb-2 border-b border-slate-100 flex items-center">
                <i class="fa-solid fa-compass text-blue-500 mr-2"></i> Top Browsers
            </h3>
            @if($topBrowsers->isEmpty())
                <p class="text-xs text-slate-400 py-4 text-center">No browser data yet.</p>
            @else
                <div class="space-y-3">
                    @foreach($topBrowsers as $b)
                        @php
                            $bPercent = $totalPageViews > 0 ? round(($b->total / $totalPageViews) * 100, 1) : 0;
                        @endphp
                        <div>
                            <div class="flex justify-between items-center text-xs mb-1">
                                <span class="font-semibold text-slate-800">{{ $b->browser ?: 'Unknown' }}</span>
                                <span class="font-black text-slate-900">{{ number_format($b->total) }} <span class="text-slate-400 font-normal">({{ $bPercent }}%)</span></span>
                            </div>
                            <div class="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden">
                                <div class="bg-blue-500 h-full rounded-full" style="width: {{ $bPercent }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Top Referrers -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs">
            <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 mb-4 pb-2 border-b border-slate-100 flex items-center">
                <i class="fa-solid fa-share-nodes text-emerald-600 mr-2"></i> Top Referral Sources
            </h3>
            @if($topReferrers->isEmpty())
                <p class="text-xs text-slate-400 py-4 text-center">No referrer data yet.</p>
            @else
                <div class="space-y-3">
                    @foreach($topReferrers as $r)
                        @php
                            $rPercent = $totalPageViews > 0 ? round(($r->total / $totalPageViews) * 100, 1) : 0;
                        @endphp
                        <div>
                            <div class="flex justify-between items-center text-xs mb-1">
                                <span class="font-semibold text-slate-800 truncate max-w-[70%]" title="{{ $r->referrer_url }}">
                                    {{ $r->referrer_url ?: 'Direct / None' }}
                                </span>
                                <span class="font-black text-slate-900">{{ number_format($r->total) }} <span class="text-slate-400 font-normal">({{ $rPercent }}%)</span></span>
                            </div>
                            <div class="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden">
                                <div class="bg-emerald-600 h-full rounded-full" style="width: {{ $rPercent }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>

    <!-- Detailed Visitor Logs Table (Paginated & Filterable) -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
        
        <!-- Table Header & Filter Bar -->
        <div class="p-6 border-b border-slate-100">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h3 class="text-xs font-black uppercase tracking-wider text-slate-900 flex items-center">
                        <i class="fa-solid fa-list-check text-brandOrange-500 mr-2"></i> Detailed Visitor Telemetry Logs
                    </h3>
                    <p class="text-xs text-slate-400 mt-0.5">Chronological record of incoming public hits with filtering options.</p>
                </div>
            </div>

            <!-- Filter Form -->
            <form action="{{ route('admin.analytics.index') }}" method="GET" class="mt-4 pt-4 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 text-xs">
                <div>
                    <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Date From</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-slate-800 focus:outline-none focus:border-brandOrange-500">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Date To</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-slate-800 focus:outline-none focus:border-brandOrange-500">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">IP Address</label>
                    <input type="text" name="ip_filter" placeholder="e.g. 192.168" value="{{ request('ip_filter') }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-slate-800 focus:outline-none focus:border-brandOrange-500">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Device Type</label>
                    <select name="device_filter" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-slate-800 focus:outline-none focus:border-brandOrange-500">
                        <option value="">All Devices</option>
                        <option value="desktop" {{ request('device_filter') == 'desktop' ? 'selected' : '' }}>Desktop</option>
                        <option value="mobile" {{ request('device_filter') == 'mobile' ? 'selected' : '' }}>Mobile</option>
                        <option value="tablet" {{ request('device_filter') == 'tablet' ? 'selected' : '' }}>Tablet</option>
                    </select>
                </div>
                <div class="flex items-end space-x-2">
                    <button type="submit" class="w-full bg-brandOrange-500 hover:bg-brandOrange-600 text-white font-bold py-2 px-3 rounded-xl transition-colors shadow-xs">
                        <i class="fa-solid fa-filter mr-1"></i> Filter
                    </button>
                    @if(request()->hasAny(['date_from', 'date_to', 'ip_filter', 'device_filter']))
                        <a href="{{ route('admin.analytics.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold py-2 px-3 rounded-xl transition-colors" title="Reset Filters">
                            <i class="fa-solid fa-rotate-left"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Table View -->
        <div class="overflow-x-auto w-full custom-scrollbar">
            <table class="w-full text-left text-xs text-slate-700 min-w-[750px]">
                <thead class="bg-slate-50 text-[10px] uppercase font-bold text-slate-400 border-b border-slate-100">
                    <tr>
                        <th class="py-3.5 px-6">IP Address</th>
                        <th class="py-3.5 px-4">Browser & OS</th>
                        <th class="py-3.5 px-4">Device</th>
                        <th class="py-3.5 px-4">Requested Page URL</th>
                        <th class="py-3.5 px-4">Referrer</th>
                        <th class="py-3.5 px-4">Type</th>
                        <th class="py-3.5 px-6 text-right">Time</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($visitorLogs as $log)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3 px-6 font-mono font-bold text-slate-900 whitespace-nowrap">
                                <span class="bg-slate-100 text-slate-800 px-2 py-0.5 rounded-lg border border-slate-200 text-[11px]">
                                    {{ $log->ip_address }}
                                </span>
                            </td>
                            <td class="py-3 px-4 font-medium text-slate-800 whitespace-nowrap">
                                <i class="fa-brands fa-chrome text-slate-400 mr-1.5"></i> {{ $log->browser ?: 'Other' }}
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                @if($log->device_type === 'mobile')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        <i class="fa-solid fa-mobile-screen mr-1"></i> Mobile
                                    </span>
                                @elseif($log->device_type === 'tablet')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-purple-50 text-purple-700 border border-purple-200">
                                        <i class="fa-solid fa-tablet-screen-button mr-1"></i> Tablet
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                        <i class="fa-solid fa-laptop mr-1"></i> Desktop
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 font-normal max-w-xs truncate" title="{{ $log->page_url }}">
                                <a href="{{ $log->page_url }}" target="_blank" class="text-slate-800 hover:text-brandOrange-500 font-semibold hover:underline">
                                    {{ Str::limit(str_replace(url('/'), '', $log->page_url) ?: '/', 40) }}
                                </a>
                            </td>
                            <td class="py-3 px-4 text-slate-500 max-w-[150px] truncate" title="{{ $log->referrer_url }}">
                                {{ $log->referrer_url ?: 'Direct / None' }}
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                @if($log->is_unique_for_day)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        Unique Day Hit
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-500">
                                        Page View
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-6 text-right whitespace-nowrap text-slate-500 text-[11px]">
                                {{ $log->created_at ? $log->created_at->format('M d, H:i:s') : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                <i class="fa-solid fa-inbox text-3xl mb-2 text-slate-300 block"></i>
                                No visitor records matching your current filter criteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($visitorLogs->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50 flex items-center justify-between">
                {{ $visitorLogs->links() }}
            </div>
        @endif

    </div>

</div>

@push('scripts')
<script>
    function analyticsApp() {
        return {
            activeDays: 7,
            chartInstance: null,
            trendData7d: @json($chartData7d),
            trendData30d: @json($chartData30d),

            init() {
                this.renderTrendChart(this.trendData7d);
                this.renderDeviceChart();
            },

            setTimeframe(days) {
                this.activeDays = days;
                if (days === 7) {
                    this.renderTrendChart(this.trendData7d);
                } else if (days === 30) {
                    this.renderTrendChart(this.trendData30d);
                }
            },

            renderTrendChart(data) {
                const ctx = document.getElementById('trafficTrendChart');
                if (!ctx) return;

                if (this.chartInstance) {
                    this.chartInstance.destroy();
                }

                this.chartInstance = new Chart(ctx.getContext('2d'), {
                    data: {
                        labels: data.labels,
                        datasets: [
                            {
                                type: 'line',
                                label: 'Unique Visitors',
                                data: data.unique_visitors,
                                borderColor: '#f24e00',
                                backgroundColor: 'rgba(242, 78, 0, 0.1)',
                                borderWidth: 3,
                                fill: true,
                                tension: 0.35,
                                pointBackgroundColor: '#f24e00',
                                pointRadius: 4,
                                yAxisID: 'y'
                            },
                            {
                                type: 'bar',
                                label: 'Total Page Views',
                                data: data.page_views,
                                backgroundColor: 'rgba(15, 23, 42, 0.75)',
                                hoverBackgroundColor: '#0f172a',
                                borderRadius: 6,
                                barPercentage: 0.5,
                                yAxisID: 'y'
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: {
                            mode: 'index',
                            intersect: false,
                        },
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    usePointStyle: true,
                                    font: { family: 'Poppins', size: 11, weight: 'bold' }
                                }
                            },
                            tooltip: {
                                padding: 12,
                                cornerRadius: 12,
                                titleFont: { family: 'Poppins', weight: 'bold' },
                                bodyFont: { family: 'Poppins' }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { color: '#f1f5f9' },
                                ticks: {
                                    precision: 0,
                                    font: { family: 'Poppins', size: 10 }
                                }
                            },
                            x: {
                                grid: { display: false },
                                ticks: { font: { family: 'Poppins', size: 10 } }
                            }
                        }
                    }
                });
            },

            renderDeviceChart() {
                const ctx = document.getElementById('deviceChart');
                if (!ctx) return;

                const deviceData = @json($deviceSplit);
                const labels = deviceData.map(d => d.device_type.charAt(0).toUpperCase() + d.device_type.slice(1));
                const counts = deviceData.map(d => d.total);

                new Chart(ctx.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: labels.length ? labels : ['Desktop', 'Mobile', 'Tablet'],
                        datasets: [{
                            data: counts.length ? counts : [0, 0, 0],
                            backgroundColor: ['#0f172a', '#f24e00', '#7c3aed'],
                            borderWidth: 0,
                            hoverOffset: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '70%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    boxWidth: 10,
                                    font: { family: 'Poppins', size: 10, weight: 'bold' }
                                }
                            }
                        }
                    }
                });
            }
        }
    }
</script>
@endpush
@endsection
