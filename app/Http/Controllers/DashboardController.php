<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCategories     = Category::count();
        $totalProducts       = Product::count();
        $totalInventoryValue = Product::sum(DB::raw('price * stock'));
        $lowStockProducts    = Product::with('category')->where('stock', '<', 5)->orderBy('stock')->get();
        $recentProducts      = Product::with(['category', 'variants', 'images'])->latest()->take(5)->get();

        return view('dashboard.index', compact(
            'totalCategories',
            'totalProducts',
            'totalInventoryValue',
            'lowStockProducts',
            'recentProducts'
        ));
    }
}
