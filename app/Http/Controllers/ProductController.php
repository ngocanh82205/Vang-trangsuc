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

        // Ignore external HTTP URLs
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }

        // Clean path to match public disk root (e.g. 'products/filename.jpg')
        $cleanPath = ltrim(str_replace(['/storage/', 'storage/'], '', $path), '/');

        // Delete via Laravel Storage Disk
        if (Storage::disk('public')->exists($cleanPath)) {
            Storage::disk('public')->delete($cleanPath);
        }

        // Direct fallback deletion on disk if file still exists
        $fullPath = storage_path('app/public/' . $cleanPath);
        if (file_exists($fullPath) && is_file($fullPath)) {
            @unlink($fullPath);
        }
    }

    public function index()
    {
        $products = Product::with(['category', 'variants', 'images'])->latest()->get();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        $materials  = $this->materials();
        return view('products.create', compact('categories', 'materials'));
    }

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

        // Upload main image
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        // Calculate total stock from variants if variants are added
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

        // Upload and save Multiple Gallery Images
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

        // Save Size Variants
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

        return redirect()->route('products.index')
                          ->with('success', 'Thêm sản phẩm trang sức thành công (đã lưu size và album ảnh).');
    }

    public function show(Product $product)
    {
        $product->load(['category', 'variants', 'images']);
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $product->load(['category', 'variants', 'images']);
        $categories = Category::all();
        $materials  = $this->materials();
        return view('products.edit', compact('product', 'categories', 'materials'));
    }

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

        // 1. Khi đổi ảnh đại diện mới: XÓA TRIỆT ĐỂ ẢNH CŨ trên ổ đĩa
        if ($request->hasFile('image')) {
            $this->deleteStorageFile($product->image);
            $data['image'] = $request->file('image')->store('products', 'public');
        } elseif ($request->has('remove_image')) {
            // Người dùng yêu cầu xóa ảnh đại diện
            $this->deleteStorageFile($product->image);
            $data['image'] = null;
        }

        // 2. Xóa các ảnh phụ (Gallery) được tích chọn xóa
        if ($request->has('delete_gallery_images') && is_array($request->delete_gallery_images)) {
            $imagesToDelete = ProductImage::where('product_id', $product->id)
                ->whereIn('id', $request->delete_gallery_images)
                ->get();

            foreach ($imagesToDelete as $img) {
                $this->deleteStorageFile($img->image_path);
                $img->delete();
            }
        }

        // 3. Tải thêm các ảnh phụ mới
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

        // 4. Đồng bộ phân loại Size số & Tồn kho từng size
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

        // Xóa các size bị loại bỏ khỏi form
        $product->variants()->whereNotIn('id', $submittedVariantIds)->delete();

        // Cập nhật thông tin sản phẩm
        $product->update($data);

        return redirect()->route('products.index')
                          ->with('success', 'Cập nhật sản phẩm thành công (đã xóa sạch ảnh cũ và lưu size mới).');
    }

    public function destroy(Product $product)
    {
        // Xóa file ảnh đại diện chính trên ổ đĩa
        $this->deleteStorageFile($product->image);

        // Xóa toàn bộ file ảnh phụ (Gallery) trên ổ đĩa
        foreach ($product->images as $img) {
            $this->deleteStorageFile($img->image_path);
        }

        $product->delete();

        return redirect()->route('products.index')
                          ->with('success', 'Xóa sản phẩm và toàn bộ file ảnh thành công.');
    }
}
