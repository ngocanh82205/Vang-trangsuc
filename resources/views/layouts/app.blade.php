<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Quản lý') · Vàng &amp; Trang Sức</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #241F1B;
            --charcoal: #171412;
            --charcoal-2: #232019;
            --gold: #B8892B;
            --gold-light: #E7CE93;
            --cream: #F7F4EE;
            --card: #FFFFFF;
            --muted: #8A8078;
            --line: #E7E1D6;
            --danger: #AE4A3C;
            --danger-bg: #F7E9E6;
            --success: #4C7A62;
            --success-bg: #E9F0EA;
            --radius: 10px;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: var(--cream);
            color: var(--ink);
            -webkit-font-smoothing: antialiased;
        }

        a { text-decoration: none; color: inherit; }

        .admin-shell { display: flex; min-height: 100vh; }

        /* ---------- Sidebar ---------- */
        .sidebar {
            width: 254px;
            flex-shrink: 0;
            background: var(--charcoal);
            color: #EFE9DD;
            display: flex;
            flex-direction: column;
            padding: 28px 20px;
        }

        .sidebar__brand { display: flex; align-items: center; gap: 10px; margin-bottom: 32px; }

        .sidebar__brand-mark {
            width: 32px; height: 32px; border-radius: 50%;
            border: 2px solid var(--gold);
            display: flex; align-items: center; justify-content: center;
            font-family: 'Fraunces', serif; color: var(--gold-light); font-size: 15px; font-weight: 700;
        }

        .sidebar__brand-text { font-family: 'Fraunces', serif; font-size: 17px; font-weight: 600; letter-spacing: 0.2px; line-height: 1.15; }
        .sidebar__brand-text span {
            display: block; font-family: 'Inter', sans-serif; font-size: 10px; font-weight: 500;
            letter-spacing: 1.6px; text-transform: uppercase; color: var(--gold-light); margin-top: 2px;
        }

        .sidebar__section-label { font-size: 11px; text-transform: uppercase; letter-spacing: 1.4px; color: #7D766A; margin: 12px 4px 10px; }

        .sidebar__nav a {
            display: flex; align-items: center; gap: 11px;
            padding: 10px 12px; border-radius: 8px; font-size: 14px; font-weight: 500;
            color: #C9C2B4; border-left: 3px solid transparent; margin-bottom: 2px;
            transition: background 0.15s ease, color 0.15s ease;
        }
        .sidebar__nav a:hover { background: rgba(255,255,255,0.05); color: #F3EEE2; }
        .sidebar__nav a.active { background: rgba(184,137,43,0.14); color: var(--gold-light); border-left-color: var(--gold); font-weight: 600; }
        .sidebar__nav .icon { width: 20px; text-align: center; font-size: 15px; }

        .sidebar__foot { margin-top: auto; padding-top: 18px; border-top: 1px solid rgba(255,255,255,0.08); font-size: 12px; color: #746D62; }

        /* ---------- Main ---------- */
        .main { flex: 1; min-width: 0; }

        .topbar {
            height: 60px; background: var(--card); border-bottom: 1px solid var(--line);
            display: flex; align-items: center; justify-content: space-between; padding: 0 28px;
        }
        .topbar__crumb { font-size: 13px; color: var(--muted); }
        .topbar__crumb b { color: var(--ink); font-weight: 600; }
        .topbar__user { font-size: 13.5px; font-weight: 500; display: flex; align-items: center; gap: 10px; }
        .topbar__avatar {
            width: 28px; height: 28px; border-radius: 50%; background: var(--gold-light); color: var(--charcoal);
            display: flex; align-items: center; justify-content: center; font-family: 'Fraunces', serif; font-weight: 600; font-size: 13px;
        }

        .page { padding: 32px 36px 60px; }

        .page__header { display: flex; align-items: flex-end; justify-content: space-between; margin-bottom: 14px; gap: 20px; flex-wrap: wrap; }
        .page__title { font-family: 'Fraunces', serif; font-size: 28px; font-weight: 600; margin: 0 0 4px; }
        .page__subtitle { font-size: 13.5px; color: var(--muted); margin: 0; }

        /* ---------- Chain-link divider ---------- */
        .chain-divider {
            width: 100%; height: 14px; margin: 6px 0 28px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='36' height='14' viewBox='0 0 36 14'%3E%3Cg fill='none' stroke='%23B8892B' stroke-width='1.6' opacity='0.55'%3E%3Cellipse cx='9' cy='7' rx='7' ry='5'/%3E%3Cellipse cx='27' cy='7' rx='7' ry='5'/%3E%3C/g%3E%3C/svg%3E");
            background-repeat: repeat-x; background-size: 36px 14px;
        }

        /* ---------- Buttons ---------- */
        .btn {
            display: inline-flex; align-items: center; gap: 6px; font-family: 'Inter', sans-serif;
            font-size: 13.5px; font-weight: 600; padding: 9px 16px; border-radius: 8px;
            border: 1px solid transparent; cursor: pointer; transition: all 0.15s ease;
            white-space: nowrap;
        }
        .btn-gold { background: var(--gold); color: #fff; }
        .btn-gold:hover { background: #a3791f; }
        .btn-ghost { background: var(--card); color: var(--ink); border-color: var(--line); }
        .btn-ghost:hover { border-color: var(--gold); color: var(--gold); }
        .btn-danger-outline { background: var(--card); color: var(--danger); border-color: #E4C9C4; }
        .btn-danger-outline:hover { background: var(--danger-bg); }
        .btn-sm { padding: 6px 12px; font-size: 12.5px; }

        /* ---------- Cards & stats ---------- */
        .stat-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; margin-bottom: 30px; }
        .stat-card { background: var(--card); border-radius: var(--radius); border: 1px solid var(--line); border-top: 3px solid var(--gold); padding: 20px 20px 18px; }
        .stat-card__label { font-size: 12px; text-transform: uppercase; letter-spacing: 1px; color: var(--muted); margin-bottom: 10px; }
        .stat-card__value { font-family: 'Fraunces', serif; font-size: 30px; font-weight: 600; line-height: 1; }
        .stat-card__value.mono { font-family: 'JetBrains Mono', monospace; font-size: 22px; }

        .card { background: var(--card); border: 1px solid var(--line); border-radius: var(--radius); padding: 22px 24px; margin-bottom: 24px; }
        .card__title { font-family: 'Fraunces', serif; font-size: 17px; font-weight: 600; margin: 0 0 16px; }

        /* ---------- Alerts ---------- */
        .alert { padding: 12px 16px; border-radius: 8px; font-size: 13.5px; margin-bottom: 20px; }
        .alert-success { background: var(--success-bg); color: var(--success); }
        .alert-danger { background: var(--danger-bg); color: var(--danger); }

        /* ---------- Table ---------- */
        .table-elegant { width: 100%; border-collapse: collapse; font-size: 13.5px; }
        .table-elegant th {
            text-align: left; font-size: 11.5px; text-transform: uppercase; letter-spacing: 0.8px;
            color: var(--muted); font-weight: 600; padding: 0 12px 10px; border-bottom: 1px solid var(--line);
        }
        .table-elegant td { padding: 12px; border-bottom: 1px solid var(--line); vertical-align: middle; }
        .table-elegant tr:hover td { background: #FBF9F4; }
        .table-elegant .mono { font-family: 'JetBrains Mono', monospace; }
        .table-elegant .thumb { width: 44px; height: 44px; object-fit: cover; border-radius: 6px; border: 1px solid var(--line); }
        .table-elegant .thumb-empty {
            width: 44px; height: 44px; border-radius: 6px; background: var(--gold-light);
            display: flex; align-items: center; justify-content: center; color: var(--charcoal); font-size: 11px;
        }

        .chip { display: inline-block; background: var(--gold-light); color: #4A3A12; font-size: 11.5px; font-weight: 600; padding: 3px 10px; border-radius: 999px; }
        .chip-danger { background: var(--danger-bg); color: var(--danger); }
        .chip-size { display: inline-block; background: #EDE8DE; color: #3E3831; font-size: 11px; font-weight: 600; padding: 2px 7px; border-radius: 5px; margin: 1px; }

        .empty-state { text-align: center; padding: 40px 20px; color: var(--muted); font-size: 13.5px; }

        /* ---------- Forms ---------- */
        .form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 18px; }
        .form-grid .full { grid-column: 1 / -1; }
        .field label { display: block; font-size: 12.5px; font-weight: 600; color: var(--ink); margin-bottom: 6px; }
        .field input, .field select, .field textarea {
            width: 100%; font-family: 'Inter', sans-serif; font-size: 13.5px; padding: 10px 12px;
            border: 1px solid var(--line); border-radius: 8px; background: var(--card); color: var(--ink);
        }
        .field input:focus, .field select:focus, .field textarea:focus {
            outline: none; border-color: var(--gold); box-shadow: 0 0 0 3px rgba(184,137,43,0.15);
        }
        .field-error { color: var(--danger); font-size: 12px; margin-top: 4px; }

        @media (max-width: 900px) {
            .sidebar { display: none; }
            .stat-grid { grid-template-columns: repeat(2, 1fr); }
            .form-grid { grid-template-columns: 1fr; }
        }

        /* Pagination Styling & SVG Constraint */
        nav svg, svg.w-5, svg.h-5 {
            width: 16px !important;
            height: 16px !important;
            max-width: 16px !important;
            max-height: 16px !important;
            display: inline-block !important;
        }

        .pagination {
            display: inline-flex !important;
            list-style: none !important;
            padding: 0 !important;
            margin: 0 !important;
            gap: 6px !important;
            align-items: center !important;
            flex-wrap: wrap !important;
        }
        .page-item .page-link, .pagination a, .pagination span {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            min-width: 36px !important;
            height: 36px !important;
            padding: 0 10px !important;
            border-radius: 8px !important;
            background: #ffffff !important;
            border: 1px solid var(--line) !important;
            font-size: 13px !important;
            font-weight: 600 !important;
            color: var(--ink) !important;
            text-decoration: none !important;
            transition: all 0.15s ease !important;
        }
        .page-item.active .page-link, .pagination .active span {
            background: var(--gold) !important;
            color: #ffffff !important;
            border-color: var(--gold) !important;
        }
        .page-item.disabled .page-link, .pagination .disabled span {
            color: var(--muted) !important;
            opacity: 0.5 !important;
            background: var(--cream) !important;
            cursor: not-allowed !important;
        }
        .page-item:not(.active):not(.disabled) .page-link:hover, .pagination a:hover {
            border-color: var(--gold) !important;
            color: var(--gold) !important;
            background: #FAF7F2 !important;
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="admin-shell">
        <aside class="sidebar">
            <div class="sidebar__brand">
                <a href="{{ route('welcome') }}" style="display:flex; align-items:center; gap:10px;">
                    <div class="sidebar__brand-mark">V</div>
                    <div class="sidebar__brand-text">
                        Vàng &amp; Trang Sức
                        <span>Quản trị hệ thống</span>
                    </div>
                </a>
            </div>

            <div class="sidebar__section-label">Quản trị cửa hàng</div>
            <nav class="sidebar__nav">
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span class="icon">📊</span> Bảng điều khiển
                </a>
                <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <span class="icon">🏷️</span> Loại trang sức
                </a>
                <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                    <span class="icon">💍</span> Quản lý sản phẩm
                </a>
                <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <span class="icon">👥</span> Quản lý người dùng
                </a>
            </nav>

            <div class="sidebar__section-label" style="margin-top:16px;">Lối tắt</div>
            <nav class="sidebar__nav">
                <a href="{{ route('welcome') }}" target="_blank">
                    <span class="icon">🛍️</span> Xem cửa hàng (Web) ↗
                </a>
            </nav>

            <div class="sidebar__foot">© {{ date('Y') }} Vàng &amp; Trang Sức</div>
        </aside>

        <div class="main">
            <div class="topbar">
                <div class="topbar__crumb">
                    Admin <b>/ @yield('crumb', 'Tổng quan')</b>
                </div>
                
                <div class="topbar__user">
                    @auth
                        <div style="display:flex; align-items:center; gap:8px;">
                            <div class="topbar__avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                            <div>
                                <span style="font-weight:600;">{{ Auth::user()->name }}</span>
                                <span class="chip" style="font-size:10px; padding:1px 6px; margin-left:4px;">{{ Auth::user()->role === 'admin' ? 'Admin' : 'Khách hàng' }}</span>
                            </div>
                        </div>

                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="margin-left:12px;">
                            @csrf
                            <button type="submit" class="btn btn-ghost btn-sm" style="color:var(--danger); border-color:#E8D8D5;">
                                Đăng xuất
                            </button>
                        </form>
                    @endauth
                </div>
            </div>

            <div class="page">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
