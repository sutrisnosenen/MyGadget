<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 40)->unique();
            $table->string('name', 80);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // Kategori bawaan. Produk menyimpan slug kategori pada kolom products.category.
        $now = now();

        DB::table('categories')->insert([
            ['slug' => 'android', 'name' => 'Smartphone Android', 'sort_order' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['slug' => 'iphone', 'name' => 'iPhone', 'sort_order' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['slug' => 'laptop', 'name' => 'Laptop', 'sort_order' => 3, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
