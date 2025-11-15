<?php

namespace App\Livewire\Superuser;

use App\Models\City;
use App\Models\CompanySetting;
use App\Models\District;
use App\Models\Province;
use App\Models\Village;
use Livewire\Component;

class CompanySettings extends Component
{
    public $companyName;
    public $address;
    public $phone;
    public $email;
    public $provinceId;
    public $cityId;
    public $districtId;
    public $villageId;
    public $postalCode;

    public $provinces = [];
    public $cities = [];
    public $districts = [];
    public $villages = [];

    protected $rules = [
        'companyName' => 'required|string|max:255',
        'address' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        'email' => 'required|email|max:255',
        'provinceId' => 'required|exists:provinces,id',
        'cityId' => 'required|exists:cities,id',
        'districtId' => 'required|exists:districts,id',
        'villageId' => 'required|exists:villages,id',
        'postalCode' => 'required|string|max:10',
    ];

    public function mount()
    {
        $settings = CompanySetting::firstOrCreate([]); // Ensure a record exists
        $this->companyName = $settings->company_name;
        $this->address = $settings->address;
        $this->phone = $settings->phone;
        $this->email = $settings->email;
        $this->provinceId = $settings->province_id;
        $this->cityId = $settings->city_id;
        $this->districtId = $settings->district_id;
        $this->villageId = $settings->village_id;
        $this->postalCode = $settings->postal_code;

        $this->provinces = Province::all();

        if ($this->provinceId) {
            $this->cities = City::where('province_id', $this->provinceId)->get();
        }
        if ($this->cityId) {
            $this->districts = District::where('city_id', $this->cityId)->get();
        }
        if ($this->districtId) {
            $this->villages = Village::where('district_id', $this->districtId)->get();
        }
    }

    public function updatedProvinceId($value)
    {
        $this->cityId = null;
        $this->districtId = null;
        $this->villageId = null;
        $this->cities = City::where('province_id', $value)->get();
        $this->districts = [];
        $this->villages = [];
    }

    public function updatedCityId($value)
    {
        $this->districtId = null;
        $this->villageId = null;
        $this->districts = District::where('city_id', $value)->get();
        $this->villages = [];
    }

    public function updatedDistrictId($value)
    {
        $this->villageId = null;
        $this->villages = Village::where('district_id', $value)->get();
    }

    public function save()
    {
        $this->validate();

        $settings = CompanySetting::firstOrCreate([]);
        $settings->update([
            'company_name' => $this->companyName,
            'address' => $this->address,
            'phone' => $this->phone,
            'email' => $this->email,
            'province_id' => $this->provinceId,
            'city_id' => $this->cityId,
            'district_id' => $this->districtId,
            'village_id' => $this->villageId,
            'postal_code' => $this->postalCode,
        ]);

        session()->flash('message', 'Company settings updated successfully.');
    }

    public function render()
    {
        return view('livewire.superuser.company-settings');
    }
}
