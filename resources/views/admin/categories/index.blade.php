@extends('layouts.app')
@section('title', 'Quản lý Loại trang sức')
@section('crumb', 'Admin / Loại trang sức')

@section('content')
<div class="page__header">
    <div>
        <h1 class="page__title">Quản lý Phân cấp Danh mục</h1>
        <p class="page__subtitle">Cấu trúc danh mục cha (Bảng giá vàng, Sản phẩm tích lũy, Trang sức) và các danh mục con</p>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-gold">+ Thêm danh mục mới</a>
</div>
<div class="chain-divider"></div>

<div class="card">
    @if ($categories->isEmpty())
        <div class="empty-state">Chưa có danh mục nào. <a href="{{ route('admin.categories.create') }}" style="color: var(--gold); font-weight:600;">Thêm danh mục đầu tiên</a>.</div>
    @else
        <table class="table-elegant">
            <thead>
                <tr>
                    <th style="width:60px;">ID</th>
                    <th>Tên danh mục</th>
                    <th>Cấp độ (Danh mục cha)</th>
                    <th>Danh mục con</th>
                    <th>Số sản phẩm</th>
                    <th width="200px">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $category)
                <tr>
                    <td class="mono">{{ $category->id }}</td>
                    <td>
                        @if(!$category->parent_id)
                            <b style="font-size:14.5px; color:var(--ink); font-family:'Fraunces',serif;">👑 {{ $category->name }}</b>
                        @else
                            <span style="padding-left:14px; color:#423A31; font-weight:600;">↳ {{ $category->name }}</span>
                        @endif
                    </td>
                    <td>
                        @if ($category->parent)
                            <span class="chip" style="background:#FAF2E0; color:#6B4E12; font-size:11px;">
                                Thuộc: {{ $category->parent->name }}
                            </span>
                        @else
                            <span class="chip" style="background:var(--charcoal); color:var(--gold-light); font-size:11px;">
                                ★ Danh mục Gốc (Cha)
                            </span>
                        @endif
                    </td>
                    <td>
                        @if($category->children->count() > 0)
                            <span style="font-size:12px; font-weight:600; color:var(--gold);">
                                {{ $category->children->count() }} danh mục con
                            </span>
                        @else
                            <span style="color:var(--muted); font-size:11px;">—</span>
                        @endif
                    </td>
                    <td>
                        <b>{{ $category->products_count ?? $category->products->count() }}</b> món
                    </td>
                    <td>
                        <a class="btn btn-ghost btn-sm" href="{{ route('admin.categories.show', $category->id) }}">Xem</a>
                        <a class="btn btn-ghost btn-sm" href="{{ route('admin.categories.edit', $category->id) }}">Sửa</a>
                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger-outline btn-sm" onclick="return confirm('Bạn có chắc muốn xóa danh mục này? Các danh mục con liên quan cũng sẽ bị ảnh hưởng.')">Xóa</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
