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
        Schema::create('jabatan_karyawans', function (Blueprint $table) {
            $table->id('jabatan_karyawan_id');
            $table->unsignedBigInteger('id_jabatan');
            $table->unsignedBigInteger('karyawan_id');
            $table->timestamps();

            $table->foreign('id_jabatan')->references('id_jabatan')->on('jabatans')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('karyawan_id')->references('karyawan_id')->on('karyawans')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jabatan_karyawans');
    }
};
