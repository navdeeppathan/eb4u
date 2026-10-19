<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AnalyticsVisitor;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminAnalyticsController extends Controller
{
    /**
     * Display the main Analytics & Visitors dashboard
     */
    public function index(Request $request)
    {
        $today = now()->toDateString();

        // 1. Metric Cards
        $todayUnique = AnalyticsVisitor::where('visit_date', $today)->where('is_unique_for_day', true)->count();
        $allTimeUnique = AnalyticsVisitor::where('is_unique_for_day', true)->count();
        $todayPageViews = AnalyticsVisitor::where('visit_date', $today)->count();
        $totalPageViews = AnalyticsVisitor::count();

        // 2. Breakdown stats
        // Top 10 Pages
        $topPages = AnalyticsVisitor::select('page_url', DB::raw('count(*) as total'))
            ->groupBy('page_url')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        // Top Browsers
        $topBrowsers = AnalyticsVisitor::select('browser', DB::raw('count(*) as total'))
            ->groupBy('browser')
            ->orderByDesc('total')
            ->limit(6)
            ->get();

        // Device Split (Desktop, Mobile, Tablet)
        $deviceSplit = AnalyticsVisitor::select('device_type', DB::raw('count(*) as total'))
            ->groupBy('device_type')
            ->orderByDesc('total')
            ->get();

        // Top Referrers
        $topReferrers = AnalyticsVisitor::select('referrer_url', DB::raw('count(*) as total'))
            ->groupBy('referrer_url')
            ->orderByDesc('total')
            ->limit(8)
            ->get();

        // 3. Visitor Logs with Filters & Pagination
        $query = AnalyticsVisitor::query()->latest();

        if ($request->filled('date_from')) {
            $query->where('visit_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('visit_date', '<=', $request->date_to);
        }
        if ($request->filled('ip_filter')) {
            $query->where('ip_address', 'like', '%' . trim($request->ip_filter) . '%');
        }
        if ($request->filled('device_filter')) {
            $query->where('device_type', $request->device_filter);
        }

        $visitorLogs = $query->paginate(25)->withQueryString();

        // 4. Initial Chart Data (Default 7 Days)
        $chartData7d = $this->generateTrendData(7);
        $chartData30d = $this->generateTrendData(30);

        return view('admin.analytics.index', compact(
            'todayUnique',
            'allTimeUnique',
            'todayPageViews',
            'totalPageViews',
            'topPages',
            'topBrowsers',
            'deviceSplit',
            'topReferrers',
            'visitorLogs',
            'chartData7d',
            'chartData30d'
        ));
    }

    /**
     * AJAX endpoint to fetch 7-day or 30-day chart trend
     */
    public function chartData(Request $request)
    {
        $days = (int) $request->input('days', 7);
        if (!in_array($days, [7, 30, 90])) {
            $days = 7;
        }

        $data = $this->generateTrendData($days);
        return response()->json($data);
    }

    /**
     * Generate trend dataset for unique visitors vs page views
     */
    protected function generateTrendData(int $days): array
    {
        $startDate = now()->subDays($days - 1)->startOfDay();
        $endDate = now()->endOfDay();

        // Group by visit_date
        $stats = AnalyticsVisitor::select(
            'visit_date',
            DB::raw('count(*) as total_views'),
            DB::raw('sum(case when is_unique_for_day = 1 then 1 else 0 end) as unique_visitors')
        )
        ->whereBetween('visit_date', [$startDate->toDateString(), $endDate->toDateString()])
        ->groupBy('visit_date')
        ->orderBy('visit_date', 'asc')
        ->get()
        ->keyBy(function($item) {
            return is_string($item->visit_date) ? $item->visit_date : Carbon::parse($item->visit_date)->toDateString();
        });

        $labels = [];
        $uniqueVisitors = [];
        $pageViews = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $label = now()->subDays($i)->format('d M');

            $labels[] = $label;
            if (isset($stats[$date])) {
                $uniqueVisitors[] = (int) $stats[$date]->unique_visitors;
                $pageViews[] = (int) $stats[$date]->total_views;
            } else {
                $uniqueVisitors[] = 0;
                $pageViews[] = 0;
            }
        }

        return [
            'labels' => $labels,
            'unique_visitors' => $uniqueVisitors,
            'page_views' => $pageViews,
        ];
    }
}
