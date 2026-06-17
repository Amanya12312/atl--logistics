<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Warehouse extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'city_id',
        'region_id',
        'address',
        'is_main',
        'latitude',
        'longitude',
    ];
   
    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    public function stocks()
    {
        return $this->hasMany(WarehouseStock::class);
    }

    public function deliveries()
    {
        return $this->hasMany(Delivery::class);
    }

    public function supplyOrders()
    {
        return $this->hasMany(SupplyOrder::class);
    }
     public function inventoryIssues()
    {
        return $this->hasMany(InventoryIssue::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}