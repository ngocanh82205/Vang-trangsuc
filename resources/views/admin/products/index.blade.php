@extends('layouts.admin')

@section('title', 'Quản Lý Sản Phẩm')
@section('page_title', 'Danh Sách Sản Phẩm & Phân Loại')

@section('content')
<div class="space-y-6">
    <!-- Header & Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Tất Cả Sản Phẩm</h2>
            <p class="text-xs text-slate-500 mt-0.5">Quản lý kho hàng, phân loại kích thước (size) và bộ sưu tập nhiều ảnh</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs shadow-md shadow-indigo-500/20 transition">
            <i class="fa-solid fa-plus"></i>
            <span>Thêm Sản Phẩm Mới</span>
        </a>
    </div>

    <!-- Filters & Search Bar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm">
        <form action="{{ route('admin.products.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
            <div class="sm:col-span-5 relative">
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}" 
                    placeholder="Tìm theo tên sản phẩm hoặc mã SKU..." 
                    class="w-full pl-10 pr-4 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20"
                >
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
            </div>

            <div class="sm:col-span-3">
                <select name="category_id" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 bg-white">
                    <option value="">-- Tất cả danh mục --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-2">
                <select name="status" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 bg-white">
                    <option value="">-- Trạng thái --</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Đang bán</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Tạm ẩn</option>
                </select>
            </div>

            <div class="sm:col-span-2 flex items-center gap-2">
                <button type="submit" class="w-full py-2 px-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs transition">
                    Lọc
                </button>
                @if(request()->hasAny(['search', 'category_id', 'status']))
                    <a href="{{ route('admin.products.index') }}" class="p-2 rounded-xl border border-slate-200 text-slate-500 hover:bg-slate-100 transition" title="Xóa bộ lọc">
                        <i class="fa-solid fa-rotate-left text-xs"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Products Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-400 font-bold border-b border-slate-100">
                    <tr>
                        <th class="py-3.5 px-6">Sản phẩm & Hình ảnh</th>
                        <th class="py-3.5 px-4">Danh mục</th>
                        <th class="py-3.5 px-4">Giá bán</th>
                        <th class="py-3.5 px-4">Phân loại Size & Tồn kho</th>
                        <th class="py-3.5 px-4">Ảnh Gallery</th>
                        <th class="py-3.5 px-4">Trạng thái</th>
                        <th class="py-3.5 px-6 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($products as $product)
                        <tr class="hover:bg-slate-50/80 transition">
                            <!-- Product Name & Featured Image -->
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3.5">
                                    <div class="relative flex-shrink-0">
                                        <img src="{{ $product->featured_image_url }}" alt="{{ $product->name }}" class="w-14 h-14 object-cover rounded-xl border border-slate-200 shadow-sm">
                                        @if($product->is_featured)
                                            <span class="absolute -top-1.5 -right-1.5 w-5 h-5 rounded-full bg-amber-400 text-slate-900 flex items-center justify-center text-[10px] shadow" title="Sản phẩm nổi bật">
                                                <i class="fa-solid fa-star"></i>
                                            </span>
                                        @endif
                                    </div>
                                    <div>
                                        <a href="{{ route('admin.products.edit', $product->id) }}" class="font-bold text-slate-900 hover:text-indigo-600 transition block text-sm">
                                            {{ $product->name }}
                                        </a>
                                        <span class="text-xs text-slate-400 font-mono">SKU: {{ $product->sku ?: '—' }}</span>
                                    </div>
                                </div>
                            </td>

                            <!-- Category -->
                            <td class="py-4 px-4">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                    {{ $product->category->name ?? 'Không phân loại' }}
                                </span>
                            </td>

                            <!-- Price -->
                            <td class="py-4 px-4">
                                @if($product->sale_price)
                                    <div class="font-bold text-rose-600 text-sm">{{ $product->formatted_sale_price }}</div>
                                    <del class="text-xs text-slate-400 block font-normal">{{ $product->formatted_price }}</del>
                                    <span class="inline-block mt-0.5 text-[10px] font-bold text-emerald-700 bg-emerald-50 px-1.5 py-0.2 rounded">
                                        -{{ $product->discount_percent }}%
                                    </span>
                                @else
                                    <span class="font-bold text-slate-900 text-sm">{{ $product->formatted_price }}</span>
                                @endif
                            </td>

                            <!-- Sizes & Stock Variants -->
                            <td class="py-4 px-4">
                                @if($product->variants->count() > 0)
                                    <div class="flex flex-wrap gap-1.5 max-w-xs mb-1">
                                        @foreach($product->variants as $variant)
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-bold {{ $variant->stock_quantity > 0 ? 'bg-indigo-50 text-indigo-700 border border-indigo-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}" title="Size {{ $variant->size }} - Còn {{ $variant->stock_quantity }} cái @if($variant->price) - Giá riêng: {{ $variant->formatted_price }} @endif">
                                                <span>{{ $variant->size }}</span>
                                                <span class="text-[10px] opacity-75">({{ $variant->stock_quantity }})</span>
                                            </span>
                                        @endforeach
                                    </div>
                                    <div class="text-[11px] text-slate-400">
                                        Tổng: <strong class="text-slate-700">{{ $product->total_stock }}</strong> cái ({{ $product->variants->count() }} size)
                                    </div>
                                @else
                                    <span class="inline-block text-xs text-amber-700 bg-amber-50 px-2 py-1 rounded-md border border-amber-200 font-medium">
                                        Chưa thiết lập size
                                    </span>
                                @endif
                            </td>

                            <!-- Multiple Images Count -->
                            <td class="py-4 px-4">
                                <div class="flex items-center gap-1 text-xs font-semibold text-slate-700">
                                    <i class="fa-regular fa-images text-indigo-500 text-sm"></i>
                                    <span>{{ $product->images->count() + ($product->featured_image ? 1 : 0) }} ảnh</span>
                                </div>
                                @if($product->images->count() > 0)
                                    <span class="text-[11px] text-slate-400 block mt-0.5">({{ $product->images->count() }} ảnh phụ)</span>
                                @endif
                            </td>

                            <!-- Status -->
                            <td class="py-4 px-4">
                                @if($product->is_active)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Đang bán
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Tạm ẩn
                                    </span>
                                @endif
                            </td>

                            <!-- Actions -->
                            <td class="py-4 px-6 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('store.product.show', $product->slug) }}" target="_blank" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center transition" title="Xem trên web">
                                        <i class="fa-solid fa-eye text-xs"></i>
                                    </a>
                                    <a href="{{ route('admin.products.edit', $product->id) }}" class="w-8 h-8 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-600 flex items-center justify-center transition" title="Chỉnh sửa">
                                        <i class="fa-solid fa-pen-to-square text-xs"></i>
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này cùng toàn bộ size và ảnh liên quan?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-8 h-8 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition" title="Xóa">
                                            <i class="fa-solid fa-trash text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                <i class="fa-solid fa-box-open text-4xl mb-3 text-slate-300"></i>
                                <p class="text-sm font-semibold text-slate-600">Không tìm thấy sản phẩm nào</p>
                                <p class="text-xs text-slate-400 mt-1">Hãy thêm sản phẩm mới hoặc thay đổi bộ lọc tìm kiếm.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
