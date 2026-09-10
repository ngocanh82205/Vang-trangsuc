@extends('layouts.auth')
@section('title', 'Xác Thực Email · Theia & Co.')

@section('content')
<div class="auth-card" style="max-width:520px; text-align:center;">
    <h1 class="auth-card__title">Xác Thực Địa Chỉ Email</h1>
    <p class="auth-card__subtitle" style="margin-bottom:20px;">
        Cảm ơn bạn đã đăng ký tài khoản tại <b>Theia &amp; Co.</b>!<br>
        Hệ thống đã gửi một liên kết xác thực đến hộp thư:
        @auth
            <br><span style="color:var(--ink); font-weight:700; font-family:'JetBrains Mono',monospace;">{{ Auth::user()->email }}</span>
        @endauth
    </p>

    <div style="background:#FAF8F5; border:1px solid var(--line); border-radius:10px; padding:16px; font-size:13px; color:#5A524A; line-height:1.6; margin-bottom:24px; text-align:left;">
        <b>Hướng dẫn tiếp theo:</b>
        <ul style="margin:8px 0 0 18px;">
            <li>Mở hộp thư đến (hoặc thư mục <i>Spam / Thư rác</i>).</li>
            <li>Bấm vào nút <b>"Verify Email Address"</b> để kích hoạt tài khoản.</li>
            <li>Sau khi xác thực, bạn sẽ được tự động chuyển về trang chủ cửa hàng.</li>
        </ul>
    </div>

    @if (session('message'))
        <div class="alert alert-success" style="text-align:center;">
            {{ session('message') }}
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success" style="text-align:center;">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}" style="margin-bottom:16px;">
        @csrf
        <button type="submit" class="btn-gold" style="font-size:14px; padding:12px 20px;">
            Gửi Lại Email Xác Thực
        </button>
    </form>

    <div style="margin-top:20px; padding-top:16px; border-top:1px solid var(--line); display:flex; justify-content:space-between; align-items:center; font-size:13px;">
        <a href="{{ route('welcome') }}" style="color:var(--muted);">
            Xem cửa hàng
        </a>

        @auth
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" style="background:none; border:none; color:var(--danger); cursor:pointer; font-weight:600; font-size:13px;">
                    Đăng xuất tài khoản này
                </button>
            </form>
        @endauth
    </div>
</div>
@endsection
