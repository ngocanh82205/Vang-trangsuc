@extends('layouts.app')
@section('title', 'Trang chủ quản lý')
@section('crumb', 'Trang chủ quản lý')

@section('content')
<div class="page__header">
    <div>
        <h1 class="page__title">Chào mừng trở lại</h1>
        <p class="page__subtitle">Tổng quan tình hình cửa hàng vàng - trang sức của bạn</p>
    </div>
</div>
<div class="chain-divider"></div>

<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-card__label">Loại trang sức</div>
        <div class="stat-card__value">{{ $totalCategories }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-card__label">Tổng sản phẩm</div>
        <div class="stat-card__value">{{ $totalProducts }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-card__label">Giá trị tồn kho</div>
        <div class="stat-card__value mono">{{ number_format($totalInventoryValue, 0, ',', '.') }} đ</div>
    </div>
    <div class="stat-card">
        <div class="stat-card__label">Sắp hết hàng</div>
        <div class="stat-card__value" style="color: var(--danger);">{{ $lowStockProducts->count() }}</div>
    </div>
</div>

<div class="card">
    <h2 class="card__title">Sản phẩm mới thêm gần đây</h2>

    @if ($recentProducts->isEmpty())
        <div class="empty-state">Chưa có sản phẩm nào. <a href="{{ route('products.create') }}" style="color: var(--gold); font-weight:600;">Thêm sản phẩm đầu tiên</a>.</div>
    @else
        <table class="table-elegant">
            <thead>
                <tr>
                    <th>Ảnh</th>
                    <th>Mã SP</th>
                    <th>Tên sản phẩm</th>
                    <th>Loại</th>
                    <th>Chất liệu</th>
                    <th>Giá bán</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($recentProducts as $product)
                <tr>
                    <td>
                        @if ($product->image)
                            <img src="{{ str_starts_with($product->image, 'http') ? $product->image : asset('storage/'.$product->image) }}" class="thumb" alt="{{ $product->name }}">
                        @elseif ($product->images->first())
                            <img src="{{ str_starts_with($product->images->first()->image_path, 'http') ? $product->images->first()->image_path : asset('storage/'.$product->images->first()->image_path) }}" class="thumb" alt="{{ $product->name }}">
                        @else
                            <div class="thumb-empty">—</div>
                        @endif
                    </td>
                    <td class="mono">{{ $product->sku }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->name ?? 'N/A' }}</td>
                    <td><span class="chip">{{ $product->material }}</span></td>
                    <td class="mono">{{ number_format($product->price, 0, ',', '.') }} đ</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

<div class="card">
    <h2 class="card__title">Cảnh báo sắp hết hàng <span style="color: var(--muted); font-weight: 400; font-size: 13px;">(tồn kho &lt; 5)</span></h2>

    @if ($lowStockProducts->isEmpty())
        <div class="empty-state">Không có sản phẩm nào sắp hết hàng. Mọi thứ đều ổn.</div>
    @else
        <table class="table-elegant">
            <thead>
                <tr>
                    <th>Mã SP</th>
                    <th>Tên sản phẩm</th>
                    <th>Loại</th>
                    <th>Tồn kho</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($lowStockProducts as $product)
                <tr>
                    <td class="mono">{{ $product->sku }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->name ?? 'N/A' }}</td>
                    <td><span class="chip chip-danger">{{ $product->stock }} còn lại</span></td>
                    <td><a href="{{ route('products.edit', $product->id) }}" class="btn btn-ghost btn-sm">Nhập thêm hàng</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
