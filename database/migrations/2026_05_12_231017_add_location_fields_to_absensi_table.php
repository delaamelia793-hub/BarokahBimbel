<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('absensi', function (Blueprint $table) {

            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();

            $table->integer('jarak')->nullable();

            $table->enum('status_lokasi', [
                'sesuai',
                'diluar_area'
            ])->default('diluar_area');

        });
    }

    public function down(): void
    {
        Schema::table('absensi', function (Blueprint $table) {

            $table->dropColumn([
                'latitude',
                'longitude',
                'jarak',
                'status_lokasi'
            ]);

        });
    }
};