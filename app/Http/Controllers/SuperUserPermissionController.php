<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class SuperUserPermissionController extends Controller
{
    public function index()
    {
        return view('superuser.permissions.index');
    }
    
    public function debug()
    {
        $user = auth()->user();
        $roles = $user->roles->pluck('name');
        $permissions = $user->permissions->pluck('name');
        
        return response()->json([
            'user' => $user->name,
            'email' => $user->email,
            'roles' => $roles,
            'permissions' => $permissions,
            'has_super_role' => $user->hasRole('SuperUser'),
            'can_manage_tenants' => $user->can('manage_tenants'),
        ]);
    }
}