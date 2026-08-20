<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalVariants = ProductVariant::count();
        $totalStock = ProductVariant::sum('stock_quantity');
        $outOfStockCount = Product::whereDoesntHave('variants', function ($q) {
            $q->where('stock_quantity', '>', 0);
        })->count();

        $recentProducts = Product::with(['category', 'variants', 'images'])->latest()->take(6)->get();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalVariants',
            'totalStock',
            'outOfStockCount',
            'recentProducts'
        ));
    }
}
