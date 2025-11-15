<?php

namespace App\Livewire;

use Livewire\Component;

class LoginForm extends Component
{
    public $identity;
    public $password;
    public $remember = false;
    public $showPassword = false;
    
    protected $rules = [
        'identity' => 'required|string',
        'password' => 'required|string',
    ];

    public function togglePassword()
    {
        $this->showPassword = !$this->showPassword;
    }

    public function login()
    {
        $credentials = [
            'password' => $this->password,
        ];

        // Check if identity is email or username
        if (filter_var($this->identity, FILTER_VALIDATE_EMAIL)) {
            $credentials['email'] = $this->identity;
        } else {
            $credentials['username'] = $this->identity;
        }

        if (auth()->attempt($credentials, $this->remember)) {
            return redirect()->intended(route('dashboard'));
        }

        $this->addError('identity', trans('auth.failed'));
    }

    public function render()
    {
        return view('livewire.login-form');
    }
}