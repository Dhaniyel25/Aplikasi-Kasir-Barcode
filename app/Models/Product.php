<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = ['barcode', 'name', 'category_id', 'price', 'cost', 'stock', 'min_stock'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
