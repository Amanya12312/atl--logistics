<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;


class Order extends Model
{
    protected $fillable = ['user_id', 'status', 'total_amount', 'address_id', 'zone_id', 'phone', 'notes'];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'status' => 'string',
    ];


public function statusLabel(): Attribute
{
    return Attribute::get(fn() => match($this->status) {
        'pending'   => 'Ожидает',
        'confirmed' => 'Подтверждён',
        'picking'   => 'Сборка',
        'shipped'   => 'Отправлен',
        'delivered' => 'Доставлен',
        'cancelled' => 'Отменён',
        'on_hold' => 'На удержании',
        default     => 'Неизвестно',
    });
}

public function statusColor(): Attribute
{
    return Attribute::get(fn() => match($this->status) {
        'pending'   => 'warning',
        'confirmed' => 'info',
        'picking'   => 'primary',
        'shipped'   => 'primary',
        'delivered' => 'success',
        'cancelled' => 'danger',
        'on_hold' => 'secondary',
        default     => 'secondary',
    });
}

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function address()
    {
        return $this->belongsTo(UserAddress::class, 'address_id');
    }

    public function zone()
    {
        return $this->belongsTo(CityZone::class, 'zone_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function delivery()
    {
        return $this->hasOne(Delivery::class);
    }
    public function inventoryIssues()
    {
        return $this->hasMany(InventoryIssue::class);
    }
}
