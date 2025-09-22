<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Report;

class CheckStatus extends Component
{
    public $caseNumber;
    public $report = null;
    public $message = '';

    protected $rules = [
        'caseNumber' => 'required|string|min:8|max:20',
    ];

    public function checkStatus()
    {
        $this->validate();

        $this->report = Report::where('case_number', $this->caseNumber)->first();

        if ($this->report) {
            $this->message = '';
        } else {
            $this->message = 'No report found with that case number. Please check the code and try again.';
        }
    }

    public function render()
    {
        return view('livewire.check-status');
    }
}
