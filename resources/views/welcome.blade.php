@extends('layouts.store')
@section('title', 'Cửa Hàng Vàng Bạc Đá Quý & Sản Phẩm Tích Lũy')

@section('content')

<!-- 1. BẢNG GIÁ VÀNG, BẠC HÔM NAY (Theo đúng mục đầu trong menu) -->
<div id="price-board" class="price-board" style="background:#ffffff; border:1px solid #E2D7C3; border-radius:14px; padding:22px 26px; margin-bottom:36px; box-shadow:0 6px 24px rgba(184, 137, 43, 0.08);">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:16px; border-bottom:1px solid var(--line); padding-bottom:12px;">
        <div style="display:flex; align-items:center; gap:10px;">
            <div style="width:32px; height:32px; border-radius:50%; background:#FAF4E6; border:1.5px solid var(--gold); display:flex; align-items:center; justify-content:center; font-size:16px;">📈</div>
            <div>
                <h2 style="font-family:'Fraunces',serif; font-size:20px; font-weight:700; color:var(--maroon); margin:0;">
                    Bảng Giá Vàng, Bạc Hôm Nay
                </h2>
                <p style="font-size:12px; color:var(--muted); margin:2px 0 0;">Cập nhật lúc: {{ date('d/m/Y - H:i') }} (Đơn vị tính: 1.000 VNĐ / Chỉ)</p>
            </div>
        </div>
        <div>
            <span style="display:inline-flex; align-items:center; gap:6px; background:#E9F4EE; color:#276643; font-size:12px; font-weight:700; padding:4px 12px; border-radius:999px;">
                <span style="width:7px; height:7px; border-radius:50%; background:#276643;"></span> Thị trường đang giao dịch
            </span>
        </div>
    </div>

    <!-- Gold Price Table -->
    <div style="overflow-x:auto;">
        <table class="table-elegant" style="width:100%; font-size:13.5px; border-collapse:collapse;">
            <thead>
                <tr style="background:#FAF8F5;">
                    <th style="padding:10px 14px; text-align:left; font-weight:700; color:var(--charcoal);">LOẠI VÀNG / BẠC</th>
                    <th style="padding:10px 14px; text-align:right; font-weight:700; color:var(--charcoal);">GIÁ MUA VÀO (VNĐ)</th>
                    <th style="padding:10px 14px; text-align:right; font-weight:700; color:var(--charcoal);">GIÁ BÁN RA (VNĐ)</th>
                    <th style="padding:10px 14px; text-align:center; font-weight:700; color:var(--charcoal);">XU HƯỚNG</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="padding:10px 14px; border-bottom:1px solid var(--line);"><b>👑 Vàng miếng SJC 999.9</b></td>
                    <td style="padding:10px 14px; text-align:right; font-family:'JetBrains Mono',monospace; font-weight:700; border-bottom:1px solid var(--line);">8.950.000 đ</td>
                    <td style="padding:10px 14px; text-align:right; font-family:'JetBrains Mono',monospace; font-weight:700; color:var(--gold); border-bottom:1px solid var(--line);">9.150.000 đ</td>
                    <td style="padding:10px 14px; text-align:center; color:var(--success); font-weight:700; border-bottom:1px solid var(--line);">▲ +20.000</td>
                </tr>
                <tr>
                    <td style="padding:10px 14px; border-bottom:1px solid var(--line);"><b>💍 Nhẫn tròn trơn ép vỉ Kim Gia Bảo 999.9</b></td>
                    <td style="padding:10px 14px; text-align:right; font-family:'JetBrains Mono',monospace; font-weight:700; border-bottom:1px solid var(--line);">8.800.000 đ</td>
                    <td style="padding:10px 14px; text-align:right; font-family:'JetBrains Mono',monospace; font-weight:700; color:var(--gold); border-bottom:1px solid var(--line);">8.980.000 đ</td>
                    <td style="padding:10px 14px; text-align:center; color:var(--success); font-weight:700; border-bottom:1px solid var(--line);">▲ +15.000</td>
                </tr>
                <tr>
                    <td style="padding:10px 14px; border-bottom:1px solid var(--line);"><b>✨ Vàng Nữ Trang 24K (99.99%)</b></td>
                    <td style="padding:10px 14px; text-align:right; font-family:'JetBrains Mono',monospace; font-weight:700; border-bottom:1px solid var(--line);">8.720.000 đ</td>
                    <td style="padding:10px 14px; text-align:right; font-family:'JetBrains Mono',monospace; font-weight:700; color:var(--gold); border-bottom:1px solid var(--line);">8.920.000 đ</td>
                    <td style="padding:10px 14px; text-align:center; color:var(--success); font-weight:700; border-bottom:1px solid var(--line);">▲ +10.000</td>
                </tr>
                <tr>
                    <td style="padding:10px 14px; border-bottom:1px solid var(--line);"><b>💎 Vàng Nữ Trang 18K (75%)</b></td>
                    <td style="padding:10px 14px; text-align:right; font-family:'JetBrains Mono',monospace; font-weight:700; border-bottom:1px solid var(--line);">6.480.000 đ</td>
                    <td style="padding:10px 14px; text-align:right; font-family:'JetBrains Mono',monospace; font-weight:700; color:var(--gold); border-bottom:1px solid var(--line);">6.880.000 đ</td>
                    <td style="padding:10px 14px; text-align:center; color:var(--success); font-weight:700; border-bottom:1px solid var(--line);">▲ +10.000</td>
                </tr>
                <tr>
                    <td style="padding:10px 14px; border-bottom:1px solid var(--line);"><b>🪙 Bạc miếng Ngân Gia Bảo 99.9%</b></td>
                    <td style="padding:10px 14px; text-align:right; font-family:'JetBrains Mono',monospace; font-weight:700; border-bottom:1px solid var(--line);">1.250.000 đ / Lượng</td>
                    <td style="padding:10px 14px; text-align:right; font-family:'JetBrains Mono',monospace; font-weight:700; color:var(--gold); border-bottom:1px solid var(--line);">1.320.000 đ / Lượng</td>
                    <td style="padding:10px 14px; text-align:center; color:var(--muted); font-weight:700; border-bottom:1px solid var(--line);">— Ổn định</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- 2. Danh Mục Sản Phẩm & Bộ Lọc Phân Cấp -->
<div id="products-section" style="display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:14px; margin-bottom:20px;">
    <div>
        <h2 style="font-family:'Fraunces',serif; font-size:24px; font-weight:700; color:var(--maroon); margin-bottom:4px;">
            @if($selectedCategory)
                Danh Mục: {{ $selectedCategory->name }}
            @else
                Sản Phẩm Vàng Tích Lũy &amp; Trang Sức Cao Cấp
            @endif
        </h2>
        <p style="font-size:13.5px; color:var(--muted);">
            Tìm thấy {{ $products->total() }} sản phẩm đang có sẵn tại hệ thống
        </p>
    </div>

    <!-- Quick filter pill links -->
    <div style="display:flex; gap:6px; flex-wrap:wrap;">
        <a href="{{ route('welcome') }}" class="btn {{ !request('category_id') ? 'btn-maroon' : 'btn-ghost' }} btn-sm" style="border-radius:999px;">
            Tất cả sản phẩm
        </a>
        @foreach($parentCategories as $pCat)
            <a href="{{ route('welcome', ['category_id' => $pCat->id]) }}" class="btn {{ request('category_id') == $pCat->id ? 'btn-maroon' : 'btn-ghost' }} btn-sm" style="border-radius:999px;">
                {{ $pCat->name }}
            </a>
        @endforeach
    </div>
</div>

<!-- 3. Products Grid -->
@if ($products->isEmpty())
    <div style="background:#fff; border:1px solid var(--line); border-radius:14px; padding:60px 20px; text-align:center; color:var(--muted);">
        <div style="font-size:36px; margin-bottom:12px;">💍</div>
        <h3 style="font-family:'Fraunces',serif; font-size:18px; font-weight:600; color:var(--ink); margin-bottom:6px;">Chưa có sản phẩm trong danh mục này</h3>
        <p style="font-size:13px; margin-bottom:16px;">Vui lòng chọn danh mục khác hoặc quay về xem tất cả sản phẩm.</p>
        <a href="{{ route('welcome') }}" class="btn btn-maroon btn-sm">Xem tất cả sản phẩm</a>
    </div>
@else
    <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(270px, 1fr)); gap:24px; margin-bottom:40px;">
        @foreach ($products as $product)
            @php
                $imgSrc = $product->image ? (str_starts_with($product->image, 'http') ? $product->image : asset('storage/'.$product->image)) : ($product->images->first() ? (str_starts_with($product->images->first()->image_path, 'http') ? $product->images->first()->image_path : asset('storage/'.$product->images->first()->image_path)) : null);
                $detailUrl = route('products.show', $product->id);
            @endphp
            <div style="background:#ffffff; border:1px solid var(--line); border-radius:14px; overflow:hidden; display:flex; flex-direction:column; box-shadow:0 2px 10px rgba(0,0,0,0.03); transition:all 0.2s ease;">
                
                <!-- Product Image & Overlay Badges -->
                <div style="position:relative; aspect-ratio:1/1; background:#F8F6F1; overflow:hidden; border-bottom:1px solid var(--line);">
                    <a href="{{ $detailUrl }}" style="display:block; width:100%; height:100%;">
                        @if ($imgSrc)
                            <img src="{{ $imgSrc }}" alt="{{ $product->name }}" style="width:100%; height:100%; object-fit:cover; display:block;">
                        @else
                            <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; color:var(--muted); font-size:13px;">Chưa có ảnh</div>
                        @endif
                    </a>

                    <!-- Top Left Material Tag -->
                    <span style="position:absolute; top:10px; left:10px; background:rgba(20, 18, 16, 0.85); backdrop-filter:blur(6px); color:#fff; font-size:11px; font-weight:700; padding:3px 9px; border-radius:6px; border:1px solid rgba(184, 137, 43, 0.4);">
                        {{ $product->material }}
                    </span>

                    <!-- Top Right Multi-image Count Tag -->
                    @if($product->images->count() > 0)
                        <span style="position:absolute; top:10px; right:10px; background:var(--gold); color:#fff; font-size:10px; font-weight:700; padding:2px 7px; border-radius:6px;">
                            +{{ $product->images->count() }} ảnh
                        </span>
                    @endif
                </div>

                <!-- Product Content Info -->
                <div style="padding:18px 20px; flex:1; display:flex; flex-direction:column;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">
                        <span style="font-size:11px; font-weight:600; text-transform:uppercase; color:var(--muted); letter-spacing:0.5px;">
                            {{ $product->category->name ?? 'Trang sức' }} • <span class="mono">{{ $product->sku }}</span>
                        </span>
                        <span style="font-size:11.5px; font-weight:600; color:#524B43;">
                            ⚖️ {{ $product->weight }} chỉ
                        </span>
                    </div>

                    <h3 style="font-family:'Fraunces',serif; font-size:16.5px; font-weight:700; margin-bottom:8px; line-height:1.3;">
                        <a href="{{ $detailUrl }}" style="color:var(--charcoal);">
                            {{ $product->name }}
                        </a>
                    </h3>

                    @if($product->gemstone)
                        <div style="font-size:12px; color:#2E6041; font-weight:600; margin-bottom:8px;">
                            💎 Đính đá: {{ $product->gemstone }}
                        </div>
                    @endif

                    <!-- Size variants preview tags -->
                    @if($product->variants->count() > 0)
                        <div style="margin-bottom:12px;">
                            <div style="font-size:11px; color:var(--muted); font-weight:600; margin-bottom:4px;">Kích cỡ sẵn có:</div>
                            <div style="display:flex; gap:4px; flex-wrap:wrap;">
                                @foreach($product->variants->take(3) as $v)
                                    <span style="background:#F2EDE4; color:#3F3932; font-size:10.5px; font-weight:600; padding:2px 7px; border-radius:5px;">
                                        {{ $v->size }}
                                    </span>
                                @endforeach
                                @if($product->variants->count() > 3)
                                    <span style="font-size:10px; color:var(--gold); font-weight:700; padding:2px;">+{{ $product->variants->count() - 3 }}</span>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- Price & Buy Button Footer -->
                    <div style="margin-top:auto; padding-top:14px; border-top:1px solid var(--line); display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <div style="font-size:10.5px; text-transform:uppercase; color:var(--muted); font-weight:600;">Giá niêm yết</div>
                            <div style="font-family:'JetBrains Mono',monospace; font-weight:700; font-size:17px; color:var(--maroon);">
                                {{ number_format($product->price, 0, ',', '.') }} đ
                            </div>
                        </div>

                        <a href="{{ $detailUrl }}" class="btn btn-maroon btn-sm">
                            Xem &amp; Mua
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div style="display:flex; justify-content:center; margin-top:20px;">
        {{ $products->links() }}
    </div>
@endif

@endsection
