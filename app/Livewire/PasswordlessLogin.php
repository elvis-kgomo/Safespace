<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\LoginOtpMail;
use App\Models\User;

class PasswordlessLogin extends Component
{
    public $email;
    public $otp;
    public $showOtpForm = false;

    public function mount()
    {
        // Pre-fill the email form with the authenticated user's email
        if (Auth::check()) {
            $this->email = Auth::user()->email;
        }
        $this->showOtpForm = false;
    }

    public function sendOtp()
    {
        $this->validate(['email' => 'required|email|exists:users,email']);

        $user = Auth::user();
        if (!$user || $user->email !== $this->email) {
            // This is a crucial check to prevent a user from sending an OTP to a different email
            $this->addError('email', 'The provided email does not match the logged-in user.');
            return;
        }

        $otp = rand(100000, 999999);
        session(['login_otp' => $otp]);

        Mail::to($user->email)->send(new LoginOtpMail($otp));

        $this->showOtpForm = true;
    }

   // In app/Livewire/PasswordlessLogin.php

public function login()
{
    $this->validate(['otp' => 'required']);

    if ($this->otp == session('login_otp')) {
        session()->regenerate();
        return redirect()->intended('/admin/dashboard'); // Change this line to the new dashboard route
    } else {
        $this->addError('otp', 'The provided OTP is incorrect.');
    }
}

    public function render()
    {
        return view('livewire.passwordless-login');
    }
}
