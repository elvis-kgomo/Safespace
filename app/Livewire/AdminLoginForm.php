<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class AdminLoginForm extends Component
{
    public $username = '';
    public $password = '';
    public $showOtpForm = false; // Add this line

    protected $rules = [
        'username' => 'required',
        'password' => 'required',
    ];

    public function login()
    {
        $this->validate();

        if (Auth::attempt(['username' => $this->username, 'password' => $this->password])) {
            // Success: Redirect to the email verification component
            return redirect()->route('email.verification'); // Corrected route name
        }

        $this->addError('login', 'The provided credentials do not match our records.');
    }

    public function render()
    {
        return view('livewire.admin-login-form');
    }
}
