<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Listwork;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProjects = Listwork::count();
        $totalEvents = Event::count();
        $eventCount = Event::where('type', 'event')->count();
        $newsCount = Event::where('type', 'news')->count();
        $totalUsers = User::count();
        $recentProjects = Listwork::latest()->take(6)->get();

        $yearlyStats = Listwork::whereNotNull('tahun_rilis')
            ->get()
            ->groupBy(fn ($item) => $item->tahun_rilis->format('Y'))
            ->sortKeys()
            ->map(fn ($items, $year) => (object) [
                'release_year' => (string) $year,
                'total' => $items->count(),
            ])
            ->values();

        $chartYears = $yearlyStats->pluck('release_year')->values();
        $chartTotals = $yearlyStats->pluck('total')->values();
        $peakStat = $yearlyStats->sortByDesc('total')->first();

        return view('admin.page.dashboard', compact(
            'totalProjects',
            'totalEvents',
            'eventCount',
            'newsCount',
            'totalUsers',
            'recentProjects',
            'chartYears',
            'chartTotals',
            'peakStat'
        ));
    }
}