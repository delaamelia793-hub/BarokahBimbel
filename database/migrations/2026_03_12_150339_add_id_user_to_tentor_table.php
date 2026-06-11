<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('tentor', function (Blueprint $table) {
            $table->unsignedBigInteger('id_user')->nullable()->after('id_tentor');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tentor', function (Blueprint $table) {
            //
        });
    }
};
