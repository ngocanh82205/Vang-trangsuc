@extends('layouts.app')
@section('title', 'Quản lý Sản phẩm')
@section('crumb', 'Admin / Sản phẩm')

@section('content')
<div class="page__header">
    <div>
        <h1 class="page__title">Quản lý Sản phẩm</h1>
        <p class="page__subtitle">Danh sách toàn bộ trang sức đang kinh doanh trong hệ thống</p>
    </div>
    <a href="{{ route('admin.products.create') }}" class="btn btn-gold">+ Thêm sản phẩm</a>
</div>
<div class="chain-divider"></div>

<div class="card">
    @if ($products->isEmpty())
        <div class="empty-state">Chưa có sản phẩm nào. <a href="{{ route('admin.products.create') }}" style="color: var(--gold); font-weight:600;">Thêm sản phẩm đầu tiên</a>.</div>
    @else
        <table class="table-elegant">
            <thead>
                <tr>
                    <th>Ảnh</th>
                    <th>Mã SP</th>
                    <th>Tên sản phẩm</th>
                    <th>Loại</th>
                    <th>Chất liệu</th>
                    <th>Trọng lượng</th>
                    <th>Phân loại Size</th>
                    <th>Giá bán</th>
                    <th>Tồn kho</th>
                    <th width="200px">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                <tr>
                    <td>
                        <div style="position:relative; display:inline-block;">
                            @php
                                $imgSrc = $product->image ? (str_starts_with($product->image, 'http') ? $product->image : asset('storage/'.$product->image)) : ($product->images->first() ? (str_starts_with($product->images->first()->image_path, 'http') ? $product->images->first()->image_path : asset('storage/'.$product->images->first()->image_path)) : null);
                            @endphp
                            @if ($imgSrc)
                                <img src="{{ $imgSrc }}" class="thumb" alt="{{ $product->name }}">
                            @else
                                <div class="thumb-empty">—</div>
                            @endif
                            @if($product->images->count() > 0)
                                <span style="position:absolute; bottom:-4px; right:-4px; background:var(--charcoal); color:#fff; font-size:9px; font-weight:700; padding:1px 4px; border-radius:4px;">+{{ $product->images->count() }}</span>
                            @endif
                        </div>
                    </td>
                    <td class="mono">{{ $product->sku }}</td>
                    <td>
                        <a href="{{ route('admin.products.show', $product->id) }}" style="font-weight:600; color:var(--ink);">{{ $product->name }}</a>
                        @if($product->gemstone)
                            <div style="font-size:11.5px; color:var(--muted);">💎 {{ $product->gemstone }}</div>
                        @endif
                    </td>
                    <td>{{ $product->category->name ?? 'N/A' }}</td>
                    <td><span class="chip">{{ $product->material }}</span></td>
                    <td>{{ $product->weight }} chỉ</td>
                    <td>
                        @if($product->variants->count() > 0)
                            <div style="max-width:180px;">
                                @foreach($product->variants->take(3) as $v)
                                    <span class="chip-size" title="Tồn: {{ $v->stock }}">{{ $v->size }} ({{ $v->stock }})</span>
                                @endforeach
                                @if($product->variants->count() > 3)
                                    <span style="font-size:10px; color:var(--gold); font-weight:700;">+{{ $product->variants->count() - 3 }}</span>
                                @endif
                            </div>
                        @else
                            <span style="color:var(--muted); font-size:11.5px;">—</span>
                        @endif
                    </td>
                    <td class="mono">{{ number_format($product->price, 0, ',', '.') }} đ</td>
                    <td>
                        @if ($product->stock < 5)
                            <span class="chip chip-danger">{{ $product->stock }}</span>
                        @else
                            {{ $product->stock }}
                        @endif
                    </td>
                    <td>
                        <a class="btn btn-ghost btn-sm" href="{{ route('admin.products.show', $product->id) }}">Xem</a>
                        <a class="btn btn-ghost btn-sm" href="{{ route('admin.products.edit', $product->id) }}">Sửa</a>
                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger-outline btn-sm" onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">Xóa</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
