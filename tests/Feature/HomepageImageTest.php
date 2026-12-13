<?php

namespace Tests\Feature;

use App\Models\HomepageImage;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HomepageImageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('homepage');
    }

    private function admin(): User
    {
        return User::factory()->create([
            'name' => 'Admin Tampilan',
            'email' => 'tampilan@test.test',
            'password' => 'password',
        ]);
    }

    private function image(string $name = 'hero-baru.jpg'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            $name,
            file_get_contents(public_path('images/products/iphone-13.jpg'))
        );
    }

    private function uploadedFile(string $path): string
    {
        return basename($path);
    }

    public function test_guest_cannot_open_homepage_image_manager(): void
    {
        $this->get('/admin/tampilan')->assertRedirect(route('admin.login'));
    }

    public function test_admin_sees_homepage_image_manager_with_default_hero(): void
    {
        $response = $this->actingAs($this->admin())->get('/admin/tampilan');

        $response->assertOk();
        $response->assertSee('Kelola Tampilan Website');
        $response->assertSee('Gambar Utama Hero Section');
        $response->assertSee('Banner Promosi');
        $response->assertSee('Gambar bawaan');
    }

    public function test_admin_can_replace_hero_image_and_homepage_uses_it(): void
    {
        $response = $this->actingAs($this->admin())
            ->post(route('admin.homepage.slot', 'hero'), ['image' => $this->image()]);

        $response->assertRedirect(route('admin.homepage.index'));
        $response->assertSessionHas('success');

        $hero = HomepageImage::forSlot('hero');
        $this->assertNotNull($hero);
        $this->assertStringStartsWith('images/homepage/', $hero->image);
        Storage::disk('homepage')->assertExists($this->uploadedFile($hero->image));

        $this->get('/')
            ->assertOk()
            ->assertSee($hero->url(), false)
            ->assertDontSee(asset('images/hero-gadgets.jpg'), false);
    }

    public function test_admin_can_add_banner_and_it_appears_on_homepage(): void
    {
        $this->actingAs($this->admin())->post(route('admin.homepage.slot', 'banner'), [
            'image' => $this->image('banner-promo.jpg'),
        ])->assertRedirect(route('admin.homepage.index'));

        $banner = HomepageImage::forSlot('banner');

        $this->assertNotNull($banner);
        $this->get('/')
            ->assertOk()
            ->assertSee($banner->url(), false)
            ->assertSee('promo-banner', false);
    }

    public function test_homepage_hides_banner_when_admin_has_not_uploaded_one(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee('promo-banner', false);
    }

    public function test_replacing_hero_deletes_the_old_file(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.homepage.slot', 'hero'), [
            'image' => $this->image('hero-lama.jpg'),
        ]);

        $first = HomepageImage::forSlot('hero');
        $oldFile = $this->uploadedFile($first->image);

        $this->actingAs($admin)->post(route('admin.homepage.slot', 'hero'), [
            'image' => $this->image('hero-baru.jpg'),
        ]);

        $fresh = HomepageImage::forSlot('hero');

        Storage::disk('homepage')->assertMissing($oldFile);
        Storage::disk('homepage')->assertExists($this->uploadedFile($fresh->image));
        $this->assertSame(1, HomepageImage::where('slot', 'hero')->count());
    }

    public function test_upload_rejects_invalid_file_type(): void
    {
        $response = $this->actingAs($this->admin())->post(route('admin.homepage.slot', 'hero'), [
            'image' => UploadedFile::fake()->createWithContent('catatan.txt', 'bukan gambar'),
        ]);

        $response->assertSessionHasErrors('image');
        $this->assertDatabaseCount('homepage_images', 0);
    }

    public function test_admin_can_add_update_and_delete_gallery_image(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.homepage.store'), [
            'title' => 'Suasana Toko',
            'image' => $this->image('toko.jpg'),
        ])->assertRedirect(route('admin.homepage.index'));

        $gallery = HomepageImage::gallery();
        $this->assertCount(1, $gallery);
        $this->assertNull($gallery->first()->slot);

        $this->get('/')
            ->assertOk()
            ->assertSee('Suasana Toko')
            ->assertSee($gallery->first()->url(), false);

        $oldFile = $this->uploadedFile($gallery->first()->image);

        $this->actingAs($admin)->put(route('admin.homepage.update', $gallery->first()), [
            'title' => 'Depan Toko',
            'image' => $this->image('toko-baru.jpg'),
        ])->assertRedirect(route('admin.homepage.index'));

        $updated = HomepageImage::gallery()->first();
        $this->assertSame('Depan Toko', $updated->title);
        Storage::disk('homepage')->assertMissing($oldFile);

        $this->actingAs($admin)->delete(route('admin.homepage.destroy', $updated))
            ->assertRedirect(route('admin.homepage.index'));

        $this->assertDatabaseCount('homepage_images', 0);
        Storage::disk('homepage')->assertMissing($this->uploadedFile($updated->image));
    }

    public function test_deleting_hero_restores_default_image(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.homepage.slot', 'hero'), [
            'image' => $this->image(),
        ]);

        $hero = HomepageImage::forSlot('hero');

        $this->actingAs($admin)->delete(route('admin.homepage.destroy', $hero))
            ->assertRedirect(route('admin.homepage.index'));

        $this->assertDatabaseCount('homepage_images', 0);

        $this->get('/')
            ->assertOk()
            ->assertSee(asset('images/hero-gadgets.jpg'), false);
    }

    public function test_changing_homepage_images_does_not_touch_product_photos(): void
    {
        $product = Product::create([
            'name' => 'iPhone Uji',
            'slug' => 'iphone-uji',
            'category' => 'iphone',
            'brand' => 'Apple',
            'price' => 9000000,
            'short_description' => 'Produk uji untuk memastikan foto produk aman.',
            'description' => 'Deskripsi produk uji.',
            'stock_status' => 'Tersedia',
            'image' => 'images/products/iphone-13.jpg',
            'specs' => [],
        ]);

        $this->actingAs($this->admin())->post(route('admin.homepage.slot', 'hero'), [
            'image' => $this->image(),
        ])->assertRedirect(route('admin.homepage.index'));

        $this->assertSame('images/products/iphone-13.jpg', $product->fresh()->image);
        $this->assertFileExists(public_path('images/products/iphone-13.jpg'));
    }
}
