<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class UserAddress extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'city_id',
        'zone_id',
        'address',
        'is_default',
        'latitude',
        'longitude',
    ];
    // App\Models\UserAddress.php

protected function fullAddress(): Attribute
{
    return Attribute::make(
        get: fn () => "г. {$this->city->name}, {$this->address}" . ($this->zone ? " ({$this->zone->name})" : "")
    );
}

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function zone()
    {
        return $this->belongsTo(CityZone::class, 'zone_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'address_id');
    }
}