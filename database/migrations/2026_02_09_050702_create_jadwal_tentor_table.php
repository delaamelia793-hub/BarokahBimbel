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
        Schema::create('jadwal_tentor', function (Blueprint $table) {
            $table->string('id_tentor', 20);
            $table->string('id_jadwal', 20);
            $table->timestamps();

            $table->foreign('id_tentor')->references('id_tentor')->on('tentor')->onDelete('cascade');
            $table->foreign('id_jadwal')->references('id_jadwal')->on('jadwal')->onDelete('cascade');
            // Gunakan gabungan keduanya sebagai Primary Key agar data tidak ganda
            $table->primary(['id_jadwal', 'id_tentor']);
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_tentor');
    }
};
