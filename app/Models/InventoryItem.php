<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryItem extends Model
{
    protected $fillable = [
        'inventory_id', 'product_id', 'system_quantity', 'actual_quantity', 'difference'
    ];

    public function product() {
        return $this->belongsTo(Product::class);
    }
}
