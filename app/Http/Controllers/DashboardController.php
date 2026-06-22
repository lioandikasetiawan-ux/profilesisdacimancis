<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\File;
use App\Models\News;
use App\Models\Video;
use App\Models\Gallery;
use App\Models\User;
use App\Models\Visitor;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function dashboardindex(Request $request) {
            $count = [
                'news'     => News::count(),
                'download' => File::count(),
                'gallery'  => Gallery::count(),
                'user'     => User::count(),
                'video'    => Video::count(),
            ];

            $filter = $request->get('filter', 'day');
            $labels = [];
            $counts = [];

            if ($filter == 'year') {
                // Statistik 5 Tahun Terakhir
                for ($i = 4; $i >= 0; $i--) {
                    $year = Carbon::now()->subYears($i);
                    $labels[] = $year->format('Y');
                    $counts[] = Visitor::whereYear('created_at', $year->year)->count();
                }
            } elseif ($filter == 'month') {
                // Statistik 12 Bulan Terakhir
                for ($i = 11; $i >= 0; $i--) {
                    $month = Carbon::now()->subMonths($i);
                    $labels[] = $month->format('M Y');
                    $counts[] = Visitor::whereMonth('created_at', $month->month)
                                    ->whereYear('created_at', $month->year)
                                    ->count();
                }
            } else {
                for ($i = 6; $i >= 0; $i--) {
                    $date = Carbon::now()->subDays($i);
                    $labels[] = $date->format('d M');
                    $counts[] = Visitor::whereDate('created_at', $date)->count();
                }
            }

            $totalWeekly = array_sum($counts);
            $currentFilter = $filter;

            return view('admin.dashboard.content', compact('count', 'labels', 'counts', 'totalWeekly', 'currentFilter'));
        }

}
