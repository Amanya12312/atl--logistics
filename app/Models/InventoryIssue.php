<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class InventoryIssue extends Model
{
    protected $fillable = ['order_id','warehouse_id', 'product_id', 'quantity', 'reported_by', 'status', 'reason', 'comment'];
    protected $casts = [
    'created_at' => 'datetime',
    'updated_at' => 'datetime',
];
    protected function statusLabel(): Attribute
    {
        return Attribute::make(
            get: fn () => match($this->status) {
                'open'        => 'Открыт',
                'in_progress' => 'В работе',
                'resolved'    => 'Решен',
                'cancelled'   => 'Отменен',
                default       => 'Неизвестно',
            },
        );
    }

    /**
     * Аксессор для цвета бейджа
     */
    protected function statusClass(): Attribute
    {
        return Attribute::make(
            get: fn () => match($this->status) {
                'open'        => 'danger',
                'in_progress' => 'info',
                'resolved'    => 'success',
                'cancelled'   => 'secondary',
                default       => 'dark',
            },
        );
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reported_by');
    }
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
