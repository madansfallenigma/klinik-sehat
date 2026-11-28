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
        Schema::create('pembayaran', function (Blueprint $table): void {
            $table->id('id_pembayaran');
            $table->foreignId('id_reservasi')->unique()->constrained('reservasi', 'id_reservasi')->cascadeOnDelete();
            $table->foreignId('id_pasien')->constrained('pasien', 'id_pasien')->restrictOnDelete();
            $table->string('metode_pembayaran', 20);
            $table->decimal('nominal', 12, 2);
            $table->string('bukti_pembayaran', 255)->nullable();
            $table->string('status_pembayaran', 30)->default('pending')->index();
            $table->text('alasan_penolakan')->nullable();
            $table->timestamp('waktu_pembayaran')->nullable();
            $table->timestamp('waktu_verifikasi')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['id_pasien', 'status_pembayaran']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
