<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * MyGadget adalah katalog pribadi sales promoter, bukan website satu toko.
     * Informasi toko tidak lagi diwajibkan pada produk.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('store_name', 100)->nullable()->change();
            $table->string('store_city', 80)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('store_name', 100)->nullable(false)->change();
            $table->string('store_city', 80)->nullable(false)->change();
        });
    }
};
