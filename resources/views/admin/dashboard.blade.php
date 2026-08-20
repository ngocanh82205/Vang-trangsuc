@extends('layouts.app')
@section('title', 'Bảng điều khiển Quản trị (Admin)')
@section('crumb', 'Admin / Bảng điều khiển')

@section('content')
<div class="page__header">
    <div>
        <h1 class="page__title">Chào mừng trở lại, {{ Auth::user()->name }}</h1>
        <p class="page__subtitle">Tổng quan tình hình kinh doanh cửa hàng vàng & trang sức</p>
    </div>
    <div style="display:flex; gap:10px;">
        <a href="{{ route('admin.products.create') }}" class="btn btn-gold">+ Thêm sản phẩm</a>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-ghost">+ Thêm danh mục</a>
        <a href="{{ route('admin.users.create') }}" class="btn btn-ghost">+ Thêm người dùng</a>
    </div>
</div>
<div class="chain-divider"></div>

<div class="stat-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
    <div class="stat-card">
        <div class="stat-card__label">Loại trang sức</div>
        <div class="stat-card__value">{{ $totalCategories }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-card__label">Tổng sản phẩm</div>
        <div class="stat-card__value">{{ $totalProducts }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-card__label">Người dùng</div>
        <div class="stat-card__value" style="color:var(--gold);">{{ $totalUsers }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-card__label">Giá trị tồn kho</div>
        <div class="stat-card__value mono" style="font-size:19px;">{{ number_format($totalInventoryValue, 0, ',', '.') }} đ</div>
    </div>
    <div class="stat-card">
        <div class="stat-card__label">Sắp hết hàng</div>
        <div class="stat-card__value" style="color: var(--danger);">{{ $lowStockProducts->count() }}</div>
    </div>
</div>

<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
        <h2 class="card__title" style="margin:0;">Sản phẩm mới thêm gần đây</h2>
        <a href="{{ route('admin.products.index') }}" style="font-size:13px; color:var(--gold); font-weight:600;">Xem tất cả sản phẩm →</a>
    </div>

    @if ($recentProducts->isEmpty())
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
                    <th>Giá bán</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($recentProducts as $product)
                <tr>
                    <td>
                        @php
                            $imgSrc = $product->image ? (str_starts_with($product->image, 'http') ? $product->image : asset('storage/'.$product->image)) : ($product->images->first() ? (str_starts_with($product->images->first()->image_path, 'http') ? $product->images->first()->image_path : asset('storage/'.$product->images->first()->image_path)) : null);
                        @endphp
                        @if ($imgSrc)
                            <img src="{{ $imgSrc }}" class="thumb" alt="{{ $product->name }}">
                        @else
                            <div class="thumb-empty">—</div>
                        @endif
                    </td>
                    <td class="mono">{{ $product->sku }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->name ?? 'N/A' }}</td>
                    <td><span class="chip">{{ $product->material }}</span></td>
                    <td class="mono">{{ number_format($product->price, 0, ',', '.') }} đ</td>
                    <td>
                        <a href="{{ route('admin.products.show', $product->id) }}" class="btn btn-ghost btn-sm">Xem</a>
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-ghost btn-sm">Sửa</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

<div class="card">
    <h2 class="card__title">Cảnh báo sắp hết hàng <span style="color: var(--muted); font-weight: 400; font-size: 13px;">(tồn kho &lt; 5)</span></h2>

    @if ($lowStockProducts->isEmpty())
        <div class="empty-state">Không có sản phẩm nào sắp hết hàng. Mọi thứ đều ổn định.</div>
    @else
        <table class="table-elegant">
            <thead>
                <tr>
                    <th>Mã SP</th>
                    <th>Tên sản phẩm</th>
                    <th>Loại</th>
                    <th>Tồn kho</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($lowStockProducts as $product)
                <tr>
                    <td class="mono">{{ $product->sku }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->name ?? 'N/A' }}</td>
                    <td><span class="chip chip-danger">{{ $product->stock }} còn lại</span></td>
                    <td><a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-ghost btn-sm">Nhập thêm hàng</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
