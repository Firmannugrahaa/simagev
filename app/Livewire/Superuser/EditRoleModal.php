<?php

namespace App\Livewire\Superuser;

use Livewire\Component;
use Spatie\Permission\Models\Role;
use Illuminate\Validation\Rule;

class EditRoleModal extends Component
{
    public $showModal = false;
    public ?Role $role = null;
    public $name;

    protected $listeners = ['openEditRoleModal' => 'openModal'];

    public function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('roles', 'name')->ignore($this->role->id)],
        ];
    }

    public function openModal(Role $role)
    {
        $this->role = $role;
        $this->name = $role->name;
        $this->resetValidation();
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->reset(['role', 'name']);
        $this->resetValidation();
        $this->showModal = false;
    }

    public function save()
    {
        $this->validate();

        if ($this->role) {
            $this->role->update(['name' => $this->name]);
            $this->dispatch('roleUpdated');
            session()->flash('message', 'Role updated successfully.');
            $this->closeModal();
        }
    }

    public function render()
    {
        return view('livewire.superuser.edit-role-modal');
    }
}
