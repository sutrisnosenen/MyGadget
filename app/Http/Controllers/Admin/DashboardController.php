<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'productCount' => Product::count(),
            'categoryCount' => Category::count(),
            'availableCount' => Product::where('stock_status', 'Tersedia')->count(),
            'outOfStockCount' => Product::where('stock_status', 'Habis')->count(),
            'latestProducts' => Product::latest('id')->take(5)->get(),
        ]);
    }
}
