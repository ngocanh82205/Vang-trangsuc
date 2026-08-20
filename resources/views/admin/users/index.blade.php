@extends('layouts.app')
@section('title', 'Quản lý Người dùng')
@section('crumb', 'Admin / Người dùng')

@section('content')
<div class="page__header">
    <div>
        <h1 class="page__title">Quản lý Người dùng</h1>
        <p class="page__subtitle">Danh sách tài khoản Quản trị viên (Admin) và Khách hàng trong hệ thống</p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn btn-gold">+ Thêm người dùng mới</a>
</div>
<div class="chain-divider"></div>

<!-- Stat mini cards -->
<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(180px, 1fr)); gap:14px; margin-bottom:20px;">
    <div style="background:#fff; border:1px solid var(--line); border-radius:10px; padding:14px 18px; border-left:4px solid var(--gold);">
        <div style="font-size:11px; text-transform:uppercase; color:var(--muted); font-weight:700;">Tổng tài khoản</div>
        <div style="font-family:'Fraunces',serif; font-size:22px; font-weight:700; color:var(--charcoal); margin-top:2px;">{{ $totalUsers }}</div>
    </div>
    <div style="background:#fff; border:1px solid var(--line); border-radius:10px; padding:14px 18px; border-left:4px solid var(--gold);">
        <div style="font-size:11px; text-transform:uppercase; color:var(--muted); font-weight:700;">Quản trị viên (Admin)</div>
        <div style="font-family:'Fraunces',serif; font-size:22px; font-weight:700; color:var(--gold); margin-top:2px;">{{ $totalAdmins }}</div>
    </div>
    <div style="background:#fff; border:1px solid var(--line); border-radius:10px; padding:14px 18px; border-left:4px solid #3E7958;">
        <div style="font-size:11px; text-transform:uppercase; color:var(--muted); font-weight:700;">Khách hàng (Customer)</div>
        <div style="font-family:'Fraunces',serif; font-size:22px; font-weight:700; color:#3E7958; margin-top:2px;">{{ $totalCustomers }}</div>
    </div>
</div>

<!-- Search & Filter Card -->
<div class="card" style="padding:14px 20px; margin-bottom:20px;">
    <form action="{{ route('admin.users.index') }}" method="GET" style="display:flex; gap:12px; align-items:center; flex-wrap:wrap;">
        <div style="flex:1; min-width:220px;">
            <input type="text" name="search" placeholder="🔍 Tìm theo tên hoặc email người dùng..." value="{{ request('search') }}" style="width:100%; padding:8px 12px; border:1px solid var(--line); border-radius:6px; font-size:13.5px;">
        </div>
        <div style="width:180px;">
            <select name="role" style="width:100%; padding:8px 12px; border:1px solid var(--line); border-radius:6px; font-size:13.5px;" onchange="this.form.submit()">
                <option value="">-- Tất cả vai trò --</option>
                <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>👑 Quản trị viên (Admin)</option>
                <option value="customer" {{ request('role') == 'customer' ? 'selected' : '' }}>👤 Khách hàng (Customer)</option>
            </select>
        </div>
        <button type="submit" class="btn btn-gold btn-sm">Tìm kiếm</button>
        @if(request('search') || request('role'))
            <a href="{{ route('admin.users.index') }}" class="btn btn-ghost btn-sm">Xóa bộ lọc</a>
        @endif
    </form>
</div>

<!-- Users Table -->
<div class="card">
    @if ($users->isEmpty())
        <div class="empty-state">Không tìm thấy tài khoản người dùng nào. <a href="{{ route('admin.users.create') }}" style="color:var(--gold); font-weight:600;">Thêm tài khoản mới</a>.</div>
    @else
        <table class="table-elegant">
            <thead>
                <tr>
                    <th style="width:50px;">ID</th>
                    <th>Họ và tên</th>
                    <th>Địa chỉ Email</th>
                    <th>Vai trò (Phân quyền)</th>
                    <th>Ngày đăng ký</th>
                    <th width="200px">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $u)
                <tr>
                    <td class="mono">{{ $u->id }}</td>
                    <td>
                        <div style="display:flex; align-items:center; gap:8px;">
                            <div style="width:28px; height:28px; border-radius:50%; background:{{ $u->role === 'admin' ? 'var(--gold-light)' : '#EDE8DE' }}; color:var(--charcoal); display:inline-flex; align-items:center; justify-content:center; font-weight:700; font-size:12px;">
                                {{ strtoupper(substr($u->name, 0, 1)) }}
                            </div>
                            <div>
                                <b style="color:var(--ink);">{{ $u->name }}</b>
                                @if($u->id === Auth::id())
                                    <span style="font-size:10px; color:var(--gold); font-weight:700; margin-left:4px;">(Bạn)</span>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="mono">{{ $u->email }}</td>
                    <td>
                        @if ($u->role === 'admin')
                            <span class="chip" style="background:#FAF2E0; color:#6B4E12; border:1px solid var(--gold-border);">
                                👑 Quản trị viên (Admin)
                            </span>
                        @else
                            <span class="chip" style="background:#EBF5EE; color:#1C5833;">
                                👤 Khách hàng
                            </span>
                        @endif
                    </td>
                    <td style="color:var(--muted); font-size:12.5px;">
                        {{ $u->created_at ? $u->created_at->format('d/m/Y H:i') : '—' }}
                    </td>
                    <td>
                        <a class="btn btn-ghost btn-sm" href="{{ route('admin.users.show', $u->id) }}">Xem</a>
                        <a class="btn btn-ghost btn-sm" href="{{ route('admin.users.edit', $u->id) }}">Sửa</a>
                        @if($u->id !== Auth::id())
                            <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger-outline btn-sm" onclick="return confirm('Bạn có chắc muốn xóa tài khoản này?')">Xóa</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Pagination -->
        <div style="margin-top:16px; display:flex; justify-content:center;">
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection
