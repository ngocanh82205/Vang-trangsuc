@extends('layouts.admin')

@section('title', 'Chỉnh Sửa Trang Sức')
@section('page_title', 'Chỉnh Sửa: ' . $product->name)

@section('content')
<form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" id="product-form" class="space-y-8 max-w-5xl mx-auto pb-12">
    @csrf
    @method('PUT')

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-stone-900">Cập Nhật Trang Sức</h2>
            <p class="text-xs text-stone-500 mt-0.5">Sửa thông tin vàng/đá quý, phân loại kích thước (size nhẫn, chiều dài) và quản lý album ảnh</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('store.product.show', $product->slug) }}" target="_blank" class="px-3.5 py-2.5 rounded-xl bg-stone-100 hover:bg-stone-200 text-xs font-bold text-stone-700 transition flex items-center gap-1.5">
                <i class="fa-solid fa-eye text-gold-600"></i> Xem trên Web
            </a>
            <a href="{{ route('admin.products.index') }}" class="px-4 py-2.5 rounded-xl border border-stone-200 text-xs font-bold text-stone-600 hover:bg-stone-50 transition">
                Hủy
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-gold-600 hover:bg-gold-500 text-stone-950 text-xs font-bold shadow-md shadow-gold-500/20 transition flex items-center gap-2">
                <i class="fa-solid fa-check"></i>
                <span>Lưu Thay Đổi Trang Sức</span>
            </button>
        </div>
    </div>

    <!-- Section 1: Thông tin cơ bản & Giá bán -->
    <div class="bg-white rounded-2xl border border-stone-200 p-6 sm:p-8 shadow-sm space-y-6">
        <div class="flex items-center gap-3 pb-4 border-b border-stone-100">
            <div class="w-8 h-8 rounded-lg bg-gold-50 text-gold-700 flex items-center justify-center font-bold text-sm">
                1
            </div>
            <div>
                <h3 class="font-bold text-stone-900 text-base">Thông Tin Cơ Bản & Danh Mục</h3>
                <p class="text-xs text-stone-400">Tên trang sức, mã định danh, danh mục và giá bán</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
            <div class="md:col-span-8">
                <label for="name" class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-2">Tên trang sức <span class="text-rose-500">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-sm focus:outline-none focus:border-gold-500 focus:ring-2 focus:ring-gold-500/20">
            </div>

            <div class="md:col-span-4">
                <label for="category_id" class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-2">Danh mục <span class="text-rose-500">*</span></label>
                <select name="category_id" id="category_id" required class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-sm focus:outline-none focus:border-gold-500 focus:ring-2 focus:ring-gold-500/20 bg-white">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-4">
                <label for="sku" class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-2">Mã SKU / Mã sản phẩm</label>
                <input type="text" name="sku" id="sku" value="{{ old('sku', $product->sku) }}" class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-sm focus:outline-none focus:border-gold-500 focus:ring-2 focus:ring-gold-500/20">
            </div>

            <div class="md:col-span-4">
                <label for="price" class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-2">Giá niêm yết (VNĐ) <span class="text-rose-500">*</span></label>
                <input type="number" name="price" id="price" value="{{ old('price', (int)$product->price) }}" required min="0" step="1000" class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-sm focus:outline-none focus:border-gold-500 focus:ring-2 focus:ring-gold-500/20 font-semibold text-stone-900">
            </div>

            <div class="md:col-span-4">
                <label for="sale_price" class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-2">Giá ưu đãi (VNĐ - nếu có)</label>
                <input type="number" name="sale_price" id="sale_price" value="{{ old('sale_price', $product->sale_price ? (int)$product->sale_price : '') }}" min="0" step="1000" class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-sm focus:outline-none focus:border-gold-500 focus:ring-2 focus:ring-gold-500/20 text-rose-600 font-semibold">
            </div>
        </div>
    </div>

    <!-- Section 2: PHÂN LOẠI SIZE SỐ & TỒN KHO -->
    <div class="bg-white rounded-2xl border border-stone-200 p-6 sm:p-8 shadow-sm space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-stone-100">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center font-bold text-sm">
                    2
                </div>
                <div>
                    <h3 class="font-bold text-stone-900 text-base flex items-center gap-2">
                        <span>Phân Loại Kích Thước (Size Nhẫn / Dây / Trọng Lượng) & Tồn Kho</span>
                        <span class="text-[11px] bg-amber-100 text-amber-900 px-2 py-0.5 rounded-full font-semibold">Hiện có {{ $product->variants->count() }} size</span>
                    </h3>
                    <p class="text-xs text-stone-400">Chỉnh sửa số lượng kho, mã định danh hoặc giá riêng cho từng kích cỡ</p>
                </div>
            </div>

            <!-- Quick Presets -->
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-xs text-stone-400 font-medium">Mẫu size:</span>
                <button type="button" onclick="applySizePreset(['Size 9 (15.5mm)', 'Size 10 (15.9mm)', 'Size 11 (16.2mm)', 'Size 12 (16.5mm)', 'Size 13 (16.8mm)'])" class="px-2.5 py-1 text-xs font-semibold bg-gold-50 text-gold-800 hover:bg-gold-100 rounded-lg border border-gold-200 transition">
                    💍 Size Nhẫn (9-13)
                </button>
                <button type="button" onclick="applySizePreset(['Dài 42cm', 'Dài 45cm', 'Dài 50cm'])" class="px-2.5 py-1 text-xs font-semibold bg-stone-100 text-stone-800 hover:bg-stone-200 rounded-lg border border-stone-200 transition">
                    📿 Dây Chuyền (42-50cm)
                </button>
            </div>
        </div>

        <!-- Variants Dynamic Table -->
        <div class="border border-stone-200 rounded-xl overflow-hidden">
            <table class="w-full text-left text-xs" id="variants-table">
                <thead class="bg-stone-50 text-stone-600 font-bold uppercase tracking-wider border-b border-stone-200">
                    <tr>
                        <th class="py-3 px-4 w-44">Phân loại Size / Trọng lượng <span class="text-rose-500">*</span></th>
                        <th class="py-3 px-4">Mã SKU riêng</th>
                        <th class="py-3 px-4">Giá riêng (để trống = giá gốc)</th>
                        <th class="py-3 px-4 w-36">Số lượng tồn kho <span class="text-rose-500">*</span></th>
                        <th class="py-3 px-4 w-16 text-center">Xóa</th>
                    </tr>
                </thead>
                <tbody id="variants-body" class="divide-y divide-stone-100">
                    @foreach($product->variants as $index => $variant)
                        <tr class="hover:bg-stone-50/50 transition" id="variant-row-{{ $index }}">
                            <input type="hidden" name="variants[{{ $index }}][id]" value="{{ $variant->id }}">
                            <td class="py-2.5 px-4">
                                <input type="text" name="variants[{{ $index }}][size]" value="{{ $variant->size }}" required class="w-full px-3 py-1.5 rounded-lg border border-stone-200 text-xs font-bold focus:border-gold-500 focus:outline-none">
                            </td>
                            <td class="py-2.5 px-4">
                                <input type="text" name="variants[{{ $index }}][sku]" value="{{ $variant->sku }}" placeholder="SKU size" class="w-full px-3 py-1.5 rounded-lg border border-stone-200 text-xs focus:border-gold-500 focus:outline-none">
                            </td>
                            <td class="py-2.5 px-4">
                                <input type="number" name="variants[{{ $index }}][price]" value="{{ $variant->price ? (int)$variant->price : '' }}" min="0" step="1000" placeholder="Giá riêng" class="w-full px-3 py-1.5 rounded-lg border border-stone-200 text-xs focus:border-gold-500 focus:outline-none">
                            </td>
                            <td class="py-2.5 px-4">
                                <input type="number" name="variants[{{ $index }}][stock_quantity]" value="{{ $variant->stock_quantity }}" min="0" required onchange="calculateTotalStock()" onkeyup="calculateTotalStock()" class="variant-stock-input w-full px-3 py-1.5 rounded-lg border border-stone-200 text-xs font-bold text-stone-800 focus:border-gold-500 focus:outline-none">
                            </td>
                            <td class="py-2.5 px-4 text-center">
                                <button type="button" onclick="removeVariantRow('variant-row-{{ $index }}')" class="text-rose-500 hover:text-rose-700 p-1 rounded transition" title="Xóa dòng size này">
                                    <i class="fa-solid fa-trash text-xs"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex items-center justify-between pt-2">
            <button type="button" onclick="addVariantRow()" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-800 font-bold text-xs transition">
                <i class="fa-solid fa-plus text-gold-600"></i>
                <span>+ Thêm 1 dòng size mới</span>
            </button>
            <div class="text-xs text-stone-500 font-medium">
                Tổng số lượng tồn: <span id="total-stock-count" class="font-bold text-stone-900 text-sm">{{ $product->total_stock }}</span> món
            </div>
        </div>
    </div>

    <!-- Section 3: HÌNH ẢNH SẢN PHẨM TRANG SỨC (Ảnh đại diện & Bộ sưu tập nhiều ảnh) -->
    <div class="bg-white rounded-2xl border border-stone-200 p-6 sm:p-8 shadow-sm space-y-6">
        <div class="flex items-center gap-3 pb-4 border-b border-stone-100">
            <div class="w-8 h-8 rounded-lg bg-gold-50 text-gold-700 flex items-center justify-center font-bold text-sm">
                3
            </div>
            <div>
                <h3 class="font-bold text-stone-900 text-base">Thư Viện Hình Ảnh Trang Sức</h3>
                <p class="text-xs text-stone-400">Xem ảnh hiện tại, tích chọn để xóa ảnh cũ hoặc tải thêm nhiều ảnh góc chụp mới</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
            <!-- Featured Image -->
            <div class="md:col-span-5 border-r md:border-stone-100 md:pr-6 space-y-3">
                <label class="block text-xs font-bold uppercase tracking-wider text-stone-700">
                    Ảnh đại diện chính hiện tại
                </label>
                <div class="border-2 border-stone-200 rounded-2xl p-4 text-center bg-stone-50/50">
                    <div id="featured-preview-box" class="mb-3">
                        <img id="featured-preview-img" src="{{ $product->featured_image_url }}" alt="{{ $product->name }}" class="w-full h-48 object-cover rounded-xl border border-stone-200 mx-auto shadow-sm">
                    </div>
                    <p class="text-xs font-bold text-stone-700">Thay đổi ảnh chính mới:</p>
                    <input type="file" name="featured_image" id="featured_image" accept="image/*" class="mt-2 w-full text-xs text-stone-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-gold-50 file:text-gold-800 hover:file:bg-gold-100">
                </div>
            </div>

            <!-- Existing and New Gallery Images -->
            <div class="md:col-span-7 space-y-4">
                <label class="block text-xs font-bold uppercase tracking-wider text-stone-700">
                    Bộ sưu tập ảnh chi tiết ({{ $product->images->count() }} ảnh hiện có)
                </label>

                <!-- Current Gallery Images with delete checkboxes -->
                @if($product->images->count() > 0)
                    <div class="p-3 bg-stone-50 rounded-xl border border-stone-200">
                        <p class="text-[11px] font-bold text-stone-500 uppercase tracking-wider mb-2">Ảnh phụ hiện tại (chọn ô đỏ để xóa ảnh):</p>
                        <div class="grid grid-cols-3 sm:grid-cols-4 gap-3">
                            @foreach($product->images as $img)
                                <div class="relative group rounded-xl overflow-hidden border border-stone-200 aspect-square bg-white shadow-sm">
                                    <img src="{{ $img->url }}" class="w-full h-full object-cover">
                                    <label class="absolute inset-0 bg-stone-900/60 opacity-0 group-hover:opacity-100 transition flex flex-col items-center justify-center text-white cursor-pointer p-1">
                                        <input type="checkbox" name="delete_gallery_images[]" value="{{ $img->id }}" class="w-4 h-4 text-rose-600 rounded mb-1">
                                        <span class="text-[10px] font-bold text-rose-300">Xóa ảnh này</span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Upload More Gallery Images -->
                <div class="border-2 border-dashed border-stone-200 hover:border-gold-400 rounded-2xl p-4 text-center transition bg-stone-50/50">
                    <i class="fa-solid fa-cloud-arrow-up text-2xl text-gold-500 mb-1"></i>
                    <p class="text-xs font-bold text-stone-700">Tải thêm nhiều ảnh trang sức mới</p>
                    <p class="text-[11px] text-stone-400">Giữ Ctrl hoặc Shift để chọn thêm nhiều ảnh một lúc</p>
                    <input type="file" name="gallery_images[]" id="gallery_images" multiple accept="image/*" class="mt-2 w-full text-xs text-stone-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-stone-200 file:text-stone-800 hover:file:bg-stone-300">
                </div>

                <!-- Preview for new uploaded gallery images -->
                <div class="pt-1">
                    <p class="text-[11px] font-bold text-stone-500 uppercase tracking-wider mb-1">Xem trước ảnh mới tải thêm (<span id="gallery-count">0</span> ảnh):</p>
                    <div id="gallery-preview-grid" class="grid grid-cols-4 gap-2 min-h-[60px] p-2 bg-stone-100/70 rounded-xl border border-stone-200">
                        <div class="col-span-4 text-center py-2 text-xs text-stone-400 italic" id="empty-gallery-msg">
                            Chưa chọn thêm ảnh mới
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section 4: Mô tả & Tùy chọn hiển thị -->
    <div class="bg-white rounded-2xl border border-stone-200 p-6 sm:p-8 shadow-sm space-y-6">
        <div class="flex items-center gap-3 pb-4 border-b border-stone-100">
            <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold text-sm">
                4
            </div>
            <div>
                <h3 class="font-bold text-stone-900 text-base">Mô Tả & Thông Tin Vàng</h3>
                <p class="text-xs text-stone-400">Tuổi vàng, chế tác, giấy kiểm định và thiết lập kinh doanh</p>
            </div>
        </div>

        <div class="space-y-4">
            <div>
                <label for="short_description" class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-2">Mô tả ngắn</label>
                <textarea name="short_description" id="short_description" rows="2" class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-sm focus:outline-none focus:border-gold-500 focus:ring-2 focus:ring-gold-500/20">{{ old('short_description', $product->short_description) }}</textarea>
            </div>

            <div>
                <label for="description" class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-2">Mô tả chi tiết & Thông số kiểm định</label>
                <textarea name="description" id="description" rows="5" class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-sm focus:outline-none focus:border-gold-500 focus:ring-2 focus:ring-gold-500/20">{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="flex flex-wrap items-center gap-8 pt-4">
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} class="sr-only peer">
                    <div class="w-11 h-6 bg-stone-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-stone-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-gold-600"></div>
                    <span class="ml-3 text-xs font-bold text-stone-700">Đang kinh doanh (Hiển thị bán)</span>
                </label>

                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }} class="sr-only peer">
                    <div class="w-11 h-6 bg-stone-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-stone-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-amber-500"></div>
                    <span class="ml-3 text-xs font-bold text-stone-700">💎 Đánh dấu Trang Sức Nổi Bật</span>
                </label>
            </div>
        </div>
    </div>

    <!-- Submit Bottom Bar -->
    <div class="flex items-center justify-end gap-4">
        <a href="{{ route('admin.products.index') }}" class="px-6 py-3 rounded-xl border border-stone-200 text-xs font-bold text-stone-600 hover:bg-stone-50 transition">
            Hủy Bỏ
        </a>
        <button type="submit" class="px-8 py-3 rounded-xl bg-gold-600 hover:bg-gold-500 text-stone-950 text-sm font-bold shadow-lg shadow-gold-500/25 transition flex items-center gap-2">
            <i class="fa-solid fa-check"></i>
            <span>Lưu Thay Đổi Trang Sức</span>
        </button>
    </div>
</form>

@push('scripts')
<script>
    let variantIndex = {{ $product->variants->count() }};

    function addVariantRow(sizeVal = '', skuVal = '', priceVal = '', stockVal = 5) {
        const tbody = document.getElementById('variants-body');
        const tr = document.createElement('tr');
        tr.className = 'hover:bg-stone-50/50 transition';
        tr.id = `variant-row-${variantIndex}`;
        
        tr.innerHTML = `
            <td class="py-2.5 px-4">
                <input type="text" name="variants[${variantIndex}][size]" value="${sizeVal}" required placeholder="VD: Size 10 (15.9mm)..." class="w-full px-3 py-1.5 rounded-lg border border-stone-200 text-xs font-bold focus:border-gold-500 focus:outline-none">
            </td>
            <td class="py-2.5 px-4">
                <input type="text" name="variants[${variantIndex}][sku]" value="${skuVal}" placeholder="SKU size" class="w-full px-3 py-1.5 rounded-lg border border-stone-200 text-xs focus:border-gold-500 focus:outline-none">
            </td>
            <td class="py-2.5 px-4">
                <input type="number" name="variants[${variantIndex}][price]" value="${priceVal}" min="0" step="1000" placeholder="Giá riêng" class="w-full px-3 py-1.5 rounded-lg border border-stone-200 text-xs focus:border-gold-500 focus:outline-none">
            </td>
            <td class="py-2.5 px-4">
                <input type="number" name="variants[${variantIndex}][stock_quantity]" value="${stockVal}" min="0" required onchange="calculateTotalStock()" onkeyup="calculateTotalStock()" class="variant-stock-input w-full px-3 py-1.5 rounded-lg border border-stone-200 text-xs font-bold text-stone-800 focus:border-gold-500 focus:outline-none">
            </td>
            <td class="py-2.5 px-4 text-center">
                <button type="button" onclick="removeVariantRow('${tr.id}')" class="text-rose-500 hover:text-rose-700 p-1 rounded transition" title="Xóa dòng size này">
                    <i class="fa-solid fa-trash text-xs"></i>
                </button>
            </td>
        `;

        tbody.appendChild(tr);
        variantIndex++;
        calculateTotalStock();
    }

    function removeVariantRow(rowId) {
        const row = document.getElementById(rowId);
        if (row) {
            row.remove();
            calculateTotalStock();
        }
    }

    function applySizePreset(sizeArray) {
        sizeArray.forEach(size => {
            addVariantRow(size, '', '', 5);
        });
    }

    function calculateTotalStock() {
        const stockInputs = document.querySelectorAll('.variant-stock-input');
        let total = 0;
        stockInputs.forEach(input => {
            total += parseInt(input.value) || 0;
        });
        document.getElementById('total-stock-count').textContent = total;
    }

    // Featured Image Preview
    document.getElementById('featured_image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(evt) {
                document.getElementById('featured-preview-img').src = evt.target.result;
            };
            reader.readAsDataURL(file);
        }
    });

    // Multiple Gallery Images Preview
    document.getElementById('gallery_images').addEventListener('change', function(e) {
        const files = Array.from(e.target.files);
        const grid = document.getElementById('gallery-preview-grid');
        const countSpan = document.getElementById('gallery-count');
        const emptyMsg = document.getElementById('empty-gallery-msg');

        grid.innerHTML = '';
        countSpan.textContent = files.length;

        if (files.length === 0) {
            if (emptyMsg) grid.appendChild(emptyMsg);
            return;
        }

        files.forEach((file, idx) => {
            const reader = new FileReader();
            reader.onload = function(evt) {
                const div = document.createElement('div');
                div.className = 'relative group rounded-xl overflow-hidden border border-stone-200 shadow-sm aspect-square bg-white';
                div.innerHTML = `
                    <img src="${evt.target.result}" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-stone-900/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white text-[10px] font-bold">
                        Mới +${idx + 1}
                    </div>
                `;
                grid.appendChild(div);
            };
            reader.readAsDataURL(file);
        });
    });
</script>
@endpush
@endsection
