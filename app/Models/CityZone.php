<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CityZone extends Model
{
    protected $fillable = ['name', 'city_id', 'delivery_days', 'delivery_cost', 'zip_code'];

    protected $casts = [
        'delivery_cost' => 'decimal:2',
    ];

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function couriers()
    {
        return $this->hasMany(Courier::class, 'zone_id');
    }

    public function userAddresses()
    {
        return $this->hasMany(UserAddress::class, 'zone_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'zone_id');
    }
}
