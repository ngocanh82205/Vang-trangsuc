@extends('layouts.app')
@section('title', 'Danh mục con: ' . $category->name)
@section('crumb', 'Admin / Danh mục / ' . $category->name)

@section('content')
<div class="page__header">
    <div>
        <h1 class="page__title">Danh mục: {{ $category->name }}</h1>
        <p class="page__subtitle">Danh sách các danh mục con thuộc danh mục "{{ $category->name }}"</p>
    </div>
    <div style="display:flex; gap:8px;">
        <a href="{{ route('admin.categories.create', ['parent_id' => $category->id]) }}" class="btn btn-gold btn-sm">+ Thêm danh mục con</a>
        <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-ghost btn-sm">Sửa danh mục này</a>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-ghost btn-sm">Quay lại</a>
    </div>
</div>
<div class="chain-divider"></div>

<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
        <h2 class="card__title" style="margin:0;">Danh mục con ({{ $category->children->count() }})</h2>
    </div>

    @if ($category->children->isEmpty())
        <div class="empty-state">
            Chưa có danh mục con nào trong "{{ $category->name }}".
            <div style="margin-top:10px;">
                <a href="{{ route('admin.categories.create', ['parent_id' => $category->id]) }}" class="btn btn-gold btn-sm">+ Thêm danh mục con đầu tiên</a>
            </div>
        </div>
    @else
        <table class="table-elegant">
            <thead>
                <tr>
                    <th style="width:60px;">ID</th>
                    <th>Tên danh mục con</th>
                    <th>Số sản phẩm</th>
                    <th width="180px">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($category->children as $child)
                <tr>
                    <td class="mono">{{ $child->id }}</td>
                    <td>
                        <b style="font-size:14px; color:var(--ink);">{{ $child->name }}</b>
                    </td>
                    <td>
                        <b>{{ $child->total_products_count }}</b> sản phẩm
                    </td>
                    <td>
                        <a class="btn btn-ghost btn-sm" href="{{ route('admin.categories.edit', $child->id) }}">Sửa</a>
                        <form action="{{ route('admin.categories.destroy', $child->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger-outline btn-sm" onclick="return confirm('Bạn có chắc muốn xóa danh mục con này?')">Xóa</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
