<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Data contoh katalog MyGadget.
     * Semua produk di sini bisa diubah atau dihapus melalui panel admin.
     */
    public function run(): void
    {
        $products = [
            [
                'slug' => 'iphone-15-pro-max-256gb',
                'name' => 'iPhone 15 Pro Max 256GB',
                'category' => 'iphone',
                'brand' => 'Apple',
                'price' => 21499000,
                'image' => 'images/products/iphone-15-pro-max.jpg',
                'short_description' => 'Flagship titanium dengan chip A17 Pro dan kamera 48 MP.',
                'description' => 'iPhone 15 Pro Max memakai bodi titanium yang ringan namun kokoh. Chip A17 Pro menjaga performa tetap lancar untuk editing, gaming, dan multitasking. Kamera utama 48 MP dengan telefoto 5x membuat hasil foto tetap tajam di berbagai kondisi cahaya.',
                'specs' => [
                    'Layar' => '6,7 inci Super Retina XDR OLED, 120Hz',
                    'Chipset' => 'Apple A17 Pro',
                    'RAM' => '8 GB',
                    'Penyimpanan' => '256 GB',
                    'Kamera Utama' => '48 MP + 12 MP + 12 MP (telefoto 5x)',
                    'Kamera Depan' => '12 MP TrueDepth',
                    'Baterai' => '4441 mAh, fast charging 20W',
                    'Sistem Operasi' => 'iOS 17',
                ],
                'store_name' => 'MyGadget Official Store',
                'store_city' => 'Jakarta Selatan',
                'stock_status' => 'Tersedia',
                'is_featured' => true,
            ],
            [
                'slug' => 'iphone-13-128gb',
                'name' => 'iPhone 13 128GB',
                'category' => 'iphone',
                'brand' => 'Apple',
                'price' => 8999000,
                'image' => 'images/products/iphone-13.jpg',
                'short_description' => 'Pilihan iPhone paling seimbang untuk pemakaian harian.',
                'description' => 'iPhone 13 tetap menjadi pilihan populer karena performa chip A15 Bionic yang hemat daya dan kamera ganda 12 MP yang konsisten. Cocok untuk pengguna yang ingin masuk ekosistem Apple dengan harga lebih terjangkau.',
                'specs' => [
                    'Layar' => '6,1 inci Super Retina XDR OLED',
                    'Chipset' => 'Apple A15 Bionic',
                    'RAM' => '4 GB',
                    'Penyimpanan' => '128 GB',
                    'Kamera Utama' => '12 MP + 12 MP (ultrawide)',
                    'Kamera Depan' => '12 MP TrueDepth',
                    'Baterai' => '3240 mAh, pengisian 20W',
                    'Sistem Operasi' => 'iOS 17',
                ],
                'store_name' => 'MyGadget Official Store',
                'store_city' => 'Jakarta Selatan',
                'stock_status' => 'Terbatas',
                'is_featured' => false,
            ],
            [
                'slug' => 'samsung-galaxy-s24-ultra-512gb',
                'name' => 'Samsung Galaxy S24 Ultra 512GB',
                'category' => 'android',
                'brand' => 'Samsung',
                'price' => 20999000,
                'image' => 'images/products/galaxy-s24-ultra.jpg',
                'short_description' => 'Android flagship dengan S Pen dan kamera 200 MP.',
                'description' => 'Galaxy S24 Ultra dirancang untuk produktivitas dan fotografi. Layar QHD+ AMOLED 120Hz yang luas dipadukan dengan S Pen memudahkan mencatat dan menggambar. Kamera 200 MP menghasilkan detail tajam, sementara baterai 5000 mAh menemani aktivitas seharian.',
                'specs' => [
                    'Layar' => '6,8 inci QHD+ Dynamic AMOLED 2X, 120Hz',
                    'Chipset' => 'Snapdragon 8 Gen 3 for Galaxy',
                    'RAM' => '12 GB',
                    'Penyimpanan' => '512 GB',
                    'Kamera Utama' => '200 MP + 12 MP + 10 MP + 50 MP',
                    'Kamera Depan' => '12 MP',
                    'Baterai' => '5000 mAh, fast charging 45W',
                    'Sistem Operasi' => 'Android 14, One UI 6.1',
                ],
                'store_name' => 'MyGadget Official Store',
                'store_city' => 'Jakarta Selatan',
                'stock_status' => 'Tersedia',
                'is_featured' => true,
            ],
            [
                'slug' => 'xiaomi-14-256gb',
                'name' => 'Xiaomi 14 256GB',
                'category' => 'android',
                'brand' => 'Xiaomi',
                'price' => 10999000,
                'image' => 'images/products/xiaomi-14.jpg',
                'short_description' => 'Kompak, bertenaga, dengan kamera Leica 50 MP.',
                'description' => 'Xiaomi 14 hadir dalam bodi ringkas yang nyaman digenggam tanpa mengorbankan performa. Snapdragon 8 Gen 3 dan kamera Leica membuatnya cocok untuk pengguna yang aktif memotret dan membuat konten.',
                'specs' => [
                    'Layar' => '6,36 inci LTPO OLED, 120Hz',
                    'Chipset' => 'Snapdragon 8 Gen 3',
                    'RAM' => '12 GB',
                    'Penyimpanan' => '256 GB',
                    'Kamera Utama' => '50 MP Leica + 50 MP + 50 MP',
                    'Kamera Depan' => '32 MP',
                    'Baterai' => '4610 mAh, fast charging 90W',
                    'Sistem Operasi' => 'Android 14, HyperOS',
                ],
                'store_name' => 'MyGadget Official Store',
                'store_city' => 'Jakarta Selatan',
                'stock_status' => 'Tersedia',
                'is_featured' => false,
            ],
            [
                'slug' => 'macbook-air-13-m3-256gb',
                'name' => 'MacBook Air 13" M3 256GB',
                'category' => 'laptop',
                'brand' => 'Apple',
                'price' => 16499000,
                'image' => 'images/products/macbook-air-m3.jpg',
                'short_description' => 'Laptop tipis dan senyap untuk kuliah serta kerja harian.',
                'description' => 'MacBook Air M3 menawarkan bodi tipis tanpa kipas sehingga senyap saat digunakan. Chip M3 untuk pekerjaan ringan hingga menengah, layar Liquid Retina yang nyaman untuk membaca, serta daya tahan baterai hingga 18 jam.',
                'specs' => [
                    'Layar' => '13,6 inci Liquid Retina, 2560 x 1664',
                    'Chipset' => 'Apple M3, 8-core CPU',
                    'RAM' => '8 GB unified memory',
                    'Penyimpanan' => '256 GB SSD',
                    'Grafis' => '10-core GPU',
                    'Baterai' => 'Hingga 18 jam pemakaian',
                    'Berat' => '1,24 kg',
                    'Sistem Operasi' => 'macOS Sonoma',
                ],
                'store_name' => 'MyGadget Official Store',
                'store_city' => 'Jakarta Selatan',
                'stock_status' => 'Tersedia',
                'is_featured' => true,
            ],
            [
                'slug' => 'lenovo-loq-15-rtx-4050',
                'name' => 'Lenovo LOQ 15 RTX 4050',
                'category' => 'laptop',
                'brand' => 'Lenovo',
                'price' => 12999000,
                'image' => 'images/products/lenovo-loq-15.jpg',
                'short_description' => 'Laptop gaming pemula dengan RTX 4050 dan layar 144Hz.',
                'description' => 'Lenovo LOQ 15 menggabungkan prosesor Intel Core i5 generasi ke-13 dengan NVIDIA RTX 4050. Layar 144Hz membuat permainan terasa lebih halus, sedangkan sistem pendingin ganda menjaga suhu tetap stabil saat sesi panjang.',
                'specs' => [
                    'Layar' => '15,6 inci FHD IPS, 144Hz',
                    'Prosesor' => 'Intel Core i5-13450HX',
                    'RAM' => '16 GB DDR5',
                    'Penyimpanan' => '512 GB SSD NVMe',
                    'Grafis' => 'NVIDIA GeForce RTX 4050 6 GB',
                    'Baterai' => '60 Wh',
                    'Berat' => '2,38 kg',
                    'Sistem Operasi' => 'Windows 11 Home',
                ],
                'store_name' => 'MyGadget Official Store',
                'store_city' => 'Jakarta Selatan',
                'stock_status' => 'Pre-order',
                'is_featured' => false,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['slug' => $product['slug']],
                $product
            );
        }
    }
}
