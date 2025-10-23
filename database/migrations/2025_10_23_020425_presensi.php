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
        Schema::create('presensi', function (Blueprint $table) {
            $table->id('id_presensi');
            
            // Relasi ke tabel karyawan
            $table->foreignId('karyawan_id')
                ->constrained('karyawans')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            // Kolom presensi
            $table->date('tanggal')->nullable(false);
            $table->time('waktu_masuk')->nullable();
            $table->time('waktu_pulang')->nullable();

            // Data tambahan lokasi & bukti
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->string('foto_masuk', 100)->nullable();
            $table->string('foto_pulang', 100)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presensi');
    }
};