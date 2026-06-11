<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_pengganti', function (Blueprint $table) {

            $table->id();

            $table->string('id_jadwal', 20);

            // tentor yang izin
            $table->string('id_tentor_asli', 20);

            // tentor pengganti
            $table->string('id_tentor_pengganti', 20);

            $table->date('tanggal');

            $table->timestamps();

            $table->foreign('id_jadwal')
                ->references('id_jadwal')
                ->on('jadwal')
                ->onDelete('cascade');

            $table->foreign('id_tentor_asli')
                ->references('id_tentor')
                ->on('tentor')
                ->onDelete('cascade');

            $table->foreign('id_tentor_pengganti')
                ->references('id_tentor')
                ->on('tentor')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_pengganti');
    }
};