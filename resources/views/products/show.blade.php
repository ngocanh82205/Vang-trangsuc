@extends('layouts.app')
@section('title', 'Chi tiết sản phẩm')
@section('crumb', 'Sản phẩm / Chi tiết')

@section('content')
<div class="page__header">
    <div>
        <h1 class="page__title">{{ $product->name }}</h1>
        <p class="page__subtitle">Mã sản phẩm: <span class="mono">{{ $product->sku }}</span></p>
    </div>
    <div style="display:flex; gap:8px;">
        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-gold btn-sm">Sửa sản phẩm</a>
        <a href="{{ route('products.index') }}" class="btn btn-ghost btn-sm">← Quay lại</a>
    </div>
</div>
<div class="chain-divider"></div>

<div class="card" style="display:flex; gap:36px; flex-wrap:wrap;">
    <!-- Gallery Column (Multiple Images) -->
    <div style="width:280px; flex-shrink:0;">
        <div style="border-radius:10px; overflow:hidden; border:1px solid var(--line); background:#fff; aspect-ratio:1/1;">
            @php
                $mainImgSrc = $product->image ? (str_starts_with($product->image, 'http') ? $product->image : asset('storage/'.$product->image)) : ($product->images->first() ? (str_starts_with($product->images->first()->image_path, 'http') ? $product->images->first()->image_path : asset('storage/'.$product->images->first()->image_path)) : null);
            @endphp
            @if ($mainImgSrc)
                <img id="main-product-img" src="{{ $mainImgSrc }}" style="width:100%; height:100%; object-fit:cover; display:block; transition:opacity 0.2s;">
            @else
                <div class="thumb-empty" style="width:100%; height:100%; font-size:14px;">Không có ảnh</div>
            @endif
        </div>

        <!-- Thumbnails of all images -->
        @php
            $allImgs = [];
            if ($product->image) {
                $allImgs[] = str_starts_with($product->image, 'http') ? $product->image : asset('storage/'.$product->image);
            }
            foreach ($product->images as $img) {
                $allImgs[] = str_starts_with($img->image_path, 'http') ? $img->image_path : asset('storage/'.$img->image_path);
            }
        @endphp

        @if(count($allImgs) > 1)
            <div style="margin-top:10px;">
                <div style="font-size:11px; font-weight:700; text-transform:uppercase; color:var(--muted); margin-bottom:6px;">Bộ sưu tập {{ count($allImgs) }} ảnh (Click để xem):</div>
                <div style="display:flex; gap:8px; overflow-x:auto; padding-bottom:4px;">
                    @foreach($allImgs as $idx => $url)
                        <img src="{{ $url }}" onclick="switchImage('{{ $url }}', this)" class="sub-thumb" style="width:52px; height:52px; object-fit:cover; border-radius:6px; border:2px solid {{ $idx === 0 ? 'var(--gold)' : 'var(--line)' }}; cursor:pointer;">
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <!-- Product Info Column -->
    <div style="flex:1; min-width:280px;">
        <div class="field"><label>Loại trang sức</label><p style="margin:0; font-weight:600;">{{ $product->category->name ?? 'N/A' }}</p></div>
        <div class="field" style="margin-top:14px;"><label>Chất liệu</label><p style="margin:0;"><span class="chip">{{ $product->material }}</span></p></div>
        <div class="field" style="margin-top:14px;"><label>Trọng lượng</label><p style="margin:0; font-weight:600;">{{ $product->weight }} chỉ</p></div>
        <div class="field" style="margin-top:14px;"><label>Đá quý đính kèm</label><p style="margin:0;">{{ $product->gemstone ?? 'Không có' }}</p></div>
        <div class="field" style="margin-top:14px;"><label>Mô tả</label><p style="margin:0; line-height:1.6;">{{ $product->description ?: 'Không có mô tả' }}</p></div>
        <div class="field" style="margin-top:14px;"><label>Giá bán niêm yết</label><p style="margin:0; font-family:'JetBrains Mono',monospace; font-size:22px; font-weight:700; color:var(--gold);">{{ number_format($product->price, 0, ',', '.') }} đ</p></div>
        <div class="field" style="margin-top:14px;"><label>Tổng tồn kho</label><p style="margin:0; font-weight:700;">{{ $product->stock }} món</p></div>

        <!-- Phân loại Size số table -->
        @if($product->variants->count() > 0)
            <div style="margin-top:22px; padding-top:18px; border-top:1px solid var(--line);">
                <label style="font-size:13px; font-weight:700; color:var(--ink); display:block; margin-bottom:10px;">Phân loại Kích thước & Tồn kho từng Size:</label>
                <table class="table-elegant" style="font-size:13px; background:#FAF8F3; border-radius:8px; overflow:hidden;">
                    <thead>
                        <tr>
                            <th>Kích thước (Size)</th>
                            <th>Mã SKU</th>
                            <th>Giá riêng</th>
                            <th>Tồn kho</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($product->variants as $v)
                            <tr>
                                <td><b>{{ $v->size }}</b></td>
                                <td class="mono">{{ $v->sku ?: '—' }}</td>
                                <td class="mono">{{ $v->price ? number_format($v->price, 0, ',', '.') . ' đ' : 'Theo giá gốc' }}</td>
                                <td>
                                    @if($v->stock > 0)
                                        <span style="color:var(--success); font-weight:700;">Còn {{ $v->stock }} món</span>
                                    @else
                                        <span style="color:var(--danger); font-weight:700;">Hết hàng</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    function switchImage(src, el) {
        const main = document.getElementById('main-product-img');
        if (main) {
            main.style.opacity = '0';
            setTimeout(() => {
                main.src = src;
                main.style.opacity = '1';
            }, 120);
        }
        document.querySelectorAll('.sub-thumb').forEach(t => t.style.borderColor = 'var(--line)');
        el.style.borderColor = 'var(--gold)';
    }
</script>
@endpush
@endsection
