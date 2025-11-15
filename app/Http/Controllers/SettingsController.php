<?php

namespace App\Http\Controllers;

use App\Models\CompanySetting;
use App\Models\Province;
use App\Models\City;
use App\Models\District;
use App\Models\Village;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SettingsController extends Controller
{
    /**
     * Display the settings form.
     */
    public function index()
    {
        return view('superuser.settings.index');
    }

    // The update method is now handled by the Livewire CompanySettings component
    // and has been removed to avoid redundancy.
}