<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    use HasFactory;

    protected $fillable = [
        'kunci',
        'nilai',
        'grup',
    ];

    public static function get(string $key, ?string $default = null): ?string
    {
        $setting = static::where('kunci', $key)->first();

        return $setting ? $setting->nilai : $default;
    }

    public static function set(string $key, ?string $value, string $grup = 'umum'): self
    {
        return static::updateOrCreate(
            ['kunci' => $key],
            ['nilai' => $value, 'grup' => $grup]
        );
    }
}
