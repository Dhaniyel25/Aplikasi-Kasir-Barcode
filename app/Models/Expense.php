<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    public const CATEGORIES = ['Listrik & Air', 'Sewa', 'Gaji', 'Transport', 'Plastik & Kemasan', 'Perawatan', 'Lainnya'];

    protected $fillable = ['date', 'category', 'description', 'amount'];

    protected $casts = ['date' => 'date'];
}
