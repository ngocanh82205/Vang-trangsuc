{{-- Kế thừa khung giao diện Auth Layout (chứa CSS, logo thương hiệu) --}}
@extends('layouts.auth')
@section('title', 'Đăng Ký Tài Khoản · Theia & Co.')

@section('content')
<div class="auth-card" style="max-width:500px;">
    <h1 class="auth-card__title">Đăng Ký Thành Viên</h1>
    <p class="auth-card__subtitle">Tạo tài khoản để trải nghiệm mua sắm và nhận ưu đãi</p>

    {{-- 1. Hiển thị thông báo thành công nếu Controller gửi sang with('success', ...) --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- 2. Hiển thị thông báo lỗi hệ thống nếu Controller bắt được ngoại lệ with('error', ...) --}}
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- 3. Hiển thị danh sách các lỗi Validate nhập liệu (VD: email trùng, mật khẩu không khớp) --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul style="margin-left: 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- 4. Form gửi thông tin đăng ký lên Route POST /register (AuthController@register) --}}
    <form action="{{ url('register') }}" method="POST">
        {{-- Token bảo mật CSRF bắt buộc của Laravel để chống tấn công giả mạo --}}
        @csrf

        {{-- Ô nhập Họ và tên: old('name') giúp giữ lại tên đã nhập nếu form bị lỗi --}}
        <div class="form-group">
            <label for="name">Họ và tên của bạn <span style="color:var(--danger)">*</span></label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="VD: Nguyễn Thị Ngọc Ánh" required autofocus>
            @error('name')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        {{-- Ô nhập Email: old('email') giữ lại email đã nhập; kiểm tra định dạng email hợp lệ --}}
        <div class="form-group">
            <label for="email">Địa chỉ Email <span style="color:var(--danger)">*</span></label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="ngocanh@example.com" required>
            @error('email')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        {{-- Ô nhập Mật khẩu: yêu cầu tối thiểu 6 ký tự --}}
        <div class="form-group">
            <label for="password">Mật khẩu (tối thiểu 6 ký tự) <span style="color:var(--danger)">*</span></label>
            <input type="password" name="password" id="password" placeholder="Tạo mật khẩu an toàn" required>
            @error('password')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        {{-- Ô Xác nhận mật khẩu: Tên bắt buộc là password_confirmation để rule 'confirmed' tự so khớp --}}
        <div class="form-group">
            <label for="password_confirmation">Xác nhận lại mật khẩu <span style="color:var(--danger)">*</span></label>
            <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Nhập lại chính xác mật khẩu" required>
        </div>

        {{-- Nút bấm submit form gửi toàn bộ dữ liệu đi xử lý --}}
        <button type="submit" class="btn-gold">
            Tạo Tài Khoản Mới
        </button>
    </form>

    {{-- Điều hướng nhanh sang trang Đăng nhập nếu khách hàng đã có tài khoản --}}
    <div style="margin-top:20px; text-align:center; font-size:13px; color:var(--muted); padding-top:14px; border-top:1px solid var(--line);">
        Đã có tài khoản? <a href="{{ route('login') }}" style="color:var(--gold); font-weight:700;">Đăng nhập ngay</a>
    </div>
</div>
@endsection
