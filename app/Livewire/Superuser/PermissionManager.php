<?php

namespace App\Livewire\Superuser;

use Livewire\Component;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PermissionManager extends Component
{
    public $roles;
    public $permissions;
    public $rolePermissions = [];

    public function mount()
    {
        $this->roles = Role::all();
        $this->permissions = Permission::all();

        foreach ($this->roles as $role) {
            foreach ($this->permissions as $permission) {
                $this->rolePermissions[$role->id][$permission->id] = $role->hasPermissionTo($permission->name);
            }
        }
    }

    public function togglePermission($roleId, $permissionId)
    {
        $this->rolePermissions[$roleId][$permissionId] = !$this->rolePermissions[$roleId][$permissionId];
    }

    public function save()
    {
        foreach ($this->roles as $role) {
            $permissionsToSync = [];
            foreach ($this->permissions as $permission) {
                if (isset($this->rolePermissions[$role->id][$permission->id]) && $this->rolePermissions[$role->id][$permission->id]) {
                    $permissionsToSync[] = $permission->name;
                }
            }
            $role->syncPermissions($permissionsToSync);
        }

        session()->flash('message', 'Permissions updated successfully.');
    }

    public function render()
    {
        return view('livewire.superuser.permission-manager');
    }
}
