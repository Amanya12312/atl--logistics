<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model {
    protected $fillable = ['name', 'icon_bs', 'parent_id'];

    public function getIconAttribute() 
{
    return $this->icon_bs ?? 'bi-folder'; 
}

    public function products() { 
        return $this->hasMany(Product::class); 
    }

    public function parent() {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children() {
        return $this->hasMany(Category::class, 'parent_id');
    }
}
