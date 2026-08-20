@extends('layouts.app')
@section('title', 'Sửa sản phẩm')
@section('crumb', 'Sản phẩm / Sửa')

@section('content')
<div class="page__header">
    <div>
        <h1 class="page__title">Sửa sản phẩm</h1>
        <p class="page__subtitle">{{ $product->name }}</p>
    </div>
    <div style="display:flex; gap:8px;">
        <a href="{{ route('products.show', $product->id) }}" class="btn btn-ghost">Xem chi tiết</a>
        <a href="{{ route('products.index') }}" class="btn btn-ghost">← Quay lại</a>
    </div>
</div>
<div class="chain-divider"></div>

<form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <!-- Card 1: Thông tin cơ bản -->
    <div class="card">
        <h2 class="card__title">1. Thông tin cơ bản</h2>
        <div class="form-grid">
            <div class="field">
                <label>Loại trang sức <span style="color:var(--danger)">*</span></label>
                <select name="category_id">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ $category->id == $product->category_id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <div class="field-error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label>Mã sản phẩm (SKU) <span style="color:var(--danger)">*</span></label>
                <input type="text" name="sku" value="{{ $product->sku }}">
                @error('sku') <div class="field-error">{{ $message }}</div> @enderror
            </div>
            <div class="field full">
                <label>Tên sản phẩm <span style="color:var(--danger)">*</span></label>
                <input type="text" name="name" value="{{ $product->name }}">
                @error('name') <div class="field-error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label>Chất liệu</label>
                <select name="material">
                    @foreach ($materials as $material)
                        <option value="{{ $material }}" {{ $material == $product->material ? 'selected' : '' }}>
                            {{ $material }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label>Trọng lượng (chỉ) <span style="color:var(--danger)">*</span></label>
                <input type="number" step="0.001" name="weight" value="{{ $product->weight }}">
                @error('weight') <div class="field-error">{{ $message }}</div> @enderror
            </div>
            <div class="field full">
                <label>Đá quý đính kèm</label>
                <input type="text" name="gemstone" value="{{ $product->gemstone }}">
            </div>
            <div class="field full">
                <label>Mô tả</label>
                <textarea name="description" rows="3">{{ $product->description }}</textarea>
            </div>
            <div class="field">
                <label>Giá bán (VNĐ) <span style="color:var(--danger)">*</span></label>
                <input type="number" name="price" value="{{ (int)$product->price }}">
                @error('price') <div class="field-error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label>Số lượng tồn kho (tổng) <span style="color:var(--danger)">*</span></label>
                <input type="number" name="stock" id="product-stock" value="{{ $product->stock }}">
                @error('stock') <div class="field-error">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>

    <!-- Card 2: PHÂN LOẠI SIZE SỐ & TỒN KHO THEO SIZE -->
    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:14px;">
            <div>
                <h2 class="card__title" style="margin:0;">2. Phân loại Size số & Tồn kho theo Size</h2>
                <p style="font-size:12.5px; color:var(--muted); margin:4px 0 0;">Quản lý kích thước nhẫn, chiều dài dây chuyền, size vòng tay, hoặc trọng lượng</p>
            </div>
            <div style="display:flex; gap:6px; flex-wrap:wrap;">
                <button type="button" onclick="applySizePreset(['Size 9 (15.5mm)', 'Size 10 (15.9mm)', 'Size 11 (16.2mm)', 'Size 12 (16.5mm)'])" class="btn btn-ghost btn-sm">💍 + Size Nhẫn (9-12)</button>
                <button type="button" onclick="applySizePreset(['Dài 42cm', 'Dài 45cm', 'Dài 50cm'])" class="btn btn-ghost btn-sm">📿 + Dây Chuyền</button>
                <button type="button" onclick="applySizePreset(['Size 15cm', 'Size 16cm', 'Size 17cm'])" class="btn btn-ghost btn-sm">💫 + Vòng Tay</button>
            </div>
        </div>

        <table class="table-elegant" id="variants-table">
            <thead>
                <tr>
                    <th style="width:200px;">Size / Kích thước <span style="color:var(--danger)">*</span></th>
                    <th>Mã SKU riêng</th>
                    <th>Giá riêng (để trống = giá gốc)</th>
                    <th style="width:120px;">Tồn kho <span style="color:var(--danger)">*</span></th>
                    <th style="width:60px; text-align:center;">Xóa</th>
                </tr>
            </thead>
            <tbody id="variants-body">
                @foreach($product->variants as $idx => $v)
                    <tr id="variant-tr-{{ $idx }}">
                        <input type="hidden" name="variants[{{ $idx }}][id]" value="{{ $v->id }}">
                        <td>
                            <input type="text" name="variants[{{ $idx }}][size]" value="{{ $v->size }}" required style="width:100%; padding:7px 10px; border:1px solid var(--line); border-radius:6px; font-size:13px; font-weight:600;">
                        </td>
                        <td>
                            <input type="text" name="variants[{{ $idx }}][sku]" value="{{ $v->sku }}" placeholder="Mã SKU size" style="width:100%; padding:7px 10px; border:1px solid var(--line); border-radius:6px; font-size:13px;">
                        </td>
                        <td>
                            <input type="number" name="variants[{{ $idx }}][price]" value="{{ $v->price ? (int)$v->price : '' }}" placeholder="Giá riêng" style="width:100%; padding:7px 10px; border:1px solid var(--line); border-radius:6px; font-size:13px;">
                        </td>
                        <td>
                            <input type="number" name="variants[{{ $idx }}][stock]" value="{{ $v->stock }}" min="0" required onchange="calcVariantStock()" onkeyup="calcVariantStock()" class="variant-stock-field" style="width:100%; padding:7px 10px; border:1px solid var(--line); border-radius:6px; font-size:13px; font-weight:700;">
                        </td>
                        <td style="text-align:center;">
                            <button type="button" onclick="document.getElementById('variant-tr-{{ $idx }}').remove(); calcVariantStock();" style="background:none; border:none; color:var(--danger); cursor:pointer; font-weight:bold; font-size:16px;">✕</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top:14px; display:flex; justify-content:space-between; align-items:center;">
            <button type="button" onclick="addVariantRow()" class="btn btn-ghost btn-sm">+ Thêm dòng size mới</button>
            <div style="font-size:12.5px; color:var(--muted);">Tổng tồn kho từ các size: <b id="variant-stock-total" style="color:var(--ink);">{{ $product->variants->sum('stock') }}</b></div>
        </div>
    </div>

    <!-- Card 3: HÌNH ẢNH SẢN PHẨM & BỘ SƯU TẬP NHIỀU ẢNH (Tự động xóa file cũ khi thay đổi) -->
    <div class="card">
        <h2 class="card__title">3. Hình ảnh sản phẩm & Bộ sưu tập nhiều ảnh</h2>
        <div class="form-grid">
            <!-- Main Image -->
            <div class="field">
                <label>Ảnh đại diện chính hiện tại:</label>
                @if ($product->image)
                    <div style="margin-bottom:10px; display:flex; align-items:center; gap:12px; background:#FAF8F3; padding:8px 12px; border-radius:8px; border:1px solid var(--line);">
                        <img src="{{ str_starts_with($product->image, 'http') ? $product->image : asset('storage/'.$product->image) }}" class="thumb" style="width:60px;height:60px;">
                        <div>
                            <div style="font-size:12px; font-weight:600; color:var(--ink);">Ảnh đại diện đang dùng</div>
                            <label style="font-size:11.5px; color:var(--danger); font-weight:600; cursor:pointer; display:inline-flex; align-items:center; gap:4px; margin-top:2px;">
                                <input type="checkbox" name="remove_image" value="1"> Xóa ảnh này (đặt về không có ảnh)
                            </label>
                        </div>
                    </div>
                @endif
                <label style="margin-top:6px;">Tải ảnh mới để thay thế ảnh cũ (hệ thống sẽ tự động xóa file cũ trên ổ đĩa):</label>
                <input type="file" name="image">
            </div>

            <!-- New Gallery Images -->
            <div class="field">
                <label>Tải thêm nhiều ảnh phụ mới (Gallery Images):</label>
                <input type="file" name="gallery_images[]" id="gallery-images-input" multiple>
                <p style="font-size:11.5px; color:var(--muted); margin:4px 0 0;">Giữ phím Ctrl hoặc Shift để chọn cùng lúc nhiều ảnh mới</p>
            </div>

            <!-- Existing Gallery Images -->
            @if($product->images->count() > 0)
                <div class="field full" style="margin-top:8px;">
                    <label>Bộ sưu tập ảnh phụ hiện có (tích chọn ô đỏ để xóa vĩnh viễn file ảnh cũ khỏi server):</label>
                    <div style="display:flex; gap:12px; flex-wrap:wrap; margin-top:8px;">
                        @foreach($product->images as $img)
                            <div style="text-align:center; background:#FAF8F3; padding:8px; border-radius:8px; border:1px solid var(--line);">
                                <img src="{{ str_starts_with($img->image_path, 'http') ? $img->image_path : asset('storage/'.$img->image_path) }}" style="width:72px; height:72px; object-fit:cover; border-radius:6px; display:block; margin-bottom:6px;">
                                <label style="font-size:11px; color:var(--danger); font-weight:700; cursor:pointer; display:inline-flex; align-items:center; gap:3px;">
                                    <input type="checkbox" name="delete_gallery_images[]" value="{{ $img->id }}"> Xóa ảnh
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="field full" id="gallery-preview-wrapper" style="display:none;">
                <label>Xem trước các ảnh mới tải lên (<span id="gallery-preview-count">0</span> ảnh):</label>
                <div id="gallery-preview-container" style="display:flex; gap:10px; flex-wrap:wrap; margin-top:8px;"></div>
            </div>
        </div>
    </div>

    <div style="margin-top: 24px; display:flex; gap:12px;">
        <button type="submit" class="btn btn-gold">Cập nhật sản phẩm</button>
        <a href="{{ route('products.index') }}" class="btn btn-ghost">Hủy bỏ</a>
    </div>
</form>

@push('scripts')
<script>
    let variantIdx = {{ $product->variants->count() }};

    function addVariantRow(size = '', sku = '', price = '', stock = 5) {
        const tbody = document.getElementById('variants-body');
        const tr = document.createElement('tr');
        tr.id = `variant-tr-${variantIdx}`;
        tr.innerHTML = `
            <td>
                <input type="text" name="variants[${variantIdx}][size]" value="${size}" required placeholder="VD: Size 10" style="width:100%; padding:7px 10px; border:1px solid var(--line); border-radius:6px; font-size:13px; font-weight:600;">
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

    // Gallery preview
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
