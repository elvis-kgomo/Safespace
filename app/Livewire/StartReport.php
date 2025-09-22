<?php

namespace App\Livewire;

use Livewire\Component;

class StartReport extends Component
{
    public function setAnonymous()
    {
        return redirect()->route('report.type', ['isAnonymous' => true]);
    }

    public function setNonAnonymous()
    {
        return redirect()->route('report.type', ['isAnonymous' => false]);
    }

    public function render()
    {
        return view('livewire.start-report');
    }
}
