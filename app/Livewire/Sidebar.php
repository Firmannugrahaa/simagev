<?php

namespace App\Livewire;

use Livewire\Component;

class Sidebar extends Component
{
    public $open = true;

    public function toggleSidebar()
    {
        $this->open = !$this->open;
    }

    public function mount()
    {
        // Set initial state based on screen size - will be handled by JS
        $this->open = true; // Default to open for SSR
    }

    public function render()
    {
        return view('livewire.sidebar');
    }
}