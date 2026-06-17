<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class DeliveryTracking extends Model
{
    use HasFactory;

    protected $table = 'delivery_tracking';

    protected $fillable = [
        'delivery_id',
        'status',
        'location',
        'note',
    ];
    
protected function statusLabel(): Attribute
{
    return Attribute::get(fn() => match($this->status) {
        'picked_up'        => 'Забран со склада',
        'in_transit'       => 'В пути',
        'out_for_delivery' => 'На доставке',
        'delivered'        => 'Доставлено',
        'failed'           => 'Ошибка доставки',
        default            => 'Неизвестно',
    });
}

/**
 * Цвет для Bootstrap-бейджа
 */
protected function statusColor(): Attribute
{
    return Attribute::get(fn() => match($this->status) {
        'picked_up'        => 'info',
        'in_transit'       => 'warning',
        'out_for_delivery' => 'primary',
        'delivered'        => 'success',
        'failed'           => 'danger',
        default            => 'secondary',
    });
}

    public function delivery()
    {
        return $this->belongsTo(Delivery::class, 'delivery_id');
    }
}