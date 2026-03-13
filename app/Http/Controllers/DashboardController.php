<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = auth()->user();
        $now = Carbon::now();
        $today = $now->copy()->startOfDay();
        $weekStart = $now->copy()->startOfWeek();
        $monthStart = $now->copy()->startOfMonth();

        // Summary stats (minutes)
        $todayMinutes = (int) $user->studySessions()
            ->whereNotNull('ended_at')
            ->whereDate('started_at', $today)
            ->sum('duration_minutes');

        $weekMinutes = (int) $user->studySessions()
            ->whereNotNull('ended_at')
            ->where('started_at', '>=', $weekStart)
            ->sum('duration_minutes');

        $monthMinutes = (int) $user->studySessions()
            ->whereNotNull('ended_at')
            ->where('started_at', '>=', $monthStart)
            ->sum('duration_minutes');

        // Per-subject breakdown (this week)
        $subjectStats = $user->studySessions()
            ->whereNotNull('ended_at')
            ->where('started_at', '>=', $weekStart)
            ->select('subject_id', DB::raw('SUM(duration_minutes) as total_minutes'))
            ->groupBy('subject_id')
            ->with('subject:id,name,color')
            ->get()
            ->map(fn ($row) => [
                'name' => $row->subject->name,
                'color' => $row->subject->color,
                'minutes' => (int) $row->total_minutes,
            ]);

        // Daily breakdown (last 7 days)
        $days = collect(CarbonPeriod::create($now->copy()->subDays(6)->startOfDay(), $now))
            ->map(fn (Carbon $d) => $d->format('Y-m-d'));

        $dailyRaw = $user->studySessions()
            ->whereNotNull('ended_at')
            ->where('started_at', '>=', $now->copy()->subDays(6)->startOfDay())
            ->select(DB::raw("DATE(started_at) as date"), DB::raw('SUM(duration_minutes) as total_minutes'))
            ->groupBy('date')
            ->pluck('total_minutes', 'date');

        $dailyStats = $days->map(fn ($date) => [
            'date' => $date,
            'label' => Carbon::parse($date)->format('m/d'),
            'day' => Carbon::parse($date)->locale('ko')->isoFormat('ddd'),
            'minutes' => (int) ($dailyRaw[$date] ?? 0),
        ]);

        return view('dashboard', compact(
            'todayMinutes',
            'weekMinutes',
            'monthMinutes',
            'subjectStats',
            'dailyStats',
        ));
    }
}
