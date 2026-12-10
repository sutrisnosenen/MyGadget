<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class AdminProductTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create([
            'name' => 'Admin Pengujian',
            'email' => 'admin@test.test',
            'password' => 'password',
        ]);
    }

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get('/admin/products')->assertRedirect(route('admin.login'));
    }

    public function test_admin_login_page_can_be_opened(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee('Masuk ke akun admin');
    }

    public function test_admin_can_login_with_correct_credentials(): void
    {
        $admin = $this->admin();

        $response = $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.products.index'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_admin_cannot_login_with_wrong_password(): void
    {
        $admin = $this->admin();

        $this->from('/admin/login')->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'password-salah',
        ])->assertRedirect('/admin/login');

        $this->assertGuest();
    }

    public function test_admin_can_create_product_with_specs_and_image(): void
    {
        // Gunakan salinan isi gambar agar foto contoh di folder public tidak ikut berpindah.
        $upload = UploadedFile::fake()->createWithContent(
            'foto-uji.jpg',
            file_get_contents(public_path('images/products/iphone-13.jpg'))
        );

        $response = $this->actingAs($this->admin())->post('/admin/products', [
            'name' => 'Produk Uji Coba',
            'category' => 'android',
            'brand' => 'Merek Uji',
            'price' => 5000000,
            'short_description' => 'Deskripsi singkat untuk pengujian.',
            'description' => 'Deskripsi lengkap produk untuk kebutuhan pengujian otomatis.',
            'store_name' => 'MyGadget Official Store',
            'store_city' => 'Jakarta Selatan',
            'stock_status' => 'Tersedia',
            'is_featured' => '1',
            'spec_labels' => ['Layar', 'RAM'],
            'spec_values' => ['6,1 inci OLED', '8 GB'],
            'image' => $upload,
        ]);

        $response->assertRedirect(route('admin.products.index'));

        $product = Product::where('slug', 'produk-uji-coba')->first();

        $this->assertNotNull($product);
        $this->assertSame(['Layar' => '6,1 inci OLED', 'RAM' => '8 GB'], $product->specs);
        $this->assertTrue($product->is_featured);
        $this->assertFileExists(public_path($product->image));

        File::delete(public_path($product->image));
    }

    public function test_admin_can_update_product_without_changing_image(): void
    {
        $product = Product::create([
            'name' => 'Produk Lama',
            'slug' => 'produk-lama',
            'category' => 'laptop',
            'brand' => 'Merek Lama',
            'price' => 7000000,
            'image' => 'images/products/macbook-air-m3.jpg',
            'short_description' => 'Deskripsi singkat produk lama.',
            'description' => 'Deskripsi lengkap produk lama untuk pengujian.',
            'specs' => ['RAM' => '8 GB'],
            'store_name' => 'MyGadget Official Store',
            'store_city' => 'Jakarta Selatan',
            'stock_status' => 'Tersedia',
        ]);

        $response = $this->actingAs($this->admin())->put('/admin/products/'.$product->slug, [
            'name' => 'Produk Baru',
            'category' => 'laptop',
            'brand' => 'Merek Baru',
            'price' => 8500000,
            'short_description' => 'Deskripsi singkat produk baru.',
            'description' => 'Deskripsi lengkap produk baru untuk pengujian.',
            'store_name' => 'MyGadget Official Store',
            'store_city' => 'Bandung',
            'stock_status' => 'Terbatas',
            'spec_labels' => ['RAM'],
            'spec_values' => ['16 GB'],
        ]);

        $response->assertRedirect(route('admin.products.index'));

        $product->refresh();

        $this->assertSame('Produk Baru', $product->name);
        $this->assertSame('produk-baru', $product->slug);
        $this->assertSame(8500000, $product->price);
        $this->assertSame('images/products/macbook-air-m3.jpg', $product->image);
        $this->assertSame(['RAM' => '16 GB'], $product->specs);
    }

    public function test_admin_can_delete_product(): void
    {
        $product = Product::create([
            'name' => 'Produk Dihapus',
            'slug' => 'produk-dihapus',
            'category' => 'iphone',
            'brand' => 'Apple',
            'price' => 9000000,
            'image' => 'images/products/iphone-13.jpg',
            'short_description' => 'Produk yang akan dihapus.',
            'description' => 'Deskripsi produk yang akan dihapus pada pengujian.',
            'specs' => [],
            'store_name' => 'MyGadget Official Store',
            'store_city' => 'Jakarta Selatan',
            'stock_status' => 'Tersedia',
        ]);

        $response = $this->actingAs($this->admin())->delete('/admin/products/'.$product->slug);

        $response->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseMissing('products', ['id' => $product->id]);

        // Foto contoh bawaan tidak boleh ikut terhapus.
        $this->assertFileExists(public_path('images/products/iphone-13.jpg'));
    }

    public function test_product_requires_mandatory_fields_when_created(): void
    {
        $response = $this->actingAs($this->admin())->post('/admin/products', [
            'name' => '',
        ]);

        $response->assertSessionHasErrors(['name', 'category', 'price', 'description']);
    }

    public function test_image_is_required_when_all_other_fields_are_valid(): void
    {
        $response = $this->actingAs($this->admin())->post('/admin/products', [
            'name' => 'Produk Tanpa Foto',
            'category' => 'android',
            'brand' => 'Merek Uji',
            'price' => 5000000,
            'short_description' => 'Deskripsi singkat produk tanpa foto.',
            'description' => 'Deskripsi lengkap produk tanpa foto untuk pengujian.',
            'store_name' => 'MyGadget Official Store',
            'store_city' => 'Jakarta Selatan',
            'stock_status' => 'Tersedia',
        ]);

        $response->assertSessionHasErrors(['image']);
        $this->assertDatabaseMissing('products', ['name' => 'Produk Tanpa Foto']);
    }
}
