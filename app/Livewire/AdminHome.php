<?php

namespace App\Livewire;

use Livewire\Component; // This line is crucial
use App\Models\Report;
use App\Models\AbuseType;
use App\Models\Subtype;

class AdminHome extends Component
{
    public $reports;
    public $months;
    public $monthlyCounts;

    public function mount()
    {
        $this->reports = Report::with(['abuseType', 'subtype'])->get();
        // Dynamic monthly analytics
        $this->months = [];
        $this->monthlyCounts = [];
        $monthly = Report::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();
        $monthNames = [1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'May',6=>'Jun',7=>'Jul',8=>'Aug',9=>'Sep',10=>'Oct',11=>'Nov',12=>'Dec'];
        for ($i=1; $i<=12; $i++) {
            $this->months[] = $monthNames[$i];
            $found = $monthly->firstWhere('month', $i);
            $this->monthlyCounts[] = $found ? $found->count : 0;
        }
    }

    public function updateStatus($reportId, $newStatus)
    {
        $report = Report::find($reportId);
        if ($report) {
            $report->status = $newStatus;
            $report->save();

            // Re-fetch reports to update the view
            $this->reports = Report::with(['abuseType', 'subtype'])->get();
        }
    }

    public function render()
    {
       return view('livewire.admin-home', [
           'months' => $this->months,
           'monthlyCounts' => $this->monthlyCounts,
           'reports' => $this->reports,
       ]);
    }
}