<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gaji', function (Blueprint $table) {

            $table->enum('status_pembayaran', ['menunggu','dibayar','diterima'])
                  ->default('menunggu')
                  ->change();


            $table->timestamp('tanggal_diterima')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('gaji', function (Blueprint $table) {

            // balik ke semula
            $table->enum('status_pembayaran', ['menunggu','dibayar'])
                  ->default('menunggu')
                  ->change();

            $table->dropColumn('tanggal_diterima');
        });
    }
};