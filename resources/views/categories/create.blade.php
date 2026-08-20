@extends('layouts.app')
@section('title', 'Thêm loại trang sức')
@section('crumb', 'Loại trang sức / Thêm mới')

@section('content')
<div class="page__header">
    <div>
        <h1 class="page__title">Thêm loại trang sức</h1>
        <p class="page__subtitle">Tạo một nhóm sản phẩm mới</p>
    </div>
    <a href="{{ route('categories.index') }}" class="btn btn-ghost">← Quay lại</a>
</div>
<div class="chain-divider"></div>

<div class="card">
    <form action="{{ route('categories.store') }}" method="POST">
        @csrf
        <div class="form-grid">
            <div class="field full">
                <label>Tên loại</label>
                <input type="text" name="name" placeholder="VD: Nhẫn" value="{{ old('name') }}">
                @error('name') <div class="field-error">{{ $message }}</div> @enderror
            </div>
        </div>
        <div style="margin-top: 20px;">
            <button type="submit" class="btn btn-gold">Lưu loại trang sức</button>
        </div>
    </form>
</div>
@endsection
