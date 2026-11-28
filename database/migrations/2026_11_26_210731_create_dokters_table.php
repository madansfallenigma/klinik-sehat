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
        Schema::create('dokter', function (Blueprint $table) {
            $table->id('id_dokter');
            $table->foreignId('id_pengguna')->nullable()->unique()->constrained('users')->nullOnDelete();
            $table->string('nama_dokter');
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            $table->string('no_telepon', 20);
            $table->string('email')->unique();
            $table->string('spesialisasi');
            $table->text('pengalaman');
            $table->decimal('biaya_konsultasi', 12, 2)->default(0);
            $table->enum('status_dokter', ['Aktif', 'Tidak Aktif'])->default('Aktif')->index();
            $table->string('foto')->nullable();
            $table->decimal('rating', 2, 1)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dokter');
    }
};
