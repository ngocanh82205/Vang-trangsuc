<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalCategories     = Category::count();
        $totalProducts       = Product::count();
        $totalUsers          = User::count();
        $totalInventoryValue = Product::sum(DB::raw('price * stock'));
        $lowStockProducts    = Product::with('category')->where('stock', '<', 5)->orderBy('stock')->get();
        $recentProducts      = Product::with(['category', 'variants', 'images'])->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalCategories',
            'totalProducts',
            'totalUsers',
            'totalInventoryValue',
            'lowStockProducts',
            'recentProducts'
        ));
    }

    public function products()
    {
        return app(ProductController::class)->index();
    }

    public function categories()
    {
        return app(CategoryController::class)->index();
    }

    public function users()
    {
        return app(UserController::class)->index(request());
    }
}
