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
        Schema::create('karyawans', function (Blueprint $table) {
            $table->integer('karyawan_id', true, true);

            $table->bigInteger('user_id', false, true)->index('userid')->constrained('users')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('perusahaan_id')->constrained('perusahaan')->onDelete('cascade')->onUpdate('cascade');

            $table->string('nama', 150)->nullable(false);
            $table->string('alamat', 50)->unique();
            $table->string('nip', 20); 
            $table->date('tanggal_lahir');
            $table->enum('', ['l', 'p']);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('karyawans');
    }
};
