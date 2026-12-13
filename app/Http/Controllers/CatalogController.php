<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = (string) $request->query('kategori', 'semua');

        $products = Product::query()
            ->search($search)
            ->ofCategory($category)
            ->orderByDesc('is_featured')
            ->orderBy('name')
            ->paginate(9)
            ->withQueryString();

        return view('catalog.index', [
            'products' => $products,
            'categories' => Category::labels(),
            'search' => $search,
            'category' => $category,
            'totalProducts' => Product::count(),
        ]);
    }

    public function show(Product $product): View
    {
        // Produk lain dari kategori yang sama untuk membantu pengunjung membandingkan.
        $relatedProducts = Product::where('category', $product->category)
            ->whereKeyNot($product->getKey())
            ->take(3)
            ->get();

        return view('catalog.show', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
        ]);
    }
}
