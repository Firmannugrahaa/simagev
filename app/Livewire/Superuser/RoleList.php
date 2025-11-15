<?php

namespace App\Livewire\Superuser;

use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

class RoleList extends Component
{
    use WithPagination;

    public $roleToDeleteId;

    protected $listeners = [
        'roleCreated' => '$refresh',
        'roleUpdated' => '$refresh',
        'roleDeleted' => '$refresh',
        'deleteConfirmed' => 'deleteRole' // Listen for confirmation from the alert modal
    ];

    public function openCreateModal()
    {
        $this->dispatch('openCreateRoleModal');
    }

    public function openEditModal(Role $role)
    {
        $this->dispatch('openEditRoleModal', role: $role);
    }

    public function confirmDeleteRole($roleId, $roleName)
    {
        $this->roleToDeleteId = $roleId;
        $this->dispatch('open-confirmation-data', [
            'formId' => null, // No form to submit directly
            'title' => 'Delete Role',
            'templateMessage' => 'Apakah Anda yakin ingin menghapus role {name}? Tindakan ini tidak dapat dibatalkan.',
            'data' => ['name' => $roleName],
            'type' => 'danger',
            'livewireEvent' => 'deleteConfirmed' // Event to dispatch on confirmation
        ]);
    }

    public function deleteRole() // This method is now called by the 'deleteConfirmed' event
    {
        if ($this->roleToDeleteId) {
            $role = Role::find($this->roleToDeleteId);
            if ($role) {
                // Prevent deleting SuperUser role
                if ($role->name === 'SuperUser') {
                    session()->flash('error', 'Cannot delete SuperUser role.');
                    $this->roleToDeleteId = null;
                    return;
                }
                // Prevent deleting roles with assigned users
                if ($role->users()->count() > 0) {
                    session()->flash('error', 'Cannot delete role with assigned users.');
                    $this->roleToDeleteId = null;
                    return;
                }

                try {
                    $role->delete();
                    $this->dispatch('roleDeleted');
                    session()->flash('message', 'Role deleted successfully.');
                    $this->dispatch('pg:eventRefresh'); // Explicitly refresh pagination
                    // Add console log for debugging
                    $this->js('console.log("Role deleted successfully from backend.");');
                } catch (\Exception $e) {
                    session()->flash('error', 'Error deleting role: ' . $e->getMessage());
                    $this->js('console.error("Error deleting role:", "' . $e->getMessage() . '");');
                }
            }
            $this->roleToDeleteId = null;
        }
    }

    public function render()
    {
        $roles = Role::paginate(10); // Adjust pagination as needed
        return view('livewire.superuser.role-list', [
            'roles' => $roles,
        ]);
    }
}
