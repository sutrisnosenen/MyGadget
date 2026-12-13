<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Hanya dipakai untuk produk kategori iPhone.
            $table->string('iphone_condition', 10)->nullable()->after('category');
            $table->string('iphone_unit', 10)->nullable()->after('iphone_condition');
            $table->unsignedTinyInteger('battery_health')->nullable()->after('iphone_unit');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['iphone_condition', 'iphone_unit', 'battery_health']);
        });
    }
};
