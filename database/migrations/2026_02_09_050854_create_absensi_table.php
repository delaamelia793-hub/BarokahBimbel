<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absensi', function (Blueprint $table) {
            $table->string('id_absensi', 20)->primary();
            $table->string('id_tentor', 20);
            $table->string('id_jadwal', 20);
            $table->date('tanggal');
            $table->time('jam_masuk');
            $table->string('foto_bukti')->nullable();
            $table->enum('status', ['menunggu','valid','ditolak'])->default('menunggu');
            $table->timestamps();

            $table->foreign('id_tentor')
                  ->references('id_tentor')
                  ->on('tentor')
                  ->onDelete('cascade');
            
            $table->foreign('id_jadwal')
                  ->references('id_jadwal')
                  ->on('jadwal')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensi');
    }
};
