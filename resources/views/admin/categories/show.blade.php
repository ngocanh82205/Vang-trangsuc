@extends('layouts.app')
@section('title', 'Chi tiết loại trang sức')
@section('crumb', 'Admin / Loại trang sức / Chi tiết')

@section('content')
<div class="page__header">
    <div>
        <h1 class="page__title">Chi tiết loại trang sức: {{ $category->name }}</h1>
    </div>
    <div style="display:flex; gap:8px;">
        <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-gold btn-sm">Sửa</a>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-ghost btn-sm">← Quay lại</a>
    </div>
</div>
<div class="chain-divider"></div>

<div class="card">
    <div class="field">
        <label>Tên loại</label>
        <p style="margin:0; font-size:16px; font-weight:600;">{{ $category->name }}</p>
    </div>
    <div class="field" style="margin-top:14px;">
        <label>Số lượng sản phẩm thuộc loại này</label>
        <p style="margin:0; font-size:15px;">{{ $category->products->count() }} sản phẩm</p>
    </div>
</div>
@endsection
