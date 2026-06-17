<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\DB;

/**
 * @property int $id
 * @property string $name
 * @property string $description
 * @property float $price
 * @property int $category_id
 * @property string $sku
 * @property int $min_quantity
 * @property int $is_active
 * @property string|null $image_url
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class Product extends Model {
    protected $fillable = ['name','description','price','category_id', 'image_url', 'sku', 'min_quantity', 'is_active'];

    protected $casts = [
        'price' => 'decimal:2',
    ];


protected function quantity(): Attribute
{
    return Attribute::make(
        get: function () {
            $warehouseId = session('selected_warehouse_id'); // Проверь имя ключа в своей сессии!

            if ($warehouseId) {
                // Возвращаем остаток только для конкретного склада
                $stock = $this->warehouseStocks()
                    ->where('warehouse_id', $warehouseId)
                    ->first();
                
                return $stock ? ($stock->quantity - $stock->reserved) : 0;
            }

            // Если склад не выбран, возвращаем общую сумму или 0
            return (int) $this->warehouseStocks()->selectRaw('SUM(quantity - reserved) as total')->value('total') ?? 0;
        }
    );
}

    public function category(){ return $this->belongsTo(Category::class); }

    public function warehouseStocks()
    {
        return $this->hasMany(WarehouseStock::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function supplyItems()
    {
        return $this->hasMany(SupplyItem::class);
    }
    public function inventoryIssues()
    {
        return $this->hasMany(InventoryIssue::class);
    }

   protected function totalStock(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->warehouseStocks->sum('quantity')
        );
    }

    protected function availableStock(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->warehouseStocks->reduce(
                fn($carry, $stock) => $carry + ($stock->quantity - $stock->reserved),
                0
            )
        );
    }
}
