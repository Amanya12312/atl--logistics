<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    protected $fillable = ['warehouse_id', 'user_id', 'status', 'notes'];

    public function items() {
        return $this->hasMany(InventoryItem::class);
    }

    public function warehouse() {
        return $this->belongsTo(Warehouse::class);
    }

    public function user() {
        return $this->belongsTo(User::class); // Кто проводил
    }
}
