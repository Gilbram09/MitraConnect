<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageView;
use App\Models\PartnerRegistration;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    /**
     * Display the analytics dashboard.
     */
    public function index(): View
    {
        $landingViews = PageView::where('path', '/')->count();
        $uniqueVisitors = PageView::where('path', '/')->distinct('session_id')->count('session_id');
        $formViews = PageView::where('path', '/daftar')->count();
        $submissions = PartnerRegistration::count();
        $approved = PartnerRegistration::where('status', 'approved')->count();

        $funnel = [
            ['label' => 'Kunjungan Landing Page', 'value' => $landingViews],
            ['label' => 'Pengunjung Unik', 'value' => $uniqueVisitors],
            ['label' => 'Buka Form Pendaftaran', 'value' => $formViews],
            ['label' => 'Kirim Pendaftaran', 'value' => $submissions],
            ['label' => 'Disetujui', 'value' => $approved],
        ];

        $topReferrers = PageView::whereNotNull('referrer')
            ->where('path', '/')
            ->selectRaw('referrer, count(*) as total')
            ->groupBy('referrer')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        $days = collect(range(13, 0))->map(fn ($daysAgo) => Carbon::today()->subDays($daysAgo));

        $dailyViews = PageView::where('path', '/')
            ->where('created_at', '>=', Carbon::today()->subDays(13))
            ->selectRaw('DATE(created_at) as date, count(*) as total')
            ->groupBy('date')
            ->pluck('total', 'date');

        $trend = $days->map(fn (Carbon $day) => [
            'label' => $day->translatedFormat('d M'),
            'value' => (int) ($dailyViews[$day->toDateString()] ?? 0),
        ]);

        return view('admin.analytics.index', [
            'funnel' => $funnel,
            'uniqueVisitors' => $uniqueVisitors,
            'landingViews' => $landingViews,
            'submissions' => $submissions,
            'conversionRate' => $uniqueVisitors > 0 ? round($submissions / $uniqueVisitors * 100, 1) : 0,
            'topReferrers' => $topReferrers,
            'trend' => $trend,
        ]);
    }
}
