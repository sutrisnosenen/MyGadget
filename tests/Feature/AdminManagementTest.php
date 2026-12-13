<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class AdminManagementTest extends TestCase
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

    private function productPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Produk Uji',
            'category' => 'android',
            'brand' => 'Merek Uji',
            'price' => 5000000,
            'short_description' => 'Deskripsi singkat produk uji.',
            'description' => 'Deskripsi lengkap produk uji untuk pengujian otomatis.',
            'stock_status' => 'Tersedia',
        ], $overrides);
    }

    private function fakeImage(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            'foto-uji.jpg',
            file_get_contents(public_path('images/products/iphone-13.jpg'))
        );
    }

    public function test_guest_cannot_open_admin_dashboard(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
    }

    public function test_admin_dashboard_shows_summary(): void
    {
        $this->seed(ProductSeeder::class);

        $response = $this->actingAs($this->admin())->get('/admin');

        $response->assertOk();
        $response->assertSee('Total produk');
        $response->assertSee('Produk tersedia');
        $response->assertSee('Produk habis');
        $response->assertSee('Produk terbaru');
    }

    public function test_admin_can_create_and_update_category(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/categories', [
            'name' => 'Tablet',
            'sort_order' => 4,
        ])->assertRedirect(route('admin.categories.index'));

        $category = Category::where('name', 'Tablet')->firstOrFail();

        $this->assertSame('tablet', $category->slug);

        $this->actingAs($admin)->put('/admin/categories/'.$category->id, [
            'name' => 'Tablet & iPad',
            'sort_order' => 5,
        ])->assertRedirect(route('admin.categories.index'));

        $category->refresh();
        $this->assertSame('Tablet & iPad', $category->name);
        $this->assertSame('tablet', $category->slug);
    }

    public function test_category_used_by_products_cannot_be_deleted(): void
    {
        $this->seed(ProductSeeder::class);

        $android = Category::where('slug', 'android')->firstOrFail();

        $this->actingAs($this->admin())
            ->delete('/admin/categories/'.$android->id)
            ->assertSessionHasErrors('category');

        $this->assertDatabaseHas('categories', ['id' => $android->id]);
    }

    public function test_unused_category_can_be_deleted(): void
    {
        $category = Category::create(['slug' => 'kategori-kosong', 'name' => 'Kategori Kosong', 'sort_order' => 9]);

        $this->actingAs($this->admin())
            ->delete('/admin/categories/'.$category->id)
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_admin_can_update_whatsapp_number_and_catalog_uses_it(): void
    {
        $this->seed(ProductSeeder::class);

        $this->actingAs($this->admin())->put('/admin/pengaturan', [
            'whatsapp_number' => '0812-3456-7890',
        ])->assertRedirect(route('admin.settings.edit'));

        $this->assertSame('6281234567890', Setting::get('whatsapp_number'));

        $this->get('/katalog/iphone-13-128gb')
            ->assertOk()
            ->assertSee('https://wa.me/6281234567890', false);
    }

    public function test_invalid_whatsapp_number_is_rejected(): void
    {
        $this->actingAs($this->admin())->put('/admin/pengaturan', [
            'whatsapp_number' => '12345',
        ])->assertSessionHasErrors('whatsapp_number');

        $this->assertNull(Setting::get('whatsapp_number'));
    }

    public function test_iphone_second_requires_battery_health(): void
    {
        $response = $this->actingAs($this->admin())->post('/admin/products', $this->productPayload([
            'name' => 'iPhone Second Uji',
            'category' => 'iphone',
            'iphone_condition' => 'Second',
            'iphone_unit' => 'iBox',
            'image' => $this->fakeImage(),
        ]));

        $response->assertSessionHasErrors('battery_health');
        $this->assertDatabaseMissing('products', ['name' => 'iPhone Second Uji']);
    }

    public function test_iphone_new_can_be_saved_without_battery_health(): void
    {
        $response = $this->actingAs($this->admin())->post('/admin/products', $this->productPayload([
            'name' => 'iPhone New Uji',
            'category' => 'iphone',
            'iphone_condition' => 'New',
            'iphone_unit' => 'Inter',
            'image' => $this->fakeImage(),
        ]));

        $response->assertRedirect(route('admin.products.index'));

        $product = Product::where('name', 'iPhone New Uji')->firstOrFail();

        $this->assertSame('New', $product->iphone_condition);
        $this->assertSame('Inter', $product->iphone_unit);
        $this->assertNull($product->battery_health);

        File::delete(public_path($product->image));
    }

    public function test_iphone_details_are_cleared_for_non_iphone_product(): void
    {
        $response = $this->actingAs($this->admin())->post('/admin/products', $this->productPayload([
            'name' => 'Android Uji',
            'category' => 'android',
            'iphone_condition' => 'Second',
            'iphone_unit' => 'iBox',
            'battery_health' => 85,
            'image' => $this->fakeImage(),
        ]));

        $response->assertRedirect(route('admin.products.index'));

        $product = Product::where('name', 'Android Uji')->firstOrFail();

        $this->assertNull($product->iphone_condition);
        $this->assertNull($product->iphone_unit);
        $this->assertNull($product->battery_health);

        File::delete(public_path($product->image));
    }
}
