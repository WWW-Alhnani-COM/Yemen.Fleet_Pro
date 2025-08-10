<?php

namespace App\Http\Controllers\Admin;

use App\Models\Truck;
use App\Models\Device;
use App\Models\Individual;
use App\Models\Company;
// use Illuminate\Http\Request;
// use Faker\Provider\ko_KR\Company;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $companies = Company::count();
        $individuals = Individual::count();
        $trucks = Truck::count();
        $devices = Device::count();

        return view('admin.dashboard', compact('companies', 'individuals', 'trucks', 'devices'));
    }
}
