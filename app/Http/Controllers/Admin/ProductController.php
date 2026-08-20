<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'variants', 'images'])->latest();

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $products = $query->paginate(15)->withQueryString();
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'sku' => 'nullable|string|max:100',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0|lte:price',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'variants' => 'nullable|array',
            'variants.*.size' => 'required_with:variants|string|max:50',
            'variants.*.sku' => 'nullable|string|max:100',
            'variants.*.price' => 'nullable|numeric|min:0',
            'variants.*.stock_quantity' => 'nullable|integer|min:0',
        ]);

        DB::beginTransaction();
        try {
            $product = new Product();
            $product->name = $request->name;
            $product->slug = Str::slug($request->name) . '-' . Str::lower(Str::random(5));
            $product->category_id = $request->category_id;
            $product->sku = $request->sku;
            $product->price = $request->price;
            $product->sale_price = $request->sale_price ?: null;
            $product->short_description = $request->short_description;
            $product->description = $request->description;
            $product->is_active = $request->has('is_active');
            $product->is_featured = $request->has('is_featured');

            // Upload Featured Image
            if ($request->hasFile('featured_image')) {
                $path = $request->file('featured_image')->store('products/featured', 'public');
                $product->featured_image = $path;
            }

            $product->save();

            // Handle Multiple Gallery Images
            if ($request->hasFile('gallery_images')) {
                $sort = 0;
                foreach ($request->file('gallery_images') as $imageFile) {
                    $path = $imageFile->store('products/gallery', 'public');
                    $product->images()->create([
                        'image_path' => $path,
                        'sort_order' => $sort++,
                        'is_primary' => false,
                    ]);
                }
            }

            // Handle Size Variants
            if ($request->has('variants') && is_array($request->variants)) {
                foreach ($request->variants as $variantData) {
                    if (!empty($variantData['size'])) {
                        $product->variants()->create([
                            'size' => trim($variantData['size']),
                            'sku' => $variantData['sku'] ?? null,
                            'price' => !empty($variantData['price']) ? $variantData['price'] : null,
                            'stock_quantity' => isset($variantData['stock_quantity']) ? (int) $variantData['stock_quantity'] : 0,
                            'is_active' => true,
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()->route('admin.products.index')->with('success', 'Đã thêm sản phẩm thành công cùng với phân loại size và nhiều ảnh!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Lỗi khi lưu sản phẩm: ' . $e->getMessage());
        }
    }

    public function edit(Product $product)
    {
        $product->load(['category', 'variants', 'images']);
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'sku' => 'nullable|string|max:100',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0|lte:price',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'variants' => 'nullable|array',
            'variants.*.size' => 'required_with:variants|string|max:50',
            'variants.*.sku' => 'nullable|string|max:100',
            'variants.*.price' => 'nullable|numeric|min:0',
            'variants.*.stock_quantity' => 'nullable|integer|min:0',
        ]);

        DB::beginTransaction();
        try {
            $product->name = $request->name;
            $product->category_id = $request->category_id;
            $product->sku = $request->sku;
            $product->price = $request->price;
            $product->sale_price = $request->sale_price ?: null;
            $product->short_description = $request->short_description;
            $product->description = $request->description;
            $product->is_active = $request->has('is_active');
            $product->is_featured = $request->has('is_featured');

            // Handle Featured Image Update
            if ($request->hasFile('featured_image')) {
                if ($product->featured_image && Storage::disk('public')->exists($product->featured_image)) {
                    Storage::disk('public')->delete($product->featured_image);
                }
                $path = $request->file('featured_image')->store('products/featured', 'public');
                $product->featured_image = $path;
            }

            $product->save();

            // Handle Deleting Old Gallery Images if requested
            if ($request->has('delete_gallery_images') && is_array($request->delete_gallery_images)) {
                $imagesToDelete = ProductImage::where('product_id', $product->id)
                    ->whereIn('id', $request->delete_gallery_images)
                    ->get();

                foreach ($imagesToDelete as $img) {
                    if (Storage::disk('public')->exists($img->image_path)) {
                        Storage::disk('public')->delete($img->image_path);
                    }
                    $img->delete();
                }
            }

            // Handle New Gallery Images Upload
            if ($request->hasFile('gallery_images')) {
                $currentMaxSort = $product->images()->max('sort_order') ?? 0;
                foreach ($request->file('gallery_images') as $imageFile) {
                    $path = $imageFile->store('products/gallery', 'public');
                    $product->images()->create([
                        'image_path' => $path,
                        'sort_order' => ++$currentMaxSort,
                        'is_primary' => false,
                    ]);
                }
            }

            // Sync Size Variants
            $submittedVariantIds = [];
            if ($request->has('variants') && is_array($request->variants)) {
                foreach ($request->variants as $variantData) {
                    if (!empty($variantData['size'])) {
                        $variantId = $variantData['id'] ?? null;
                        
                        $attributes = [
                            'size' => trim($variantData['size']),
                            'sku' => $variantData['sku'] ?? null,
                            'price' => !empty($variantData['price']) ? $variantData['price'] : null,
                            'stock_quantity' => isset($variantData['stock_quantity']) ? (int) $variantData['stock_quantity'] : 0,
                            'is_active' => true,
                        ];

                        if ($variantId && $variant = ProductVariant::where('product_id', $product->id)->find($variantId)) {
                            $variant->update($attributes);
                            $submittedVariantIds[] = $variant->id;
                        } else {
                            $newVariant = $product->variants()->create($attributes);
                            $submittedVariantIds[] = $newVariant->id;
                        }
                    }
                }
            }

            // Delete variants that were removed from the form
            $product->variants()->whereNotIn('id', $submittedVariantIds)->delete();

            DB::commit();

            return redirect()->route('admin.products.index')->with('success', 'Đã cập nhật sản phẩm thành công!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Lỗi khi cập nhật sản phẩm: ' . $e->getMessage());
        }
    }

    public function destroy(Product $product)
    {
        // Delete featured image
        if ($product->featured_image && Storage::disk('public')->exists($product->featured_image)) {
            Storage::disk('public')->delete($product->featured_image);
        }

        // Delete all gallery images
        foreach ($product->images as $img) {
            if ($img->image_path && Storage::disk('public')->exists($img->image_path)) {
                Storage::disk('public')->delete($img->image_path);
            }
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Đã xóa sản phẩm thành công!');
    }

    public function deleteImage(Request $request, $id)
    {
        $image = ProductImage::findOrFail($id);
        if (Storage::disk('public')->exists($image->image_path)) {
            Storage::disk('public')->delete($image->image_path);
        }
        $image->delete();

        return response()->json(['success' => true, 'message' => 'Đã xóa ảnh thành công!']);
    }
}
