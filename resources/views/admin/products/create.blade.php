@extends('layouts.admin')

@section('title', 'Thêm Trang Sức Mới')
@section('page_title', 'Tạo Trang Sức, Phân Loại Size & Album Ảnh')

@section('content')
<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" id="product-form" class="space-y-8 max-w-5xl mx-auto pb-12">
    @csrf

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-stone-900">Thêm Sản Phẩm Trang Sức Mới</h2>
            <p class="text-xs text-stone-500 mt-0.5">Thiết lập thông tin vàng/đá quý, giá bán, nhiều hình ảnh kiểm định và các kích thước size/trọng lượng</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.products.index') }}" class="px-4 py-2.5 rounded-xl border border-stone-200 text-xs font-bold text-stone-600 hover:bg-stone-50 transition">
                Hủy bỏ
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-gold-600 hover:bg-gold-500 text-stone-950 text-xs font-bold shadow-md shadow-gold-500/20 transition flex items-center gap-2">
                <i class="fa-solid fa-gem"></i>
                <span>Lưu & Đăng Trang Sức</span>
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
                <p class="text-xs text-stone-400">Tên trang sức, mã định danh, danh mục vàng/đá và giá niêm yết</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
            <div class="md:col-span-8">
                <label for="name" class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-2">Tên sản phẩm trang sức <span class="text-rose-500">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required placeholder="Ví dụ: Nhẫn Nữ Kim Cương Vàng Trắng 18K, Dây Chuyền Vàng Ý 750, Kiềng Cưới 24K..." class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-sm focus:outline-none focus:border-gold-500 focus:ring-2 focus:ring-gold-500/20">
            </div>

            <div class="md:col-span-4">
                <label for="category_id" class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-2">Danh mục <span class="text-rose-500">*</span></label>
                <select name="category_id" id="category_id" required class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-sm focus:outline-none focus:border-gold-500 focus:ring-2 focus:ring-gold-500/20 bg-white">
                    <option value="">-- Chọn danh mục --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-4">
                <label for="sku" class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-2">Mã sản phẩm / Mã định danh</label>
                <input type="text" name="sku" id="sku" value="{{ old('sku') }}" placeholder="VD: RING-KC-18K" class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-sm focus:outline-none focus:border-gold-500 focus:ring-2 focus:ring-gold-500/20">
            </div>

            <div class="md:col-span-4">
                <label for="price" class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-2">Giá niêm yết (VNĐ) <span class="text-rose-500">*</span></label>
                <input type="number" name="price" id="price" value="{{ old('price') }}" required min="0" step="1000" placeholder="VD: 18500000" class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-sm focus:outline-none focus:border-gold-500 focus:ring-2 focus:ring-gold-500/20 font-semibold text-stone-900">
            </div>

            <div class="md:col-span-4">
                <label for="sale_price" class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-2">Giá ưu đãi (VNĐ - nếu có)</label>
                <input type="number" name="sale_price" id="sale_price" value="{{ old('sale_price') }}" min="0" step="1000" placeholder="VD: 16800000" class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-sm focus:outline-none focus:border-gold-500 focus:ring-2 focus:ring-gold-500/20 text-rose-600 font-semibold">
            </div>
        </div>
    </div>

    <!-- Section 2: PHÂN LOẠI SIZE SỐ & TỒN KHO TRANG SỨC (Key Requirement) -->
    <div class="bg-white rounded-2xl border border-stone-200 p-6 sm:p-8 shadow-sm space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-stone-100">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center font-bold text-sm">
                    2
                </div>
                <div>
                    <h3 class="font-bold text-stone-900 text-base flex items-center gap-2">
                        <span>Phân Loại Kích Thước (Size Nhẫn / Dây / Vòng / Trọng Lượng)</span>
                        <span class="text-[11px] bg-amber-100 text-amber-900 px-2 py-0.5 rounded-full font-semibold">Quan trọng</span>
                    </h3>
                    <p class="text-xs text-stone-400">Thiết lập các kích cỡ có sẵn, mã định danh, số lượng tồn và giá riêng cho từng size</p>
                </div>
            </div>

            <!-- Quick Size Presets for Jewelry -->
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-xs text-stone-400 font-medium">Chọn nhanh mẫu size:</span>
                <button type="button" onclick="applySizePreset(['Size 9 (15.5mm)', 'Size 10 (15.9mm)', 'Size 11 (16.2mm)', 'Size 12 (16.5mm)', 'Size 13 (16.8mm)', 'Size 14 (17.2mm)'])" class="px-2.5 py-1 text-xs font-semibold bg-gold-50 text-gold-800 hover:bg-gold-100 rounded-lg border border-gold-200 transition">
                    💍 Size Nhẫn Nữ (9-14)
                </button>
                <button type="button" onclick="applySizePreset(['Size 15 (17.5mm)', 'Size 16 (17.8mm)', 'Size 17 (18.1mm)', 'Size 18 (18.5mm)', 'Size 19 (18.8mm)', 'Size 20 (19.2mm)'])" class="px-2.5 py-1 text-xs font-semibold bg-stone-100 text-stone-800 hover:bg-stone-200 rounded-lg border border-stone-200 transition">
                    💍 Size Nhẫn Nam (15-20)
                </button>
                <button type="button" onclick="applySizePreset(['Dài 40cm (Sát cổ)', 'Dài 42cm (Tiêu chuẩn)', 'Dài 45cm (Thả nhẹ)', 'Dài 50cm (Dáng dài)'])" class="px-2.5 py-1 text-xs font-semibold bg-amber-50 text-amber-800 hover:bg-amber-100 rounded-lg border border-amber-200 transition">
                    📿 Dây Chuyền (40-50cm)
                </button>
                <button type="button" onclick="applySizePreset(['Size 15cm', 'Size 16cm', 'Size 17cm', 'Size 18cm'])" class="px-2.5 py-1 text-xs font-semibold bg-emerald-50 text-emerald-800 hover:bg-emerald-100 rounded-lg border border-emerald-200 transition">
                    💫 Vòng / Lắc Tay
                </button>
                <button type="button" onclick="applySizePreset(['1 Chỉ (3.75g)', '2 Chỉ (7.5g)', '3 Chỉ (11.25g)', '5 Chỉ (18.75g)', '1 Cây (37.5g)'])" class="px-2.5 py-1 text-xs font-semibold bg-yellow-50 text-yellow-800 hover:bg-yellow-100 rounded-lg border border-yellow-200 transition">
                    ⚖️ Trọng Lượng Vàng
                </button>
            </div>
        </div>

        <!-- Variants Dynamic Table -->
        <div class="border border-stone-200 rounded-xl overflow-hidden">
            <table class="w-full text-left text-xs" id="variants-table">
                <thead class="bg-stone-50 text-stone-600 font-bold uppercase tracking-wider border-b border-stone-200">
                    <tr>
                        <th class="py-3 px-4 w-44">Phân loại Size / Trọng lượng <span class="text-rose-500">*</span></th>
                        <th class="py-3 px-4">Mã SKU riêng (tùy chọn)</th>
                        <th class="py-3 px-4">Giá riêng (để trống = giá gốc)</th>
                        <th class="py-3 px-4 w-36">Số lượng tồn kho <span class="text-rose-500">*</span></th>
                        <th class="py-3 px-4 w-16 text-center">Xóa</th>
                    </tr>
                </thead>
                <tbody id="variants-body" class="divide-y divide-stone-100">
                    <!-- Added dynamically via JS -->
                </tbody>
            </table>
        </div>

        <div class="flex items-center justify-between pt-2">
            <button type="button" onclick="addVariantRow()" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-800 font-bold text-xs transition">
                <i class="fa-solid fa-plus text-gold-600"></i>
                <span>+ Thêm 1 phân loại size tùy chỉnh</span>
            </button>
            <div class="text-xs text-stone-500 font-medium">
                Tổng số lượng trong kho: <span id="total-stock-count" class="font-bold text-stone-900 text-sm">0</span> món
            </div>
        </div>
    </div>

    <!-- Section 3: THÊM NHIỀU ẢNH TRANG SỨC & ẢNH ĐẠI DIỆN (Key Requirement) -->
    <div class="bg-white rounded-2xl border border-stone-200 p-6 sm:p-8 shadow-sm space-y-6">
        <div class="flex items-center gap-3 pb-4 border-b border-stone-100">
            <div class="w-8 h-8 rounded-lg bg-gold-50 text-gold-700 flex items-center justify-center font-bold text-sm">
                3
            </div>
            <div>
                <h3 class="font-bold text-stone-900 text-base flex items-center gap-2">
                    <span>Thư Viện Hình Ảnh Trang Sức (Nhiều Ảnh)</span>
                    <span class="text-[11px] bg-gold-100 text-gold-800 px-2 py-0.5 rounded-full font-semibold">Tải nhiều ảnh</span>
                </h3>
                <p class="text-xs text-stone-400">Chọn 1 ảnh đại diện chính và tải lên nhiều ảnh góc nghiêng, ảnh đeo thực tế trên tay/cổ, giấy kiểm định</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
            <!-- Featured Main Image -->
            <div class="md:col-span-5 border-r md:border-stone-100 md:pr-6 space-y-3">
                <label class="block text-xs font-bold uppercase tracking-wider text-stone-700">
                    Ảnh đại diện chính <span class="text-rose-500">*</span>
                </label>
                <div class="border-2 border-dashed border-stone-200 hover:border-gold-400 rounded-2xl p-4 text-center transition bg-stone-50/50">
                    <div id="featured-preview-box" class="hidden mb-3">
                        <img id="featured-preview-img" src="" alt="Preview" class="w-full h-48 object-cover rounded-xl border border-stone-200 mx-auto shadow-sm">
                    </div>
                    <div id="featured-placeholder">
                        <i class="fa-solid fa-gem text-3xl text-gold-400 mb-2"></i>
                        <p class="text-xs font-bold text-stone-700">Chọn ảnh chính của trang sức</p>
                        <p class="text-[11px] text-stone-400 mt-0.5">PNG, JPG, WEBP tối đa 5MB</p>
                    </div>
                    <input type="file" name="featured_image" id="featured_image" accept="image/*" class="mt-3 w-full text-xs text-stone-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-gold-50 file:text-gold-800 hover:file:bg-gold-100">
                </div>
            </div>

            <!-- Multiple Gallery Images -->
            <div class="md:col-span-7 space-y-3">
                <label class="block text-xs font-bold uppercase tracking-wider text-stone-700">
                    Bộ sưu tập nhiều ảnh chi tiết (Góc cận cảnh, Giấy chứng nhận, Ảnh đeo)
                </label>
                <div class="border-2 border-dashed border-stone-200 hover:border-gold-400 rounded-2xl p-4 text-center transition bg-stone-50/50">
                    <i class="fa-regular fa-images text-3xl text-gold-500 mb-2"></i>
                    <p class="text-xs font-bold text-stone-700">Tải lên cùng lúc nhiều hình ảnh trang sức</p>
                    <p class="text-[11px] text-stone-400 mt-0.5">Giữ phím Ctrl hoặc Shift để chọn đồng thời nhiều file ảnh</p>
                    
                    <input type="file" name="gallery_images[]" id="gallery_images" multiple accept="image/*" class="mt-3 w-full text-xs text-stone-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-stone-200 file:text-stone-800 hover:file:bg-stone-300">
                </div>

                <!-- Live Preview Grid of Selected Gallery Images -->
                <div class="pt-2">
                    <p class="text-[11px] font-bold text-stone-500 uppercase tracking-wider mb-2">Xem trước các ảnh phụ đã chọn (<span id="gallery-count">0</span> ảnh):</p>
                    <div id="gallery-preview-grid" class="grid grid-cols-4 gap-2 min-h-[70px] p-2 bg-stone-100/70 rounded-xl border border-stone-200">
                        <div class="col-span-4 text-center py-4 text-xs text-stone-400 italic" id="empty-gallery-msg">
                            Chưa chọn ảnh phụ nào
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
                <h3 class="font-bold text-stone-900 text-base">Mô Tả & Kiểm Định Vàng</h3>
                <p class="text-xs text-stone-400">Hàm lượng vàng (18K, 24K, 750), loại đá quý, chế độ bảo hành và trạng thái</p>
            </div>
        </div>

        <div class="space-y-4">
            <div>
                <label for="short_description" class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-2">Mô tả ngắn</label>
                <textarea name="short_description" id="short_description" rows="2" placeholder="Ví dụ: Vàng trắng 18K đính kim cương tự nhiên 4.5 ly kiểm định GIA..." class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-sm focus:outline-none focus:border-gold-500 focus:ring-2 focus:ring-gold-500/20">{{ old('short_description') }}</textarea>
            </div>

            <div>
                <label for="description" class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-2">Mô tả chi tiết & Thông số kiểm định</label>
                <textarea name="description" id="description" rows="5" placeholder="Chi tiết tuổi vàng, trọng lượng, mã số kiểm định, hướng dẫn bảo quản, chính sách thu đổi..." class="w-full px-4 py-2.5 rounded-xl border border-stone-200 text-sm focus:outline-none focus:border-gold-500 focus:ring-2 focus:ring-gold-500/20">{{ old('description') }}</textarea>
            </div>

            <div class="flex flex-wrap items-center gap-8 pt-4">
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="sr-only peer">
                    <div class="w-11 h-6 bg-stone-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-stone-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-gold-600"></div>
                    <span class="ml-3 text-xs font-bold text-stone-700">Đang kinh doanh (Hiển thị bán)</span>
                </label>

                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }} class="sr-only peer">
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
            <i class="fa-solid fa-gem"></i>
            <span>Lưu & Đăng Trang Sức</span>
        </button>
    </div>
</form>

@push('scripts')
<script>
    let variantIndex = 0;

    function addVariantRow(sizeVal = '', skuVal = '', priceVal = '', stockVal = 5) {
        const tbody = document.getElementById('variants-body');
        const tr = document.createElement('tr');
        tr.className = 'hover:bg-stone-50/50 transition';
        tr.id = `variant-row-${variantIndex}`;
        
        tr.innerHTML = `
            <td class="py-2.5 px-4">
                <input type="text" name="variants[${variantIndex}][size]" value="${sizeVal}" required placeholder="VD: Size 10 (15.9mm), 45cm, 2 Chỉ..." class="w-full px-3 py-1.5 rounded-lg border border-stone-200 text-xs font-bold focus:border-gold-500 focus:outline-none">
            </td>
            <td class="py-2.5 px-4">
                <input type="text" name="variants[${variantIndex}][sku]" value="${skuVal}" placeholder="SKU riêng (tùy chọn)" class="w-full px-3 py-1.5 rounded-lg border border-stone-200 text-xs focus:border-gold-500 focus:outline-none">
            </td>
            <td class="py-2.5 px-4">
                <input type="number" name="variants[${variantIndex}][price]" value="${priceVal}" min="0" step="1000" placeholder="Giá riêng cho size này" class="w-full px-3 py-1.5 rounded-lg border border-stone-200 text-xs focus:border-gold-500 focus:outline-none">
            </td>
            <td class="py-2.5 px-4">
                <input type="number" name="variants[${variantIndex}][stock_quantity]" value="${stockVal}" min="0" required onchange="calculateTotalStock()" onkeyup="calculateTotalStock()" class="variant-stock-input w-full px-3 py-1.5 rounded-lg border border-stone-200 text-xs font-bold text-stone-800 focus:border-gold-500 focus:outline-none">
            </td>
            <td class="py-2.5 px-4 text-center">
                <button type="button" onclick="removeVariantRow('${tr.id}')" class="text-rose-500 hover:text-rose-700 p-1 rounded transition" title="Xóa dòng này">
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
        const tbody = document.getElementById('variants-body');
        tbody.innerHTML = '';
        variantIndex = 0;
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

    // Initialize with standard Ring sizes by default
    document.addEventListener('DOMContentLoaded', function() {
        applySizePreset(['Size 9 (15.5mm)', 'Size 10 (15.9mm)', 'Size 11 (16.2mm)', 'Size 12 (16.5mm)', 'Size 13 (16.8mm)']);
    });

    // Featured Image Preview
    document.getElementById('featured_image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(evt) {
                document.getElementById('featured-preview-img').src = evt.target.result;
                document.getElementById('featured-preview-box').classList.remove('hidden');
                document.getElementById('featured-placeholder').classList.add('hidden');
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
            grid.appendChild(emptyMsg);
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
                        Ảnh ${idx + 1}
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
