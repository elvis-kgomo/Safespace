<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Report;
use App\Notifications\CaseStatusChanged;

class AdminReports extends Component
{
    public $reports;

    public function mount()
    {
        $this->reports = Report::with(['abuseType', 'subtype', 'user'])->get();
    }

    public function updateStatus($reportId, $newStatus)
    {
        $report = Report::find($reportId);
        if ($report) {
            $report->status = $newStatus;
            $report->save();
            // Notify the user if available
            if ($report->user) {
                $report->user->notify(new \App\Notifications\CaseStatusChanged($report));
            }
            // Refresh reports
            $this->reports = Report::with(['abuseType', 'subtype', 'user'])->get();
        }
    }

    public function render()
    {
        return view('livewire.admin-reports', [
            'reports' => $this->reports,
        ]);
    }
}
