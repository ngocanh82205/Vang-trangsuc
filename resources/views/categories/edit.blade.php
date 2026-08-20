@extends('layouts.app')
@section('title', 'Sửa loại trang sức')
@section('crumb', 'Loại trang sức / Sửa')

@section('content')
<div class="page__header">
    <div>
        <h1 class="page__title">Sửa loại trang sức</h1>
        <p class="page__subtitle">Cập nhật thông tin nhóm sản phẩm</p>
    </div>
    <a href="{{ route('categories.index') }}" class="btn btn-ghost">← Quay lại</a>
</div>
<div class="chain-divider"></div>

<div class="card">
    <form action="{{ route('categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-grid">
            <div class="field full">
                <label>Tên loại</label>
                <input type="text" name="name" value="{{ $category->name }}">
                @error('name') <div class="field-error">{{ $message }}</div> @enderror
            </div>
        </div>
        <div style="margin-top: 20px;">
            <button type="submit" class="btn btn-gold">Cập nhật</button>
        </div>
    </form>
</div>
@endsection
