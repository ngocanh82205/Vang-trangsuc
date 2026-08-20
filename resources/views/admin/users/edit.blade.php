@extends('layouts.app')
@section('title', 'Sửa Người Dùng')
@section('crumb', 'Admin / Người dùng / Sửa')

@section('content')
<div class="page__header">
    <div>
        <h1 class="page__title">Sửa Người Dùng: {{ $user->name }}</h1>
        <p class="page__subtitle">Cập nhật thông tin tài khoản và vai trò phân quyền</p>
    </div>
    <a href="{{ route('admin.users.index') }}" class="btn btn-ghost">← Quay lại danh sách</a>
</div>
<div class="chain-divider"></div>

<div class="card" style="max-width:650px;">
    <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-grid">
            <div class="field full">
                <label>Họ và tên người dùng <span style="color:var(--danger)">*</span></label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
                @error('name') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="field full">
                <label>Địa chỉ Email <span style="color:var(--danger)">*</span></label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
                @error('email') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label>Đổi mật khẩu mới (để trống nếu không đổi)</label>
                <input type="password" name="password" placeholder="Nhập mật khẩu mới">
                @error('password') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label>Vai trò (Phân quyền) <span style="color:var(--danger)">*</span></label>
                <select name="role" required>
                    <option value="customer" {{ old('role', $user->role) == 'customer' ? 'selected' : '' }}>👤 Khách hàng (Customer)</option>
                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>👑 Quản trị viên (Admin)</option>
                </select>
                @error('role') <div class="field-error">{{ $message }}</div> @enderror
            </div>
        </div>

        <div style="margin-top: 24px; display:flex; gap:10px;">
            <button type="submit" class="btn btn-gold">Cập nhật người dùng</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-ghost">Hủy</a>
        </div>
    </form>
</div>
@endsection
