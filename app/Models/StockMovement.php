<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    protected $guarded = [];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /** Catat pergerakan stok. Panggil SETELAH stok produk diubah. */
    public static function log(Product $p, string $type, int $qty, ?string $ref = null, ?string $note = null, ?int $unitCost = null): void
    {
        static::create([
            'product_id' => $p->id,
            'type' => $type,
            'qty' => $qty,
            'stock_after' => (int) $p->stock,
            'unit_cost' => $unitCost,
            'ref' => $ref,
            'note' => $note,
        ]);
    }
}
