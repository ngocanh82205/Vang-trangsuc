@extends('layouts.app')
@section('title', 'Thêm sản phẩm mới')
@section('crumb', 'Admin / Sản phẩm / Thêm mới')

@section('content')
<div class="page__header">
    <div>
        <h1 class="page__title">Thêm sản phẩm mới</h1>
        <p class="page__subtitle">Nhập thông tin trang sức để thêm vào kho hàng</p>
    </div>
    <a href="{{ route('admin.products.index') }}" class="btn btn-ghost">← Quay lại</a>
</div>
<div class="chain-divider"></div>

<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <!-- Card 1: Thông tin cơ bản -->
    <div class="card">
        <h2 class="card__title">1. Thông tin cơ bản</h2>
        <div class="form-grid">
            <div class="field">
                <label>Loại trang sức <span style="color:var(--danger)">*</span></label>
                <select name="category_id">
                    <option value="">-- Chọn loại trang sức / sản phẩm --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->parent ? $category->parent->name . ' ➔ ' : '👑 ' }}{{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <div class="field-error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label>Mã sản phẩm (SKU) <span style="color:var(--danger)">*</span></label>
                <input type="text" name="sku" placeholder="VD: NH0001" value="{{ old('sku') }}">
                @error('sku') <div class="field-error">{{ $message }}</div> @enderror
            </div>
            <div class="field full">
                <label>Tên sản phẩm <span style="color:var(--danger)">*</span></label>
                <input type="text" name="name" placeholder="VD: Nhẫn vàng 18K đính đá" value="{{ old('name') }}">
                @error('name') <div class="field-error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label>Chất liệu</label>
                <select name="material">
                    @foreach ($materials as $material)
                        <option value="{{ $material }}" {{ old('material') == $material ? 'selected' : '' }}>{{ $material }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label>Trọng lượng (chỉ) <span style="color:var(--danger)">*</span></label>
                <input type="number" step="0.001" name="weight" placeholder="VD: 1.2" value="{{ old('weight') }}">
                @error('weight') <div class="field-error">{{ $message }}</div> @enderror
            </div>
            <div class="field full">
                <label>Đá quý đính kèm (nếu có)</label>
                <input type="text" name="gemstone" placeholder="VD: Kim cương, Ruby..." value="{{ old('gemstone') }}">
            </div>
            <div class="field full">
                <label>Mô tả</label>
                <textarea name="description" rows="3" placeholder="Mô tả chi tiết">{{ old('description') }}</textarea>
            </div>
            <div class="field">
                <label>Giá bán (VNĐ) <span style="color:var(--danger)">*</span></label>
                <input type="number" name="price" placeholder="VD: 5000000" value="{{ old('price') }}">
                @error('price') <div class="field-error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label>Số lượng tồn kho (tổng) <span style="color:var(--danger)">*</span></label>
                <input type="number" name="stock" id="product-stock" placeholder="VD: 10" value="{{ old('stock', 10) }}">
                @error('stock') <div class="field-error">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>

    <!-- Card 2: PHÂN LOẠI SIZE SỐ & TỒN KHO THEO SIZE -->
    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:14px;">
            <div>
                <h2 class="card__title" style="margin:0;">2. Phân loại Size số & Tồn kho theo Size</h2>
                <p style="font-size:12.5px; color:var(--muted); margin:4px 0 0;">Thiết lập kích cỡ nhẫn, chiều dài dây chuyền, size vòng tay, hoặc trọng lượng</p>
            </div>
            <div style="display:flex; gap:6px; flex-wrap:wrap;">
                <button type="button" onclick="applySizePreset(['Size 9 (15.5mm)', 'Size 10 (15.9mm)', 'Size 11 (16.2mm)', 'Size 12 (16.5mm)', 'Size 13 (16.8mm)'])" class="btn btn-ghost btn-sm">💍 Size Nhẫn Nữ (9-13)</button>
                <button type="button" onclick="applySizePreset(['Size 16 (17.8mm)', 'Size 17 (18.1mm)', 'Size 18 (18.5mm)', 'Size 19 (18.8mm)'])" class="btn btn-ghost btn-sm">💍 Size Nhẫn Nam (16-19)</button>
                <button type="button" onclick="applySizePreset(['Dài 40cm', 'Dài 42cm', 'Dài 45cm', 'Dài 50cm'])" class="btn btn-ghost btn-sm">📿 Dây Chuyền (40-50cm)</button>
                <button type="button" onclick="applySizePreset(['Size 15cm', 'Size 16cm', 'Size 17cm', 'Size 18cm'])" class="btn btn-ghost btn-sm">💫 Vòng / Lắc Tay</button>
            </div>
        </div>

        <table class="table-elegant" id="variants-table">
            <thead>
                <tr>
                    <th style="width:200px;">Size / Kích thước <span style="color:var(--danger)">*</span></th>
                    <th>Mã SKU riêng (tùy chọn)</th>
                    <th>Giá riêng (để trống = giá gốc)</th>
                    <th style="width:120px;">Tồn kho <span style="color:var(--danger)">*</span></th>
                    <th style="width:60px; text-align:center;">Xóa</th>
                </tr>
            </thead>
            <tbody id="variants-body">
                <!-- Rows injected via JavaScript -->
            </tbody>
        </table>

        <div style="margin-top:14px; display:flex; justify-content:space-between; align-items:center;">
            <button type="button" onclick="addVariantRow()" class="btn btn-ghost btn-sm">+ Thêm dòng size tùy chỉnh</button>
            <div style="font-size:12.5px; color:var(--muted);">Tổng tồn kho từ các size: <b id="variant-stock-total" style="color:var(--ink);">0</b></div>
        </div>
    </div>

    <!-- Card 3: HÌNH ẢNH SẢN PHẨM & ALBUM NHIỀU ẢNH -->
    <div class="card">
        <h2 class="card__title">3. Hình ảnh sản phẩm & Bộ sưu tập nhiều ảnh</h2>
        <div class="form-grid">
            <div class="field">
                <label>Ảnh đại diện chính <span style="color:var(--danger)">*</span></label>
                <input type="file" name="image" id="featured-image-input">
                @error('image') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label>Thêm nhiều ảnh chi tiết / kiểm định (Gallery Images)</label>
                <input type="file" name="gallery_images[]" id="gallery-images-input" multiple>
                <p style="font-size:11.5px; color:var(--muted); margin:4px 0 0;">Giữ phím Ctrl hoặc Shift để chọn cùng lúc nhiều ảnh</p>
            </div>

            <div class="field full" id="gallery-preview-wrapper" style="display:none;">
                <label>Xem trước các ảnh phụ đã chọn (<span id="gallery-preview-count">0</span> ảnh):</label>
                <div id="gallery-preview-container" style="display:flex; gap:10px; flex-wrap:wrap; margin-top:8px;"></div>
            </div>
        </div>
    </div>

    <div style="margin-top: 24px; display:flex; gap:12px;">
        <button type="submit" class="btn btn-gold">Lưu sản phẩm</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-ghost">Hủy bỏ</a>
    </div>
</form>

@push('scripts')
<script>
    let variantIdx = 0;

    function addVariantRow(size = '', sku = '', price = '', stock = 5) {
        const tbody = document.getElementById('variants-body');
        const tr = document.createElement('tr');
        tr.id = `variant-tr-${variantIdx}`;
        tr.innerHTML = `
            <td>
                <input type="text" name="variants[${variantIdx}][size]" value="${size}" required placeholder="VD: Size 10 (15.9mm)" style="width:100%; padding:7px 10px; border:1px solid var(--line); border-radius:6px; font-size:13px; font-weight:600;">
            </td>
            <td>
                <input type="text" name="variants[${variantIdx}][sku]" value="${sku}" placeholder="Mã SKU size" style="width:100%; padding:7px 10px; border:1px solid var(--line); border-radius:6px; font-size:13px;">
            </td>
            <td>
                <input type="number" name="variants[${variantIdx}][price]" value="${price}" placeholder="Giá riêng" style="width:100%; padding:7px 10px; border:1px solid var(--line); border-radius:6px; font-size:13px;">
            </td>
            <td>
                <input type="number" name="variants[${variantIdx}][stock]" value="${stock}" min="0" required onchange="calcVariantStock()" onkeyup="calcVariantStock()" class="variant-stock-field" style="width:100%; padding:7px 10px; border:1px solid var(--line); border-radius:6px; font-size:13px; font-weight:700;">
            </td>
            <td style="text-align:center;">
                <button type="button" onclick="document.getElementById('${tr.id}').remove(); calcVariantStock();" style="background:none; border:none; color:var(--danger); cursor:pointer; font-weight:bold; font-size:16px;">✕</button>
            </td>
        `;
        tbody.appendChild(tr);
        variantIdx++;
        calcVariantStock();
    }

    function applySizePreset(arr) {
        document.getElementById('variants-body').innerHTML = '';
        variantIdx = 0;
        arr.forEach(s => addVariantRow(s, '', '', 5));
    }

    function calcVariantStock() {
        const inputs = document.querySelectorAll('.variant-stock-field');
        let total = 0;
        inputs.forEach(i => total += parseInt(i.value) || 0);
        document.getElementById('variant-stock-total').textContent = total;
        if (inputs.length > 0) {
            document.getElementById('product-stock').value = total;
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        applySizePreset(['Size 9 (15.5mm)', 'Size 10 (15.9mm)', 'Size 11 (16.2mm)', 'Size 12 (16.5mm)']);
    });

    document.getElementById('gallery-images-input').addEventListener('change', function(e) {
        const files = Array.from(e.target.files);
        const container = document.getElementById('gallery-preview-container');
        const wrapper = document.getElementById('gallery-preview-wrapper');
        const count = document.getElementById('gallery-preview-count');

        container.innerHTML = '';
        count.textContent = files.length;

        if (files.length === 0) {
            wrapper.style.display = 'none';
            return;
        }

        wrapper.style.display = 'block';
        files.forEach((file) => {
            const reader = new FileReader();
            reader.onload = function(evt) {
                const img = document.createElement('img');
                img.src = evt.target.result;
                img.style.width = '64px';
                img.style.height = '64px';
                img.style.objectFit = 'cover';
                img.style.borderRadius = '6px';
                img.style.border = '1px solid var(--line)';
                container.appendChild(img);
            };
            reader.readAsDataURL(file);
        });
    });
</script>
@endpush
@endsection
