<?php
namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminSettings extends Component
{
    public $name;
    public $email;
    public $current_password;
    public $new_password;
    public $confirm_password;
    public $success_message = '';

    public function mount()
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->email = $user->email;
    }

    public function updateSettings()
    {
        $user = Auth::user();
        $updated = false;

        if ($this->name !== $user->name) {
            $user->name = $this->name;
            $updated = true;
        }
        if ($this->email !== $user->email) {
            $user->email = $this->email;
            $updated = true;
        }
        if ($updated) {
            $user->save();
        }

        if ($this->new_password) {
            if (!Hash::check($this->current_password, $user->password)) {
                $this->addError('current_password', 'Current password is incorrect.');
                return;
            }
            if ($this->new_password !== $this->confirm_password) {
                $this->addError('confirm_password', 'Passwords do not match.');
                return;
            }
            $user->password = Hash::make($this->new_password);
            $user->save();
            $updated = true;
        }

        if ($updated) {
            $this->success_message = 'Settings updated successfully.';
        }
    }

    public function render()
    {
        return view('livewire.admin-settings');
    }
}
