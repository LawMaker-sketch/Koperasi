<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('laporan_pengirimen', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal')->unique();
            $enum = $table->enum('status', ['belum_dikirim', 'sudah_dikirim'])->default('belum_dikirim');
            $table->timestamp('dikirim_pada')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->integer('total_penjualan')->default(0);
            $table->integer('total_pengeluaran')->default(0);
            $table->integer('saldo_bersih')->default(0);
            $table->text('catatan_petugas')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_pengirimen');
    }
};
