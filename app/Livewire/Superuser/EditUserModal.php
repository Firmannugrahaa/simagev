<?php

namespace App\Livewire\Superuser;

use App\Models\User;
use Livewire\Component;
use Spatie\Permission\Models\Role;
use Illuminate\Validation\Rule;

class EditUserModal extends Component
{
    public $showModal = false;
    public ?User $user = null;
    public $name;
    public $email;
    public $selectedRoles = [];
    public $allRoles;

    protected $listeners = ['openEditModal'];

    public function mount()
    {
        $this->allRoles = Role::pluck('name', 'id')->toArray();
    }

    public function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($this->user->id)],
            'selectedRoles' => ['required', 'array'],
            'selectedRoles.*' => ['exists:roles,id'],
        ];
    }

    public function openEditModal(User $user)
    {
        $this->user = $user;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->selectedRoles = $user->roles->pluck('id')->toArray();
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->resetValidation();
        $this->reset(['user', 'name', 'email', 'selectedRoles', 'showModal']);
    }

    public function save()
    {
        $this->validate();

        if ($this->user) {
            $this->user->update([
                'name' => $this->name,
                'email' => $this->email,
            ]);

            $roles = Role::whereIn('id', $this->selectedRoles)->get();
            $this->user->syncRoles($roles);
            $this->dispatch('userUpdated'); // Emit event to refresh user list
            $this->closeModal();
        }
    }

    public function render()
    {
        return view('livewire.superuser.edit-user-modal');
    }
}
