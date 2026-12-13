<?php

namespace Tests\Feature;

use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(ProductSeeder::class);
    }

    public function test_welcome_page_can_be_opened_without_login(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Selamat Datang di', false);
        $response->assertSee('Temukan Gadget Impianmu.');
        $response->assertSee('Jelajahi Katalog');
        $response->assertSee('iPhone 15 Pro Max 256GB');
    }

    public function test_catalog_can_be_opened_without_login_and_shows_all_products(): void
    {
        $response = $this->get('/katalog');

        $response->assertOk();
        $response->assertSee('Semua Produk');
        $response->assertSee('iPhone 15 Pro Max 256GB');
        $response->assertSee('Samsung Galaxy S24 Ultra 512GB');
        $response->assertSee('MacBook Air 13&quot; M3 256GB', false);
        $response->assertSee('Lenovo LOQ 15 RTX 4050');
    }

    public function test_search_filters_products_by_name(): void
    {
        $response = $this->get('/katalog?q=MacBook');

        $response->assertOk();
        $response->assertSee('MacBook Air 13&quot; M3 256GB', false);
        $response->assertDontSee('Samsung Galaxy S24 Ultra 512GB');
        $response->assertDontSee('iPhone 13 128GB');
    }

    public function test_search_filters_products_by_brand(): void
    {
        $response = $this->get('/katalog?q=Apple');

        $response->assertOk();
        $response->assertSee('iPhone 15 Pro Max 256GB');
        $response->assertSee('MacBook Air 13&quot; M3 256GB', false);
        $response->assertDontSee('Xiaomi 14 256GB');
    }

    public function test_category_filter_only_shows_selected_category(): void
    {
        $response = $this->get('/katalog?kategori=laptop');

        $response->assertOk();
        $response->assertSee('MacBook Air 13&quot; M3 256GB', false);
        $response->assertSee('Lenovo LOQ 15 RTX 4050');
        $response->assertDontSee('iPhone 15 Pro Max 256GB');
        $response->assertDontSee('Xiaomi 14 256GB');
    }

    public function test_search_and_category_filter_can_be_combined(): void
    {
        $response = $this->get('/katalog?q=iPhone&kategori=laptop');

        $response->assertOk();
        $response->assertSee('Produk tidak ditemukan');
    }

    public function test_product_detail_shows_specs_iphone_info_and_whatsapp_link(): void
    {
        $response = $this->get('/katalog/iphone-13-128gb');

        $response->assertOk();
        $response->assertSee('iPhone 13 128GB');
        $response->assertSee('Rp 8.999.000');
        $response->assertSee('Apple A15 Bionic');
        $response->assertSee('Informasi unit iPhone');
        $response->assertSee('Second');
        $response->assertSee('88%');
        $response->assertSee('Hubungi via WhatsApp');
        $response->assertSee('https://wa.me/6285185621387', false);
    }

    public function test_unknown_product_returns_not_found(): void
    {
        $this->get('/katalog/produk-tidak-ada')->assertNotFound();
    }

    public function test_static_pages_can_be_opened(): void
    {
        $this->get('/tentang')->assertOk()->assertSee('Tentang Kami');
        $this->get('/kontak')->assertOk()->assertSee('WhatsApp Sales');
    }
}
