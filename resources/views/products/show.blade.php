@extends('layouts.store')
@section('title', $product->name . ' · Theia & Co.')

@section('content')

<!-- Breadcrumb -->
<div style="margin-bottom:20px; font-size:13px; color:var(--muted); display:flex; align-items:center; gap:6px;">
    <a href="{{ route('welcome') }}" style="color:var(--gold); font-weight:600;">Cửa Hàng</a>
    <span>/</span>
    <span>{{ $product->category->name ?? 'Trang sức' }}</span>
    <span>/</span>
    <b style="color:var(--ink);">{{ $product->name }}</b>
</div>

<div style="background:#fff; border:1px solid var(--line); border-radius:16px; padding:36px; display:flex; gap:40px; flex-wrap:wrap; box-shadow:0 4px 20px rgba(0,0,0,0.03);">
    
    <!-- Gallery Left Column -->
    <div style="width:380px; max-width:100%; flex-shrink:0;">
        <div style="border-radius:14px; overflow:hidden; border:1px solid var(--line); background:#FDFBF7; aspect-ratio:1/1; position:relative;">
            @php
                $mainImgSrc = $product->image ? (str_starts_with($product->image, 'http') ? $product->image : asset('storage/'.$product->image)) : ($product->images->first() ? (str_starts_with($product->images->first()->image_path, 'http') ? $product->images->first()->image_path : asset('storage/'.$product->images->first()->image_path)) : null);
            @endphp
            @if ($mainImgSrc)
                <img id="main-product-img" src="{{ $mainImgSrc }}" style="width:100%; height:100%; object-fit:cover; display:block; transition:opacity 0.2s ease;">
            @else
                <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; color:var(--muted); font-size:15px;">Chưa có ảnh</div>
            @endif

            <span style="position:absolute; top:12px; left:12px; background:rgba(20, 18, 16, 0.85); color:#fff; font-size:11.5px; font-weight:700; padding:4px 10px; border-radius:6px;">
                {{ $product->material }}
            </span>
        </div>

        <!-- Multi-image thumbnails row -->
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
            <div style="margin-top:14px;">
                <div style="font-size:11.5px; font-weight:700; text-transform:uppercase; color:var(--muted); margin-bottom:8px;">
                    Bộ sưu tập ảnh chi tiết ({{ count($allImgs) }} ảnh - Click xem):
                </div>
                <div style="display:flex; gap:10px; overflow-x:auto; padding-bottom:6px;">
                    @foreach($allImgs as $idx => $url)
                        <img src="{{ $url }}" onclick="switchImage('{{ $url }}', this)" class="sub-thumb" style="width:64px; height:64px; object-fit:cover; border-radius:8px; border:2px solid {{ $idx === 0 ? 'var(--gold)' : 'var(--line)' }}; cursor:pointer; background:#F8F6F1;">
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <!-- Product Right Information Column -->
    <div style="flex:1; min-width:300px; display:flex; flex-direction:column;">
        <div style="font-size:12px; text-transform:uppercase; color:var(--muted); font-weight:700; letter-spacing:1px; margin-bottom:6px;">
            Mã sản phẩm: <span class="mono" style="color:var(--ink);">{{ $product->sku }}</span>
        </div>

        <h1 style="font-family:'Fraunces',serif; font-size:28px; font-weight:700; color:var(--charcoal); margin-bottom:12px; line-height:1.25;">
            {{ $product->name }}
        </h1>

        <!-- Material, Weight & Gemstone Badges -->
        <div style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:18px;">
            <span style="background:#FAF2E0; color:#6B4E12; font-size:12px; font-weight:700; padding:4px 12px; border-radius:999px; border:1px solid #E5D2A5;">
                Chất liệu: {{ $product->material }}
            </span>
            <span style="background:#EDE8DE; color:#3E3831; font-size:12px; font-weight:700; padding:4px 12px; border-radius:999px;">
                Trọng lượng: {{ $product->weight }} chỉ
            </span>
            @if($product->gemstone)
                <span style="background:#EBF5EE; color:#1C5833; font-size:12px; font-weight:700; padding:4px 12px; border-radius:999px;">
                    Đính đá: {{ $product->gemstone }}
                </span>
            @endif
        </div>

        <!-- Price display -->
        <div style="background:#FAF7F0; border:1px solid var(--gold-border); border-radius:10px; padding:14px 20px; margin-bottom:20px; display:flex; align-items:baseline; gap:12px;">
            <span style="font-size:12px; text-transform:uppercase; font-weight:700; color:var(--muted);">Giá niêm yết:</span>
            <span style="font-family:'JetBrains Mono',monospace; font-size:26px; font-weight:700; color:var(--gold);">
                {{ number_format($product->price, 0, ',', '.') }} VNĐ
            </span>
        </div>

        <!-- Description -->
        <div style="margin-bottom:22px;">
            <label style="font-size:13px; font-weight:700; color:var(--ink); display:block; margin-bottom:6px;">Mô tả sản phẩm:</label>
            <p style="font-size:14.5px; line-height:1.7; color:#4A443C;">
                {{ $product->description ?: 'Sản phẩm được gia công bởi các nghệ nhân kim hoàn lành nghề, đảm bảo tiêu chuẩn vàng và độ bền bóng hoàn hảo.' }}
            </p>
        </div>

        <!-- Size Variants Table -->
        @if($product->variants->count() > 0)
            <div style="margin-bottom:24px; padding-top:18px; border-top:1px solid var(--line);">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                    <label style="font-size:13.5px; font-weight:700; color:var(--ink);">
                        Chọn Kích Cỡ (Size) &amp; Tình Trạng Tồn Kho:
                    </label>
                    <a href="#" onclick="alert('Hướng dẫn đo size: Quấn sợi chỉ quanh ngón tay hoặc cổ tay, đo chiều dài mm và đối chiếu với bảng size.'); return false;" style="font-size:12px; color:var(--gold); font-weight:600; text-decoration:underline;">
                        Hướng dẫn đo size
                    </a>
                </div>

                <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(140px, 1fr)); gap:10px;">
                    @foreach($product->variants as $v)
                        <div style="background:#FAF8F3; border:1px solid var(--line); border-radius:8px; padding:10px 12px; text-align:center;">
                            <div style="font-weight:700; font-size:13.5px; color:var(--ink); margin-bottom:2px;">
                                {{ $v->size }}
                            </div>
                            <div style="font-size:11px; color:var(--muted); margin-bottom:4px;">
                                {{ $v->price ? number_format($v->price, 0, ',', '.') . ' đ' : 'Giá gốc' }}
                            </div>
                            @if($v->stock > 0)
                                <span style="font-size:10.5px; font-weight:700; color:var(--success); background:#E6EFEA; padding:2px 8px; border-radius:4px;">
                                    Còn {{ $v->stock }} món
                                </span>
                            @else
                                <span style="font-size:10.5px; font-weight:700; color:var(--danger); background:#F8EBE9; padding:2px 8px; border-radius:4px;">
                                    Hết hàng
                                </span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div style="margin-bottom:20px; font-size:13.5px;">
                <span style="font-weight:700; color:var(--ink);">Tình trạng:</span>
                <span style="font-weight:700; color:{{ $product->stock > 0 ? 'var(--success)' : 'var(--danger)' }}; margin-left:6px;">
                    {{ $product->stock > 0 ? "Còn hàng trong kho ({$product->stock} sản phẩm)" : "Tạm hết hàng" }}
                </span>
            </div>
        @endif

        <!-- Action Buttons / Cart Form -->
        <div style="margin-top:auto; padding-top:16px; border-top:1px solid var(--line);">
            <form action="{{ route('cart.add', $product->id) }}" method="POST" style="display:flex; gap:12px; flex-wrap:wrap; align-items:center;">
                @csrf

                @if($product->variants->count() > 0)
                    <div style="width:100%; margin-bottom:6px;">
                        <label style="font-size:13px; font-weight:700; color:var(--ink); display:block; margin-bottom:4px;">
                            Phân loại kích thước:
                        </label>
                        <select name="variant" id="product-variant-select" style="width:100%; padding:10px 14px; border:1px solid var(--gold-border); border-radius:8px; font-size:13.5px; font-weight:600; background:#FAF8F5;">
                            <option value="Chưa chọn phân loại">-- Chưa chọn phân loại (Sẽ chọn sau) --</option>
                            @foreach($product->variants as $v)
                                <option value="{{ $v->size }}" {{ $v->stock <= 0 ? 'disabled' : '' }}>
                                    {{ $v->size }} {{ $v->price ? ' - ' . number_format($v->price, 0, ',', '.') . ' đ' : '' }} {{ $v->stock > 0 ? "(Còn {$v->stock} món)" : '(Hết hàng)' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div style="display:flex; align-items:center; gap:8px;">
                    <label style="font-size:13px; font-weight:700; color:var(--ink);">Số lượng:</label>
                    <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock > 0 ? $product->stock : 99 }}" style="width:70px; padding:10px; border:1px solid var(--line); border-radius:8px; font-size:14px; font-weight:700; text-align:center;">
                </div>

                <button type="submit" class="btn btn-gold" style="flex:1; min-width:180px; justify-content:center; padding:12px 24px; font-size:14.5px; font-weight:700;">
                    🛒 Thêm vào giỏ hàng
                </button>
                <a href="{{ route('welcome') }}" class="btn btn-ghost" style="padding:12px 20px; font-size:14.5px;">
                    Xem sản phẩm khác
                </a>
            </form>
        </div>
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
