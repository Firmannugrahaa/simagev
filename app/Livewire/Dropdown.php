<?php

namespace App\Livewire;

use Livewire\Component;

class Dropdown extends Component
{
    public $open = false;

    protected $listeners = ['dropdown-closed' => 'close'];

    public function toggle()
    {
        $this->open = !$this->open;
    }

    public function close()
    {
        $this->open = false;
    }

    public function render()
    {
        return view('livewire.dropdown');
    }
}