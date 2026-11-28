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
        Schema::create('jadwal_praktik', function (Blueprint $table) {
            $table->id('id_jadwal');
            $table->foreignId('id_dokter')->constrained('dokter', 'id_dokter')->restrictOnDelete();
            $table->date('tanggal_praktik')->index();
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->unsignedInteger('kuota_antrean');
            $table->enum('status', ['Aktif', 'Tidak Aktif'])->default('Aktif')->index();
            $table->timestamps();

            $table->index(['id_dokter', 'tanggal_praktik']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_praktik');
    }
};
