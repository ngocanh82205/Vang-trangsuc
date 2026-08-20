@extends('layouts.auth')
@section('title', 'Đăng Nhập Hệ Thống · Vàng & Trang Sức')

@section('content')
<div class="auth-card">
    <h1 class="auth-card__title">Đăng Nhập Hệ Thống</h1>
    <p class="auth-card__subtitle">Nhập tài khoản Quản trị viên (Admin) hoặc Khách hàng</p>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ url('login') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="email">Địa chỉ Email <span style="color:var(--danger)">*</span></label>
            <input type="email" name="email" id="login-email" value="{{ old('email') }}" placeholder="name@example.com" required autofocus>
            @error('email')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Mật khẩu <span style="color:var(--danger)">*</span></label>
            <input type="password" name="password" id="login-password" placeholder="••••••••" required>
            @error('password')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn-gold">
             Đăng Nhập Ngay
        </button>
    </form>

    <div style="margin-top:24px; text-align:center; font-size:13.5px; color:var(--muted); padding-top:16px; border-top:1px solid var(--line);">
        Chưa có tài khoản? <a href="{{ route('register') }}" style="color:var(--gold); font-weight:700;">Đăng ký tài khoản mới</a>
    </div>
</div>
@endsection
