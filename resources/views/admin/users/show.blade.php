@extends('layouts.app')
@section('title', 'Chi tiết Người Dùng')
@section('crumb', 'Admin / Người dùng / Chi tiết')

@section('content')
<div class="page__header">
    <div>
        <h1 class="page__title">Chi tiết Tài Khoản: {{ $user->name }}</h1>
    </div>
    <div style="display:flex; gap:8px;">
        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-gold btn-sm">Sửa tài khoản</a>
        <a href="{{ route('admin.users.index') }}" class="btn btn-ghost btn-sm">← Quay lại danh sách</a>
    </div>
</div>
<div class="chain-divider"></div>

<div class="card" style="max-width:650px;">
    <div style="display:flex; align-items:center; gap:16px; margin-bottom:20px; padding-bottom:16px; border-bottom:1px solid var(--line);">
        <div style="width:52px; height:52px; border-radius:50%; background:{{ $user->role === 'admin' ? 'var(--gold-light)' : '#EDE8DE' }}; color:var(--charcoal); display:flex; align-items:center; justify-content:center; font-family:'Fraunces',serif; font-size:22px; font-weight:700;">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>
        <div>
            <h2 style="font-family:'Fraunces',serif; font-size:20px; margin:0 0 4px; color:var(--ink);">{{ $user->name }}</h2>
            <div>
                @if ($user->role === 'admin')
                    <span class="chip" style="background:#FAF2E0; color:#6B4E12; border:1px solid var(--gold-border);">👑 Quản trị viên (Admin)</span>
                @else
                    <span class="chip" style="background:#EBF5EE; color:#1C5833;">👤 Khách hàng (Customer)</span>
                @endif
            </div>
        </div>
    </div>

    <div style="display:flex; flex-direction:column; gap:14px; font-size:14px;">
        <div>
            <span style="color:var(--muted); font-size:12.5px; display:block; margin-bottom:2px;">Địa chỉ Email:</span>
            <b class="mono" style="color:var(--ink);">{{ $user->email }}</b>
        </div>
        <div>
            <span style="color:var(--muted); font-size:12.5px; display:block; margin-bottom:2px;">Ngày đăng ký tài khoản:</span>
            <span>{{ $user->created_at ? $user->created_at->format('d/m/Y H:i:s') : '—' }}</span>
        </div>
        <div>
            <span style="color:var(--muted); font-size:12.5px; display:block; margin-bottom:2px;">Cập nhật gần nhất:</span>
            <span>{{ $user->updated_at ? $user->updated_at->format('d/m/Y H:i:s') : '—' }}</span>
        </div>
    </div>
</div>
@endsection
