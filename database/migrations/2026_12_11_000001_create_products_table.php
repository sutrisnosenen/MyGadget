<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();

            // Nilai kategori: android, iphone, laptop
            $table->string('category', 20);
            $table->string('brand', 60);

            // Harga disimpan dalam rupiah tanpa desimal.
            $table->unsignedBigInteger('price');

            // Path gambar relatif terhadap folder public, contoh: images/products/iphone-13.jpg
            $table->string('image');

            $table->string('short_description', 180);
            $table->text('description');

            // Spesifikasi disimpan sebagai JSON: {"Layar": "6.1 inci", ...}
            $table->json('specs');

            $table->string('store_name');
            $table->string('store_city', 80);
            $table->string('stock_status', 30)->default('Tersedia');

            $table->boolean('is_featured')->default(false);

            $table->timestamps();

            $table->index('category');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
