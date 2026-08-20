@extends('layouts.app')
@section('title', 'Sửa danh mục')
@section('crumb', 'Admin / Danh mục / Sửa')

@section('content')
<div class="page__header">
    <div>
        <h1 class="page__title">Sửa danh mục: {{ $category->name }}</h1>
        <p class="page__subtitle">Cập nhật thông tin và phân cấp danh mục</p>
    </div>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-ghost">← Quay lại</a>
</div>
<div class="chain-divider"></div>

<div class="card" style="max-width:650px;">
    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-grid">
            <div class="field full">
                <label>Thuộc danh mục cha (Để trống nếu đây là Danh mục gốc / Cha):</label>
                <select name="parent_id">
                    <option value="">-- Là danh mục Gốc (Cha) --</option>
                    @foreach ($parentCategories as $pCat)
                        <option value="{{ $pCat->id }}" {{ $category->parent_id == $pCat->id ? 'selected' : '' }}>
                            👑 {{ $pCat->name }}
                        </option>
                    @endforeach
                </select>
                @error('parent_id') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="field full">
                <label>Tên danh mục <span style="color:var(--danger)">*</span></label>
                <input type="text" name="name" value="{{ $category->name }}" required>
                @error('name') <div class="field-error">{{ $message }}</div> @enderror
            </div>
        </div>
        <div style="margin-top: 24px; display:flex; gap:10px;">
            <button type="submit" class="btn btn-gold">Cập nhật danh mục</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-ghost">Hủy</a>
        </div>
    </form>
</div>
@endsection
