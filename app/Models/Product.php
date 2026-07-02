<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['category_id', 'name', 'sku', 'stock', 'price'];

    /**
     * Relación: Un producto pertenece a una categoría.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relación: Un producto tiene muchas ventas asociadas.
     */
    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
}
