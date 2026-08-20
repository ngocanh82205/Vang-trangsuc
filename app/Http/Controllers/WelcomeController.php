<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category.parent', 'variants', 'images']);

        $selectedCategory = null;
        if ($request->filled('category_id')) {
            $catId = $request->category_id;
            $selectedCategory = Category::with('children.children')->find($catId);
            if ($selectedCategory) {
                $allCatIds = collect([$selectedCategory->id]);
                foreach ($selectedCategory->children as $child) {
                    $allCatIds->push($child->id);
                    foreach ($child->children as $subChild) {
                        $allCatIds->push($subChild->id);
                    }
                }
                $query->whereIn('category_id', $allCatIds);
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('gemstone', 'like', "%{$search}%");
            });
        }

        $products = $query->latest()->paginate(8)->withQueryString();
        $parentCategories = Category::whereNull('parent_id')->with('children.children')->get();

        return view('welcome', compact('products', 'parentCategories', 'selectedCategory'));
    }
}
