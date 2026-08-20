<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    protected function materials()
    {
        return ['Vàng 24K', 'Vàng 18K', 'Vàng 14K', 'Vàng 10K', 'Bạc', 'Bạch kim'];
    }

    protected function deleteStorageFile(?string $path): void
    {
        if (empty($path)) {
            return;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }

        $cleanPath = ltrim(str_replace(['/storage/', 'storage/'], '', $path), '/');

        if (Storage::disk('public')->exists($cleanPath)) {
            Storage::disk('public')->delete($cleanPath);
        }

        $fullPath = storage_path('app/public/' . $cleanPath);
        if (file_exists($fullPath) && is_file($fullPath)) {
            @unlink($fullPath);
        }
    }

    // Danh sách sản phẩm dành cho Admin
    public function index()
    {
        $products = Product::with(['category', 'variants', 'images'])->latest()->get();
        return view('admin.products.index', compact('products'));
    }

    // Form thêm sản phẩm (Admin)
    public function create()
    {
        $categories = Category::with('parent')->get();
        $materials  = $this->materials();
        return view('admin.products.create', compact('categories', 'materials'));
    }

    // Xử lý lưu sản phẩm mới (Admin)
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'sku'         => 'required|string|max:50|unique:products,sku',
            'name'        => 'required|string|max:255',
            'material'    => 'required|in:Vàng 24K,Vàng 18K,Vàng 14K,Vàng 10K,Bạc,Bạch kim',
            'weight'      => 'required|numeric|min:0',
            'gemstone'    => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'image'       => 'nullable|image|max:10240',
            'gallery_images.*' => 'nullable|image|max:10240',
            'variants'    => 'nullable|array',
        ]);

        $data = $request->except(['gallery_images', 'variants']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        if ($request->has('variants') && is_array($request->variants)) {
            $totalVariantStock = 0;
            $hasValidVariant = false;
            foreach ($request->variants as $v) {
                if (!empty($v['size'])) {
                    $totalVariantStock += (int)($v['stock'] ?? 0);
                    $hasValidVariant = true;
                }
            }
            if ($hasValidVariant) {
                $data['stock'] = $totalVariantStock;
            }
        }

        $product = Product::create($data);

        if ($request->hasFile('gallery_images')) {
            $sort = 0;
            foreach ($request->file('gallery_images') as $file) {
                $path = $file->store('products/gallery', 'public');
                $product->images()->create([
                    'image_path' => $path,
                    'sort_order' => $sort++,
                ]);
            }
        }

        if ($request->has('variants') && is_array($request->variants)) {
            foreach ($request->variants as $vData) {
                if (!empty($vData['size'])) {
                    $product->variants()->create([
                        'size'  => trim($vData['size']),
                        'sku'   => $vData['sku'] ?? null,
                        'price' => !empty($vData['price']) ? $vData['price'] : null,
                        'stock' => isset($vData['stock']) ? (int)$vData['stock'] : 0,
                    ]);
                }
            }
        }

        return redirect()->route('admin.products.index')
                          ->with('success', 'Thêm sản phẩm thành công.');
    }

    // Chi tiết sản phẩm (Admin)
    public function show(Product $product)
    {
        $product->load(['category', 'variants', 'images']);
        return view('admin.products.show', compact('product'));
    }

    // Chi tiết sản phẩm dành cho Khách hàng bình thường (Normal User)
    public function show_normal(Product $product)
    {
        $product->load(['category', 'variants', 'images']);
        return view('products.show', compact('product'));
    }

    // Form sửa sản phẩm (Admin)
    public function edit(Product $product)
    {
        $product->load(['category.parent', 'variants', 'images']);
        $categories = Category::with('parent')->get();
        $materials  = $this->materials();
        return view('admin.products.edit', compact('product', 'categories', 'materials'));
    }

    // Cập nhật sản phẩm (Admin)
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'sku'         => 'required|string|max:50|unique:products,sku,' . $product->id,
            'name'        => 'required|string|max:255',
            'material'    => 'required|in:Vàng 24K,Vàng 18K,Vàng 14K,Vàng 10K,Bạc,Bạch kim',
            'weight'      => 'required|numeric|min:0',
            'gemstone'    => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'image'       => 'nullable|image|max:10240',
            'gallery_images.*' => 'nullable|image|max:10240',
            'variants'    => 'nullable|array',
        ]);

        $data = $request->except(['gallery_images', 'delete_gallery_images', 'remove_image', 'variants']);

        // 1. Khi đổi ảnh đại diện mới: Xóa file ảnh cũ
        if ($request->hasFile('image')) {
            $this->deleteStorageFile($product->image);
            $data['image'] = $request->file('image')->store('products', 'public');
        } elseif ($request->has('remove_image')) {
            $this->deleteStorageFile($product->image);
            $data['image'] = null;
        }

        // 2. Xóa các ảnh phụ được chọn
        if ($request->has('delete_gallery_images') && is_array($request->delete_gallery_images)) {
            $imagesToDelete = ProductImage::where('product_id', $product->id)
                ->whereIn('id', $request->delete_gallery_images)
                ->get();

            foreach ($imagesToDelete as $img) {
                $this->deleteStorageFile($img->image_path);
                $img->delete();
            }
        }

        // 3. Tải thêm ảnh phụ mới
        if ($request->hasFile('gallery_images')) {
            $currentSort = $product->images()->max('sort_order') ?? 0;
            foreach ($request->file('gallery_images') as $file) {
                $path = $file->store('products/gallery', 'public');
                $product->images()->create([
                    'image_path' => $path,
                    'sort_order' => ++$currentSort,
                ]);
            }
        }

        // 4. Đồng bộ Size variants
        $submittedVariantIds = [];
        if ($request->has('variants') && is_array($request->variants)) {
            $totalVariantStock = 0;
            $hasValidVariant = false;
            foreach ($request->variants as $vData) {
                if (!empty($vData['size'])) {
                    $vId = $vData['id'] ?? null;
                    $attrs = [
                        'size'  => trim($vData['size']),
                        'sku'   => $vData['sku'] ?? null,
                        'price' => !empty($vData['price']) ? $vData['price'] : null,
                        'stock' => isset($vData['stock']) ? (int)$vData['stock'] : 0,
                    ];
                    $totalVariantStock += $attrs['stock'];
                    $hasValidVariant = true;

                    if ($vId && $variant = ProductVariant::where('product_id', $product->id)->find($vId)) {
                        $variant->update($attrs);
                        $submittedVariantIds[] = $variant->id;
                    } else {
                        $newVariant = $product->variants()->create($attrs);
                        $submittedVariantIds[] = $newVariant->id;
                    }
                }
            }
            if ($hasValidVariant) {
                $data['stock'] = $totalVariantStock;
            }
        }

        $product->variants()->whereNotIn('id', $submittedVariantIds)->delete();
        $product->update($data);

        return redirect()->route('admin.products.index')
                          ->with('success', 'Cập nhật sản phẩm thành công.');
    }

    // Xóa sản phẩm (Admin)
    public function destroy(Product $product)
    {
        $this->deleteStorageFile($product->image);
        foreach ($product->images as $img) {
            $this->deleteStorageFile($img->image_path);
        }
        $product->delete();

        return redirect()->route('admin.products.index')
                          ->with('success', 'Xóa sản phẩm thành công.');
    }
}
