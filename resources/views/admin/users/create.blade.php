@extends('layouts.app')
@section('title', 'Thêm Người Dùng Mới')
@section('crumb', 'Admin / Người dùng / Thêm mới')

@section('content')
<div class="page__header">
    <div>
        <h1 class="page__title">Thêm Người Dùng Mới</h1>
        <p class="page__subtitle">Tạo tài khoản Quản trị viên hoặc Khách hàng mới</p>
    </div>
    <a href="{{ route('admin.users.index') }}" class="btn btn-ghost">← Quay lại danh sách</a>
</div>
<div class="chain-divider"></div>

<div class="card" style="max-width:650px;">
    <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf
        <div class="form-grid">
            <div class="field full">
                <label>Họ và tên người dùng <span style="color:var(--danger)">*</span></label>
                <input type="text" name="name" placeholder="VD: Nguyễn Văn An" value="{{ old('name') }}" required>
                @error('name') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="field full">
                <label>Địa chỉ Email <span style="color:var(--danger)">*</span></label>
                <input type="email" name="email" placeholder="an.nguyen@example.com" value="{{ old('email') }}" required>
                @error('email') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label>Mật khẩu ban đầu <span style="color:var(--danger)">*</span></label>
                <input type="password" name="password" placeholder="Tối thiểu 8 ký tự" required>
                @error('password') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label>Vai trò (Phân quyền) <span style="color:var(--danger)">*</span></label>
                <select name="role" required>
                    <option value="customer" {{ old('role') == 'customer' ? 'selected' : '' }}>👤 Khách hàng (Customer)</option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>👑 Quản trị viên (Admin)</option>
                </select>
                @error('role') <div class="field-error">{{ $message }}</div> @enderror
            </div>
        </div>

        <div style="margin-top: 24px; display:flex; gap:10px;">
            <button type="submit" class="btn btn-gold">Lưu người dùng</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-ghost">Hủy</a>
        </div>
    </form>
</div>
@endsection
