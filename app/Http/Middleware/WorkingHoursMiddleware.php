<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Carbon\Carbon;

class WorkingHoursMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $now = Carbon::now();
        $workStart = Carbon::today()->setTime(7, 0); // 07:00
        $workEnd = Carbon::today()->setTime(18, 0);   // 18:00
        
        // Skip validation for API requests or if it's weekend
        if ($request->is('api/*') || $now->isWeekend()) {
            return $next($request);
        }
        
        // Allow attendance outside working hours but show warning
        if ($now->lt($workStart) || $now->gt($workEnd)) {
            session()->flash('warning', 'Absensi dilakukan di luar jam kerja normal (07:00 - 18:00)');
        }
        
        return $next($request);
    }
}