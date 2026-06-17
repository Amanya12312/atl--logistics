<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;


class Delivery extends Model
{
    protected $fillable = ['order_id', 'tracking_number', 'status', 'carrier', 'address', 'estimated_at', 'delivered_at', 'notes', 'courier_id', 'warehouse_id'];

    protected $casts = [
        'estimated_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

public function statusLabel(): Attribute
{
    return Attribute::get(fn() => match($this->status) {
        'pending'    => 'Не назначен',
        'assigned'   => 'Назначен',
        'picked_up'  => 'Забран',
        'in_transit' => 'В пути',
        'delivered'  => 'Доставлен',
        'failed'     => 'Ошибка доставки',
        default      => '—',
    });
}

public function statusColor(): Attribute
{
    return Attribute::get(fn() => match($this->status) {
        'pending'    => 'secondary',
        'assigned'   => 'info',
        'picked_up'  => 'primary',
        'in_transit' => 'primary',
        'delivered'  => 'success',
        'failed'     => 'danger',
        default      => 'secondary',
    });
}

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function courier()
    {
        return $this->belongsTo(Courier::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function tracking()
    {
        return $this->hasMany(DeliveryTracking::class);
    }
}
