<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\DB;


class SupplyOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'supplier_id',
        'warehouse_id',
        'order_date',
        'status',
        'expected_at',
        'total_amount',
    ];

protected $casts = [
    'total_amount' => 'decimal:2',
    'order_date'   => 'date',
    'expected_at'  => 'date',
];

public function statusLabel(): Attribute
{
    return Attribute::get(fn() => match($this->status) {
        'draft'     => 'Черновик',
        'sent'      => 'Отправлен',
        'confirmed' => 'Подтверждён',
        'received'  => 'Получен',
        'cancelled' => 'Отменён',
        default     => 'Неизвестно',
    });
}

public function statusColor(): Attribute
{
    return Attribute::get(fn() => match($this->status) {
        'draft'     => 'secondary',
        'sent'      => 'primary',
        'confirmed' => 'info',
        'received'  => 'success',
        'cancelled' => 'danger',
        default     => 'secondary',
    });
}
// app/Models/SupplyOrder.php

public function markAsReceived()
{
    DB::transaction(function () {
        // 1. Обновляем складские остатки
        foreach ($this->items as $item) {
            $stock = WarehouseStock::firstOrCreate(
                ['warehouse_id' => $this->warehouse_id, 'product_id' => $item->product_id],
                ['quantity' => 0, 'reserved' => 0]
            );
            
            $stock->increment('quantity', $item->quantity);
        }

        // 2. Меняем статус самой поставки
        $this->update(['status' => 'received']);
    });
}


    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function items()
    {
        return $this->hasMany(SupplyItem::class);
    }
}