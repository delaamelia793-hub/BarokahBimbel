<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gaji', function (Blueprint $table) {
            $table->string('id_gaji', 20)->primary();
            $table->string('id_tentor', 20);
            $table->integer('bulan');
            $table->integer('tahun');
            $table->integer('total_hadir');
            $table->integer('total_gaji');
            $table->enum('status_pembayaran', ['menunggu','dibayar'])->default('menunggu');
            $table->timestamps();

            $table->foreign('id_tentor')
                  ->references('id_tentor')
                  ->on('tentor')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gaji');
    }
};
