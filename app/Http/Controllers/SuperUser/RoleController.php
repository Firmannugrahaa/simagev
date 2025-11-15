<?php

namespace App\Http\Controllers\SuperUser;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    public function index()
    {
        return view('superuser.roles.index');
    }

    // create, store, edit, update, destroy methods are now handled by Livewire components
    // and have been removed to avoid redundancy.
}
