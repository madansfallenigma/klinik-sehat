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
        Schema::create('reservasi', function (Blueprint $table) {
            $table->id('id_reservasi');
            $table->string('no_reservasi', 30)->unique();
            $table->foreignId('id_pasien')->constrained('pasien', 'id_pasien')->restrictOnDelete();
            $table->foreignId('id_dokter')->constrained('dokter', 'id_dokter')->restrictOnDelete();
            $table->foreignId('id_jadwal')->constrained('jadwal_praktik', 'id_jadwal')->restrictOnDelete();
            $table->dateTime('tanggal_reservasi');
            $table->date('tanggal_konsultasi')->index();
            $table->text('keluhan');
            $table->unsignedInteger('no_antrean');
            $table->enum('status_reservasi', ['Berhasil', 'Dibatalkan'])->default('Berhasil')->index();
            $table->enum('status_verifikasi', ['Belum Diverifikasi', 'Terverifikasi'])->default('Belum Diverifikasi')->index();
            $table->timestamps();

            $table->unique(['id_dokter', 'tanggal_konsultasi', 'no_antrean']);
            $table->index(['id_pasien', 'status_reservasi']);
            $table->index(['id_jadwal', 'status_reservasi']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservasi');
    }
};
