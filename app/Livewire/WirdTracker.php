<?php

namespace App\Livewire;

use App\Models\Wird;
use App\Models\WirdLog;
use App\Models\DayLog;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;


class WirdTracker extends Component
{
    public $newWirdTitle = '';
    public $newWirdPeriod = 'fajr';
    public $viewMode = 'day'; // 'day', 'week', or 'reports'

    public function setView($mode)
    {
        $this->viewMode = $mode;
    }

    public function toggleWird($wirdId, $date = null)
    {
        $user = Auth::user();
        $date = $date ?? now()->format('Y-m-d');

        // Prevent editing finished days
        $isFinished = DayLog::where('user_id', $user->id)
            ->where('date', $date)
            ->where('is_finished', true)
            ->exists();

        if ($isFinished) {
            session()->flash('error', 'هذا اليوم منتهي، لا يمكن التعديل عليه.');
            return;
        }

        // Use updateOrCreate with is_completed toggle logic
        $log = WirdLog::where('user_id', $user->id)
            ->where('wird_id', $wirdId)
            ->whereDate('completed_date', $date)
            ->first();

        if ($log) {
            $log->update(['is_completed' => !$log->is_completed]);
        } else {
            WirdLog::create([
                'user_id' => $user->id,
                'wird_id' => $wirdId,
                'completed_date' => $date,
                'is_completed' => true,
            ]);
        }
    }


    public function addCustomWird()
    {
        $this->validate([
            'newWirdTitle' => 'required|string|max:255',
            'newWirdPeriod' => 'required|in:fajr,dhuhr,asr,maghrib,isha,iman',
        ]);

        Wird::create([
            'user_id' => Auth::id(),
            'title' => $this->newWirdTitle,
            'period' => $this->newWirdPeriod,
        ]);

        $this->reset(['newWirdTitle', 'newWirdPeriod']);
        session()->flash('message', 'تم إضافة الورد بنجاح');
    }

    public function finishDay()
    {
        $userId = Auth::id();
        $today = now()->format('Y-m-d');

        DayLog::updateOrCreate(
            ['user_id' => $userId, 'date' => $today],
            ['is_finished' => true]
        );

        session()->flash('message', 'تم إنهاء اليوم بنجاح، جزاكم الله خيراً.');
    }

    public function render()
    {
        $userId = Auth::id();
        $today = now()->format('Y-m-d');

        // Setup week dates (Saturday to Friday)
        $weekStart = now()->startOfWeek(\Illuminate\Support\Carbon::SATURDAY);
        $weekDates = [];
        $arabicDays = ['السبت', 'الأحد', 'الاثنين', 'الثلاثاء', 'الأربعاء', 'الخميس', 'الجمعة'];
        
        for ($i = 0; $i < 7; $i++) {
            $date = $weekStart->copy()->addDays($i);
            $weekDates[$date->format('Y-m-d')] = [
                'day' => $arabicDays[$i],
                'short' => $arabicDays[$i],
                'date' => $date->format('Y-m-d'),
            ];
        }

        // Get wordt
        $wirds = Wird::where(function($query) use ($userId) {
            $query->whereNull('user_id')->orWhere('user_id', $userId);
        })->get();

        // Get logs
        $logsQuery = WirdLog::where('user_id', $userId)
            ->where('is_completed', true);

        if ($this->viewMode === 'day') {
            $logsQuery->where('completed_date', $today);
        } else {
            $logsQuery->whereBetween('completed_date', [array_key_first($weekDates), array_key_last($weekDates)]);
        }

        $allLogs = $logsQuery->get();
        $logsGroupedByDate = $allLogs->groupBy('completed_date');

        // Get DayLogs
        $dayLogs = DayLog::where('user_id', $userId)
            ->whereBetween('date', [array_key_first($weekDates), array_key_last($weekDates)])
            ->get()
            ->keyBy('date');

        $isTodayFinished = isset($dayLogs[$today]) && $dayLogs[$today]->is_finished;

        // Grouping for display
        $groupedWirds = $wirds->groupBy('period');
        
        $periods = [
            'fajr' => 'الفجر',
            'dhuhr' => 'الظهر',
            'asr' => 'العصر',
            'maghrib' => 'المغرب',
            'isha' => 'العشاء',
            'iman' => 'الإيمان',
        ];

        // Calculate stats for today
        $stats = [];
        foreach ($periods as $key => $label) {
            $totalInPeriod = $groupedWirds->get($key)?->count() ?: 0;
            $completedInPeriod = $logsGroupedByDate->get($today)?->whereIn('wird_id', $groupedWirds->get($key)?->pluck('id') ?: [])->count() ?: 0;
            $stats[$key] = $totalInPeriod > 0 ? round(($completedInPeriod / $totalInPeriod) * 100) : 0;
        }

        // Reports Data
        $reports = [];
        if ($this->viewMode === 'reports') {
            foreach ($weekDates as $dateString => $dateInfo) {
                $totalPossible = $wirds->count();
                $completedOnDate = $logsGroupedByDate->get($dateString)?->count() ?: 0;
                $reports['weekly_daily'][$dateInfo['day']] = [
                    'percentage' => $totalPossible > 0 ? round(($completedOnDate / $totalPossible) * 100) : 0,
                    'is_finished' => isset($dayLogs[$dateString]) && $dayLogs[$dateString]->is_finished,
                ];
            }
            $reports['total_avg'] = count($reports['weekly_daily']) > 0 ? round(array_sum(array_column($reports['weekly_daily'], 'percentage')) / count($reports['weekly_daily'])) : 0;
            $reports['finished_days_count'] = $dayLogs->where('is_finished', true)->count();
        }

        return view('livewire.wird-tracker', [
            'groupedWirds' => $groupedWirds,
            'logs' => $logsGroupedByDate,
            'periods' => $periods,
            'weekDates' => $weekDates,
            'stats' => $stats,
            'today' => $today,
            'reports' => $reports,
            'isTodayFinished' => $isTodayFinished,
        ]);
    }
}



