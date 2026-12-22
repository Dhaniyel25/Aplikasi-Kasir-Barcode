<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    public $incrementing = false;
    public $timestamps = false;
    protected $primaryKey = 'key';
    protected $keyType = 'string';
    protected $fillable = ['key', 'value'];

    private static ?array $cache = null;

    public const DEFAULTS = [
        'store_name' => 'Warung Saya',
        'store_address' => '',
        'store_phone' => '',
        'receipt_footer' => 'Terima kasih atas kunjungan Anda',
        'paper' => '58',
        'kasir_discount' => '1',
        'require_shift' => '0',
    ];

    public static function value(string $key, ?string $default = null): ?string
    {
        self::$cache ??= static::query()->pluck('value', 'key')->all();

        return self::$cache[$key] ?? self::DEFAULTS[$key] ?? $default;
    }

    public static function put(array $pairs): void
    {
        foreach ($pairs as $k => $v) {
            static::updateOrCreate(['key' => $k], ['value' => (string) $v]);
        }
        self::$cache = null;
    }
}
