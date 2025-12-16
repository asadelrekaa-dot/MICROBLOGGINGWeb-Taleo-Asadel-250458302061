<?php

namespace App\Livewire\Pages\Admin;

use App\Models\PostReport;
use Livewire\Component;
use Carbon\Carbon;

class Dashboard extends Component
{
    public $chartData = [];
    public $labels = [];
    
    public function mount()
    {
        $this->dailyPostReportedData();
    }

    public function dailyPostReportedData()
    {
        // Get data untuk 7 hari terakhir
        $data = PostReport::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        // Format data untuk Chart.js
        $this->labels = $data->pluck('date')->map(function($date) {
            return Carbon::parse($date)->format('d M');
        })->toArray();

        $this->chartData = $data->pluck('count')->toArray();
    }

    public function render()
    {
        $totalReports = PostReport::count();
        $todayReports = PostReport::whereDate('created_at', today())->count();
        $weekReports = PostReport::where('created_at', '>=', Carbon::now()->subDays(7))->count();

        return view('livewire.pages.admin.dashboard', [
            'totalReports' => $totalReports,
            'todayReports' => $todayReports,
            'weekReports' => $weekReports,
        ]);
    }
}