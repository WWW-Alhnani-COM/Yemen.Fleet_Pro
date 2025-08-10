<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    protected $fillable = ['serial_number', 'name', 'type', 'gps_type', 'specifications', 'status', 'truck_id'];

    public function truck()
    {
        return $this->belongsTo(Truck::class);
    }
}
