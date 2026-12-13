<?php

namespace App\Support;

use App\Models\Product;
use App\Models\Setting;

/**
 * Membantu membuat tautan WhatsApp agar semua tombol memakai
 * nomor dan format pesan yang sama.
 */
class WhatsApp
{
    public static function number(): string
    {
        // Nomor dapat diubah admin dari halaman Pengaturan; config menjadi cadangan.
        $number = preg_replace('/\D+/', '', (string) Setting::get('whatsapp_number', config('mygadget.whatsapp'))) ?? '';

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

    /** Nomor rapi untuk ditampilkan, contoh: 6285185621387. */
    public static function display(): string
    {
        return self::number();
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
