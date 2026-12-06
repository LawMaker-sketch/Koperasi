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
        Schema::create('anggotas', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_anggota')->unique();
            $table->string('nama');
            $table->string('jenis')->default('siswa'); // siswa, guru, staf, umum
            $table->string('nomor_induk')->nullable();
            $table->string('kelas_jurusan')->nullable();
            $table->string('no_hp')->nullable();
            $table->integer('saldo_simpanan')->default(0);
            $table->integer('total_kasbon')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('anggotas');
    }
};
