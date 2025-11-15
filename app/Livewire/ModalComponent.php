<?php

namespace App\Livewire;

use Livewire\Component;

class ModalComponent extends Component
{
    public $show = false;
    public $name;
    public $maxWidth = '2xl';
    
    protected $listeners = [
        'openModal' => 'openModal',
        'closeModal' => 'closeModal',
    ];

    public function mount($name = null, $show = false, $maxWidth = '2xl')
    {
        $this->name = $name;
        $this->show = $show;
        $this->maxWidth = $maxWidth;
    }

    public function openModal($name)
    {
        if ($this->name === $name) {
            $this->show = true;
        }
    }

    public function closeModal()
    {
        $this->show = false;
    }

    public function render()
    {
        $maxWidth = [
            'sm' => 'sm:max-w-sm',
            'md' => 'sm:max-w-md',
            'lg' => 'sm:max-w-lg',
            'xl' => 'sm:max-w-xl',
            '2xl' => 'sm:max-w-2xl',
        ][$this->maxWidth];

        return view('livewire.modal-component', [
            'maxWidth' => $maxWidth
        ]);
    }
}