<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('beasiswas', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('email')->unique(); // Email unik
            $table->string('nomor_hp');
            $table->integer('semester');
            $table->decimal('ipk', 3, 2);
            // Mengubah ke string nullable karena pendaftar non-eligible tidak memiliki pilihan
            $table->string('pilihan_beasiswa')->nullable(); 
            $table->string('berkas_syarat'); 
            $table->enum('status_ajuan', ['belum di verifikasi', 'sudah di verifikasi'])->default('belum di verifikasi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('beasiswas');
    }
};