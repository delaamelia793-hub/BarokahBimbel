<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cuti', function (Blueprint $table) {

            $table->string('id_jadwal')->nullable()->after('id_tentor');
            $table->string('id_tentor_pengganti')->nullable()->after('id_jadwal');

        });
    }

    public function down(): void
    {
        Schema::table('cuti', function (Blueprint $table) {

            $table->dropColumn([
                'id_jadwal',
                'id_tentor_pengganti'
            ]);

        });
    }
};