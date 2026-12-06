<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Anggota extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor_anggota',
        'nama',
        'jenis',
        'nomor_induk',
        'kelas_jurusan',
        'no_hp',
        'saldo_simpanan',
        'total_kasbon',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'saldo_simpanan' => 'integer',
            'total_kasbon' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function transaksis(): HasMany
    {
        return $this->hasMany(Transaksi::class);
    }
}
