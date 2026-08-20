@extends('layouts.app')
@section('title', 'Loại trang sức')
@section('crumb', 'Loại trang sức')

@section('content')
<div class="page__header">
    <div>
        <h1 class="page__title">Loại trang sức</h1>
        <p class="page__subtitle">Quản lý các nhóm sản phẩm: nhẫn, dây chuyền, vòng tay...</p>
    </div>
    <a href="{{ route('categories.create') }}" class="btn btn-gold">+ Thêm loại</a>
</div>
<div class="chain-divider"></div>

<div class="card">
    @if ($categories->isEmpty())
        <div class="empty-state">Chưa có loại trang sức nào. <a href="{{ route('categories.create') }}" style="color: var(--gold); font-weight:600;">Thêm loại đầu tiên</a>.</div>
    @else
        <table class="table-elegant">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên loại</th>
                    <th width="220px">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $category)
                <tr>
                    <td class="mono">{{ $category->id }}</td>
                    <td>{{ $category->name }}</td>
                    <td>
                        <a class="btn btn-ghost btn-sm" href="{{ route('categories.show', $category->id) }}">Xem</a>
                        <a class="btn btn-ghost btn-sm" href="{{ route('categories.edit', $category->id) }}">Sửa</a>
                        <form action="{{ route('categories.destroy', $category->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger-outline btn-sm" onclick="return confirm('Bạn có chắc muốn xóa?')">Xóa</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
