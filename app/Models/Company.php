<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable = ['name', 'commercial_number', 'tax_number', 'phone', 'email', 'address', 'status'];

    public function trucks()
    {
        return $this->morphMany(Truck::class, 'owner');
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
