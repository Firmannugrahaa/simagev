<?php

namespace App\Livewire\Superuser;

use App\Models\User;
use Livewire\Component;
use Spatie\Permission\Models\Role;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class CreateUserModal extends Component
{
    public $showModal = false;
    public $name;
    public $email;
    public $password;
    public $password_confirmation;
    public $selectedRoles = [];
    public $allRoles;

    protected $listeners = ['openCreateUserModal' => 'openModal'];

    public function mount()
    {
        $this->allRoles = Role::pluck('name', 'id')->toArray();
    }

    public function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'selectedRoles' => ['required', 'array'],
            'selectedRoles.*' => ['exists:roles,id'],
        ];
    }

    public function openModal()
    {
        $this->reset(['name', 'email', 'password', 'password_confirmation', 'selectedRoles']);
        $this->resetValidation();
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->reset(['name', 'email', 'password', 'password_confirmation', 'selectedRoles']);
        $this->resetValidation();
        $this->showModal = false;
    }

    public function save()
    {
        $this->validate();

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
        ]);

        $roles = Role::whereIn('id', $this->selectedRoles)->get();
        $user->syncRoles($roles);

        $this->dispatch('userCreated');
        session()->flash('message', 'User created successfully.');
        $this->closeModal();
    }

    public function render()
    {
        return view('livewire.superuser.create-user-modal');
    }
}
