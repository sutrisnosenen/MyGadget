<?php

namespace App\Http\Controllers;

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

        $categoryCounts = [
            'android' => Product::where('category', 'android')->count(),
            'iphone' => Product::where('category', 'iphone')->count(),
            'laptop' => Product::where('category', 'laptop')->count(),
        ];

        return view('home', [
            'featuredProducts' => $featuredProducts,
            'categoryCounts' => $categoryCounts,
            'totalProducts' => Product::count(),
        ]);
    }
}
