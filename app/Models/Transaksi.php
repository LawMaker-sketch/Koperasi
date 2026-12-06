<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Transaksi extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor_nota',
        'user_id',
        'anggota_id',
        'nama_pembeli',
        'jenis_pembeli',
        'total_belanja',
        'uang_diterima',
        'kembalian',
        'metode_pembayaran',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'total_belanja' => 'integer',
            'uang_diterima' => 'integer',
            'kembalian' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function anggota(): BelongsTo
    {
        return $this->belongsTo(Anggota::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(TransaksiDetail::class);
    }

    public function keuangan(): HasOne
    {
        return $this->hasOne(Keuangan::class);
    }

    public function getFormattedTotalBelanjaAttribute(): string
    {
        return 'Rp '.number_format($this->total_belanja, 0, ',', '.');
    }

    public function getFormattedUangDiterimaAttribute(): string
    {
        return 'Rp '.number_format($this->uang_diterima, 0, ',', '.');
    }

    public function getFormattedKembalianAttribute(): string
    {
        return 'Rp '.number_format($this->kembalian, 0, ',', '.');
    }
}
