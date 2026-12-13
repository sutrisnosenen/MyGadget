<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Status stok diseragamkan menjadi Tersedia, Pre-order, dan Habis.
     * Data lama "Terbatas" diubah menjadi "Tersedia".
     */
    public function up(): void
    {
        DB::table('products')
            ->where('stock_status', 'Terbatas')
            ->update(['stock_status' => 'Tersedia']);
    }

    public function down(): void
    {
        // Tidak dikembalikan karena status lama tidak lagi dipakai aplikasi.
    }
};
