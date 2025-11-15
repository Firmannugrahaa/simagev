<?php

namespace App\Livewire;

use Livewire\Component;

class PasswordToggle extends Component
{
    public $showPassword = false;
    public $password;
    public $label = 'Password';
    public $name = 'password';
    
    public function togglePassword()
    {
        $this->showPassword = !$this->showPassword;
    }

    public function render()
    {
        return view('livewire.password-toggle');
    }
}