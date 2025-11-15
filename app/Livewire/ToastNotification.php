<?php

namespace App\Livewire;

use Livewire\Component;

class ToastNotification extends Component
{
    public $show = false;
    public $message = '';
    public $type = 'info'; // info, success, warning, danger
    public $timeout = 5000;

    protected $listeners = [
        'showToast' => 'showToast',
    ];

    public function showToast($message, $type = 'info', $timeout = 5000)
    {
        $this->message = $message;
        $this->type = $type;
        $this->timeout = $timeout;
        $this->show = true;

        // Schedule the toast to hide after the specified timeout using client-side JS
        $this->js("setTimeout(() => \$wire.hideToast(), {$this->timeout})");
    }

    public function hideToast()
    {
        $this->show = false;
    }

    public function render()
    {
        return view('livewire.toast-notification');
    }
}