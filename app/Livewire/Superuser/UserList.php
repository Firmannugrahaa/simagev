<?php

namespace App\Livewire\Superuser;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class UserList extends Component
{
    use WithPagination;

    public $userToDeleteId; // New property

    protected $listeners = [
        'userUpdated' => '$refresh',
        'userCreated' => '$refresh',
        'deleteConfirmed' => 'deleteUser' // Listen for confirmation from the alert modal
    ];

    public function openCreateModal()
    {
        $this->dispatch('openCreateUserModal');
    }

    public function openEditModal(User $user)
    {
        $this->dispatch('openEditModal', user: $user);
    }

    // New method to confirm deletion
    public function confirmDeleteUser($userId, $userName, $userEmail)
    {
        $this->userToDeleteId = $userId;
        $this->dispatch('open-confirmation-data', [
            'formId' => null, // No form to submit directly
            'title' => 'Delete User',
            'templateMessage' => 'Apakah Anda yakin ingin menghapus user {name} ({email})? Tindakan ini tidak dapat dibatalkan.',
            'data' => ['name' => $userName, 'email' => $userEmail],
            'type' => 'danger',
            'livewireEvent' => 'deleteConfirmed' // Event to dispatch on confirmation
        ]);
    }

    public function deleteUser() // This method is now called by the 'deleteConfirmed' event
    {
        $this->js('console.log("deleteUser method entered.");'); // ADDED FOR DEBUGGING

        if ($this->userToDeleteId) {
            $user = User::find($this->userToDeleteId);
            if ($user) {
                // Prevent deleting SuperUser or self
                if ($user->hasRole('SuperUser') || $user->id === auth()->id()) {
                    session()->flash('error', 'Cannot delete SuperUser or currently logged in user.');
                    $this->userToDeleteId = null;
                    return;
                }
                try {
                    $user->delete();
                    session()->flash('message', 'User deleted successfully.');
                    $this->dispatch('pg:eventRefresh'); // Explicitly refresh pagination
                    // Add console log for debugging
                    $this->js('console.log("User deleted successfully from backend.");');
                } catch (\Exception $e) {
                    session()->flash('error', 'Error deleting user: ' . $e->getMessage());
                    $this->js('console.error("Error deleting user:", "' . $e->getMessage() . '");');
                }
            }
            $this->userToDeleteId = null;
        }
    }

    public function render()
    {
        $users = User::with('roles')->paginate(10); // Adjust pagination as needed
        return view('livewire.superuser.user-list', [
            'users' => $users,
        ]);
    }
}
