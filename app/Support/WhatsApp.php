<?php

namespace App\Support;

use App\Models\Product;

/**
 * Membantu membuat tautan WhatsApp agar semua tombol memakai
 * nomor dan format pesan yang sama.
 */
class WhatsApp
{
    public static function number(): string
    {
        // Hanya ambil angka, lalu ubah awalan 0 menjadi 62.
        $number = preg_replace('/\D+/', '', (string) config('mygadget.whatsapp')) ?? '';

        if (str_starts_with($number, '0')) {
            $number = '62'.substr($number, 1);
        }

        return $number;
    }

    public static function link(?string $message = null): string
    {
        $url = 'https://wa.me/'.self::number();

        if ($message !== null && $message !== '') {
            $url .= '?text='.rawurlencode($message);
        }

        return $url;
    }

    public static function generalLink(): string
    {
        return self::link('Halo MyGadget, saya ingin bertanya tentang produk gadget yang tersedia.');
    }

    public static function productLink(Product $product): string
    {
        return self::link(
            'Halo MyGadget, saya tertarik dengan '.$product->name.' ('.$product->formatted_price.'). Apakah stoknya masih tersedia?'
        );
    }
}
