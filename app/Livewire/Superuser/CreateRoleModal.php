<?php

namespace App\Livewire\Superuser;

use Livewire\Component;
use Spatie\Permission\Models\Role;
use Illuminate\Validation\Rule;

class CreateRoleModal extends Component
{
    public $showModal = false;
    public $name;

    protected $listeners = ['openCreateRoleModal' => 'openModal'];

    public function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('roles', 'name')],
        ];
    }

    public function openModal()
    {
        $this->reset(['name']); // Clear previous input
        $this->resetValidation();
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->reset(['name']);
        $this->resetValidation();
        $this->showModal = false;
    }

    public function save()
    {
        $this->validate();

        Role::create(['name' => $this->name, 'guard_name' => 'web']);

        $this->dispatch('roleCreated');
        session()->flash('message', 'Role created successfully.');
        $this->closeModal();
    }

    public function render()
    {
        return view('livewire.superuser.create-role-modal');
    }
}
