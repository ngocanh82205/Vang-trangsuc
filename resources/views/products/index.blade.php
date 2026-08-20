@extends('layouts.store')
@section('title', 'Tất Cả Sản Phẩm Vàng & Trang Sức')

@section('content')
<div style="margin-bottom:24px;">
    <h1 style="font-family:'Fraunces',serif; font-size:32px; font-weight:700; color:var(--charcoal); margin-bottom:6px;">
        Tất Cả Trang Sức Đang Kinh Doanh
    </h1>
    <p style="font-size:14px; color:var(--muted);">
        Danh mục tổng hợp toàn bộ các mẫu nhẫn, dây chuyền, vòng tay, bông tai và lắc chân cao cấp
    </p>
</div>

<!-- Products Grid -->
@if ($products->isEmpty())
    <div style="background:#fff; border:1px solid var(--line); border-radius:14px; padding:60px 20px; text-align:center; color:var(--muted);">
        <div style="font-size:36px; margin-bottom:12px;">💍</div>
        <h3 style="font-family:'Fraunces',serif; font-size:18px; font-weight:600; color:var(--ink); margin-bottom:6px;">Chưa có sản phẩm nào</h3>
        <a href="{{ route('welcome') }}" class="btn btn-gold btn-sm">Quay về trang chủ</a>
    </div>
@else
    <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(270px, 1fr)); gap:24px; margin-bottom:40px;">
        @foreach ($products as $product)
            @php
                $imgSrc = $product->image ? (str_starts_with($product->image, 'http') ? $product->image : asset('storage/'.$product->image)) : ($product->images->first() ? (str_starts_with($product->images->first()->image_path, 'http') ? $product->images->first()->image_path : asset('storage/'.$product->images->first()->image_path)) : null);
                $detailUrl = route('products.show', $product->id);
            @endphp
            <div style="background:#ffffff; border:1px solid var(--line); border-radius:14px; overflow:hidden; display:flex; flex-direction:column; box-shadow:0 2px 10px rgba(0,0,0,0.03); transition:all 0.2s ease;">
                
                <div style="position:relative; aspect-ratio:1/1; background:#F8F6F1; overflow:hidden; border-bottom:1px solid var(--line);">
                    <a href="{{ $detailUrl }}" style="display:block; width:100%; height:100%;">
                        @if ($imgSrc)
                            <img src="{{ $imgSrc }}" alt="{{ $product->name }}" style="width:100%; height:100%; object-fit:cover; display:block;">
                        @else
                            <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; color:var(--muted); font-size:13px;">Chưa có ảnh</div>
                        @endif
                    </a>

                    <span style="position:absolute; top:10px; left:10px; background:rgba(20, 18, 16, 0.85); backdrop-filter:blur(6px); color:#fff; font-size:11px; font-weight:700; padding:3px 9px; border-radius:6px; border:1px solid rgba(184, 137, 43, 0.4);">
                        {{ $product->material }}
                    </span>

                    @if($product->images->count() > 0)
                        <span style="position:absolute; top:10px; right:10px; background:var(--gold); color:#fff; font-size:10px; font-weight:700; padding:2px 7px; border-radius:6px;">
                            +{{ $product->images->count() }} ảnh
                        </span>
                    @endif
                </div>

                <div style="padding:18px 20px; flex:1; display:flex; flex-direction:column;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">
                        <span style="font-size:11px; font-weight:600; text-transform:uppercase; color:var(--muted); letter-spacing:0.5px;">
                            {{ $product->category->name ?? 'Trang sức' }} • <span class="mono">{{ $product->sku }}</span>
                        </span>
                        <span style="font-size:11.5px; font-weight:600; color:#524B43;">
                            ⚖️ {{ $product->weight }} chỉ
                        </span>
                    </div>

                    <h3 style="font-family:'Fraunces',serif; font-size:17px; font-weight:700; margin-bottom:8px; line-height:1.3;">
                        <a href="{{ $detailUrl }}" style="color:var(--charcoal);">
                            {{ $product->name }}
                        </a>
                    </h3>

                    @if($product->gemstone)
                        <div style="font-size:12px; color:#2E6041; font-weight:600; margin-bottom:8px;">
                            💎 Đính đá: {{ $product->gemstone }}
                        </div>
                    @endif

                    @if($product->variants->count() > 0)
                        <div style="margin-bottom:12px;">
                            <div style="font-size:11px; color:var(--muted); font-weight:600; margin-bottom:4px;">Kích cỡ sẵn có:</div>
                            <div style="display:flex; gap:4px; flex-wrap:wrap;">
                                @foreach($product->variants->take(4) as $v)
                                    <span style="background:#F2EDE4; color:#3F3932; font-size:10.5px; font-weight:600; padding:2px 7px; border-radius:5px;">
                                        {{ $v->size }}
                                    </span>
                                @endforeach
                                @if($product->variants->count() > 4)
                                    <span style="font-size:10px; color:var(--gold); font-weight:700; padding:2px;">+{{ $product->variants->count() - 4 }}</span>
                                @endif
                            </div>
                        </div>
                    @endif

                    <div style="margin-top:auto; padding-top:14px; border-top:1px solid var(--line); display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <div style="font-size:10.5px; text-transform:uppercase; color:var(--muted); font-weight:600;">Giá bán</div>
                            <div style="font-family:'JetBrains Mono',monospace; font-weight:700; font-size:17px; color:var(--gold);">
                                {{ number_format($product->price, 0, ',', '.') }} đ
                            </div>
                        </div>

                        <a href="{{ $detailUrl }}" class="btn btn-gold btn-sm">
                            Xem &amp; Mua
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif

@endsection
