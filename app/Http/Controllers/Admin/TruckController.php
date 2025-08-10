<?php

namespace App\Http\Controllers\Admin;

use App\Models\Truck;
use App\Models\Individual;
use App\Models\Company;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTruckRequest;
use App\Http\Requests\UpdateTruckRequest;

class TruckController extends Controller
{
    public function create()
    {
        $companies = Company::all();
        $individuals = Individual::all();
        return view('admin.trucks.create', compact('companies', 'individuals'));
    }

    public function store(StoreTruckRequest $request)
    {
        $ownerType = $request->owner_type;
        $ownerId = $request->{$ownerType . '_id'};

        Truck::create([
            'plate_number' => $request->plate_number,
            'model' => $request->model,
            'manufacture_year' => $request->manufacture_year,
            'owner_type' => $ownerType,
            'owner_id' => $ownerId,
            'status' => 'active'
        ]);

        return redirect()->route('admin.trucks.index')->with('success', 'Truck added');
    }
}
