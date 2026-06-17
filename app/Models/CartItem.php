<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Session;

class CartItem extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'product_id', 'warehouse_id', 'quantity'];

    protected function availableStock(): Attribute
    {
        return Attribute::make(
            get: function () {
                $warehouseId = Session::get('warehouse_id') ?: $this->warehouse_id;
                
                // Ищем сток в коллекции (она уже должна быть подгружена через with)
                $stock = $this->product->warehouseStocks
                    ->firstWhere('warehouse_id', $warehouseId);

                return $stock ? ($stock->quantity - $stock->reserved) : 0;
            }
        );
    }

    /**
     * Проверяем, хватает ли товара для заказа
     */
    protected function isAvailable(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->available_stock >= $this->quantity
        );
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }
}