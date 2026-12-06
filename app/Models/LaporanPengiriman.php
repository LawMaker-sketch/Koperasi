<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaporanPengiriman extends Model
{
    use HasFactory;

    protected $table = 'laporan_pengirimen';

    protected $fillable = [
        'tanggal',
        'status',
        'dikirim_pada',
        'user_id',
        'total_penjualan',
        'total_pengeluaran',
        'saldo_bersih',
        'catatan_petugas',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'dikirim_pada' => 'datetime',
            'total_penjualan' => 'integer',
            'total_pengeluaran' => 'integer',
            'saldo_bersih' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
