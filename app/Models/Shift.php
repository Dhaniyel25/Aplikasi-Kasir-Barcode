<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Shift extends Model
{
    protected $guarded = [];

    protected $casts = [
        'opened_at' => 'datetime',
        'closed_at' => 'datetime',
        'summary' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Shift yang sedang terbuka milik pengguna */
    public static function currentFor(?int $userId): ?self
    {
        return $userId
            ? static::where('user_id', $userId)->whereNull('closed_at')->latest('id')->first()
            : null;
    }

    public function isOpen(): bool
    {
        return $this->closed_at === null;
    }

    /** Hitung ringkasan uang pada shift ini (dipakai saat tutup kas dan untuk shift yang masih berjalan) */
    public function computeSummary(): array
    {
        $paid = Sale::where('shift_id', $this->id)->where('status', 'paid');

        $count = (clone $paid)->count();
        $total = (int) (clone $paid)->sum('total');
        $discount = (int) (clone $paid)->sum('discount');
        $qris = (int) (clone $paid)->sum('qris_amount');
        $cashSales = $total - $qris;

        $refunds = SaleReturn::where('shift_id', $this->id);
        $refundCash = (int) (clone $refunds)->where('refund_method', 'cash')->sum('refund_amount');
        $refundQris = (int) (clone $refunds)->where('refund_method', 'qris')->sum('refund_amount');

        // Transaksi dari shift lain yang dibatalkan saat shift ini berjalan (uang keluar dari laci ini)
        $voidedOther = (int) (Sale::where('void_shift_id', $this->id)
            ->where(fn ($q) => $q->whereNull('shift_id')->orWhere('shift_id', '!=', $this->id))
            ->selectRaw('COALESCE(SUM(total - qris_amount), 0) as v')
            ->first()->v ?? 0);

        return [
            'count' => $count,
            'total' => $total,
            'discount' => $discount,
            'cash_sales' => $cashSales,
            'qris_sales' => $qris,
            'refund_cash' => $refundCash,
            'refund_qris' => $refundQris,
            'voided_other' => $voidedOther,
            'expected' => (int) $this->opening_cash + $cashSales - $refundCash - $voidedOther,
        ];
    }
}
