<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tentor', function (Blueprint $table) {
            $table->string('id_tentor', 20)->primary();
            $table->string('nama_tentor');
            $table->text('alamat');
            $table->string('no_hp');
            $table->string('foto_profil')->nullable();
            $table->enum('status_tentor', ['aktif','nonaktif'])->default('aktif');

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tentor');
    }
};
