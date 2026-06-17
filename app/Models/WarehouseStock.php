<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class WarehouseStock extends Model
{
    use HasFactory;

    protected $fillable = [
        'warehouse_id',
        'product_id',
        'quantity',
        'reserved',
    ];
     protected function availableQuantity(): Attribute
{
    return Attribute::make(
        // Замени 'quantity' на ту колонку, где у тебя реально лежит остаток
        get: fn () => $this->quantity - $this->reserved,
    );
}
    protected function isLow (): Attribute
    
    {
        return Attribute::make(
            get: fn () => $this->quantity <= $this->product->min_quantity, // Порог для низкого запаса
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
}