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
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_nota')->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('anggota_id')->nullable()->constrained('anggotas')->nullOnDelete();
            $table->string('nama_pembeli')->default('Siswa Umum');
            $table->string('jenis_pembeli')->default('siswa'); // siswa, guru, umum
            $table->integer('total_belanja')->default(0);
            $table->integer('uang_diterima')->default(0);
            $table->integer('kembalian')->default(0);
            $table->string('metode_pembayaran')->default('tunai'); // tunai, kasbon
            $table->string('status')->default('lunas'); // lunas, kasbon, batal
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
