<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class Individual extends Model
{
    protected $fillable = ['national_id', 'name', 'phone', 'email', 'address', 'status'];

    public function trucks()
    {
        return $this->morphMany(Truck::class, 'owner');
    }

    public function user()
    {
        return $this->morphOne(User::class, 'profile');
    }
}
