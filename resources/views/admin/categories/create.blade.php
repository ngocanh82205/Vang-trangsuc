@extends('layouts.app')
@section('title', 'Thêm danh mục mới')
@section('crumb', 'Admin / Danh mục / Thêm mới')

@section('content')
<div class="page__header">
    <div>
        <h1 class="page__title">Thêm danh mục mới</h1>
        <p class="page__subtitle">Tạo danh mục cha hoặc danh mục con theo cấu trúc phân cấp</p>
    </div>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-ghost">Quay lại</a>
</div>
<div class="chain-divider"></div>

<div class="card" style="max-width:650px;">
    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf
        <div class="form-grid">
            <div class="field full">
                <label>Thuộc danh mục cha (Để trống nếu đây là Danh mục gốc / Cha):</label>
                <select name="parent_id">
                    <option value="">-- Là danh mục Gốc (Cha) --</option>
                    @foreach ($parentCategories as $pCat)
                        <option value="{{ $pCat->id }}" {{ (old('parent_id', request('parent_id')) == $pCat->id) ? 'selected' : '' }}>
                            {{ $pCat->name }}
                        </option>
                    @endforeach
                </select>
                @error('parent_id') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="field full">
                <label>Tên danh mục <span style="color:var(--danger)">*</span></label>
                <input type="text" name="name" placeholder="VD: Nhẫn tròn ép vỉ, Vòng tay, Vàng tích luỹ..." value="{{ old('name') }}" required>
                @error('name') <div class="field-error">{{ $message }}</div> @enderror
            </div>
        </div>
        <div style="margin-top: 24px; display:flex; gap:10px;">
            <button type="submit" class="btn btn-gold">Lưu danh mục</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-ghost">Hủy</a>
        </div>
    </form>
</div>
@endsection
