<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Truck extends Model
{
    protected $fillable = ['plate_number', 'model', 'manufacture_year', 'owner_type', 'owner_id', 'status'];

    public function owner()
    {
        return $this->morphTo();
    }

    public function devices()
    {
        return $this->hasMany(Device::class);
    }
}
