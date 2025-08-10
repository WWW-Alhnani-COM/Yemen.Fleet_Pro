<?php

namespace App\Http\Controllers\Admin;

use App\Models\Truck;
use App\Models\Device;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDeviceRequest;
use App\Http\Requests\UpdateDeviceRequest;

class DeviceController extends Controller
{
    public function create()
    {
        $trucks = Truck::all();
        return view('admin.devices.create', compact('trucks'));
    }

    public function store(StoreDeviceRequest $request)
    {
        $device = Device::create($request->validated());

        if ($request->truck_id) {
            $device->truck()->associate($request->truck_id);
            $device->save();
        }

        return redirect()->route('admin.devices.index')->with('success', 'Device added');
    }
}
