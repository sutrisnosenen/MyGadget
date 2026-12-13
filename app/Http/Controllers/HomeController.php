<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\HomepageImage;
use App\Models\Product;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        // Produk pilihan yang tampil di halaman beranda.
        $featuredProducts = Product::where('is_featured', true)
            ->latest('id')
            ->take(3)
            ->get();

        // Jika belum ada produk unggulan, tampilkan produk terbaru.
        if ($featuredProducts->isEmpty()) {
            $featuredProducts = Product::latest('id')->take(3)->get();
        }

        $categories = Category::query()
            ->withCount('products')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $categoryCounts = $categories
            ->pluck('products_count', 'slug')
            ->all();

        return view('home', [
            'featuredProducts' => $featuredProducts,
            'categories' => $categories,
            'categoryCounts' => $categoryCounts,
            'totalProducts' => Product::count(),
            // Gambar visual halaman utama yang bisa diganti admin.
            'heroImageUrl' => HomepageImage::heroUrl(),
            'bannerImage' => HomepageImage::forSlot(HomepageImage::SLOT_BANNER),
            'galleryImages' => HomepageImage::gallery(),
        ]);
    }
}
