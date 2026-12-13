<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('homepage_images', function (Blueprint $table) {
            $table->id();

            // 'hero' dan 'banner' adalah slot tetap. NULL berarti gambar
            // tambahan pada galeri halaman utama.
            $table->string('slot', 40)->nullable()->unique();

            $table->string('title', 80);
            $table->string('image', 255);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['slot', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('homepage_images');
    }
};
