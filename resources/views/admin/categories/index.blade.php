@extends('layouts.app')
@section('title', 'Danh mục')
@section('crumb', 'Admin / Danh mục')

@section('content')
<div class="page__header">
    <div>
        <h1 class="page__title">Danh mục</h1>
        <p class="page__subtitle">Danh sách các danh mục chính (Click vào danh mục để xem các danh mục con)</p>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-gold">+ Thêm danh mục</a>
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
                    <th>Danh mục con</th>
                    <th>Số sản phẩm</th>
                    <th width="240px">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $category)
                <tr>
                    <td class="mono">{{ $category->id }}</td>
                    <td>
                        <a href="{{ route('admin.categories.show', $category->id) }}" style="font-size:14.5px; color:var(--ink); font-weight:600; font-family:'Fraunces',serif; text-decoration:none;">
                            {{ $category->name }}
                        </a>
                    </td>
                    <td>
                        @if($category->children_count > 0)
                            <a href="{{ route('admin.categories.show', $category->id) }}" style="font-size:12.5px; font-weight:600; color:var(--gold);">
                                {{ $category->children_count }} danh mục con
                            </a>
                        @else
                            <span style="color:var(--muted); font-size:12px;">0 danh mục con</span>
                        @endif
                    </td>
                    <td>
                        <b>{{ $category->total_products_count }}</b> sản phẩm
                    </td>
                    <td>
                        <a class="btn btn-ghost btn-sm" href="{{ route('admin.categories.show', $category->id) }}">Xem danh mục con</a>
                        <a class="btn btn-ghost btn-sm" href="{{ route('admin.categories.edit', $category->id) }}">Sửa</a>
                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger-outline btn-sm" onclick="return confirm('Bạn có chắc muốn xóa danh mục này?')">Xóa</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
