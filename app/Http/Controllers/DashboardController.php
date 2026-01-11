<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistics
        $totalAttendance = Attendance::count();
        $todayAttendance = Attendance::whereDate('clock_time', today())->count();
        $thisWeekAttendance = Attendance::whereBetween('clock_time', [
            Carbon::now()->startOfWeek(),
            Carbon::now()->endOfWeek()
        ])->count();
        $thisMonthAttendance = Attendance::whereMonth('clock_time', Carbon::now()->month)
                                       ->whereYear('clock_time', Carbon::now()->year)
                                       ->count();

        // Recent attendances
        $recentAttendances = Attendance::orderBy('clock_time', 'desc')->limit(10)->get();

        // Daily attendance chart data (last 7 days)
        $dailyData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $count = Attendance::whereDate('clock_time', $date)->count();
            $dailyData[] = [
                'date' => $date->format('d/m'),
                'count' => $count
            ];
        }

        // Attendance by type
        $masukCount = Attendance::where('type', 'masuk')->count();
        $keluarCount = Attendance::where('type', 'keluar')->count();

        return view('dashboard.index', compact(
            'totalAttendance',
            'todayAttendance', 
            'thisWeekAttendance',
            'thisMonthAttendance',
            'recentAttendances',
            'dailyData',
            'masukCount',
            'keluarCount'
        ));
    }
}