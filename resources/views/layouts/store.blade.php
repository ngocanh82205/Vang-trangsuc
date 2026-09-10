<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Theia & Co. · Trang Sức & Vàng Bạc Cao Cấp')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700&family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #1F1B18;
            --charcoal: #141210;
            --gold: #B8892B;
            --gold-hover: #9E721D;
            --gold-light: #F4E8CB;
            --gold-border: #D8BD80;
            --maroon: #7E1818;
            --maroon-light: #FBF0EF;
            --cream: #FAF8F5;
            --card-bg: #FFFFFF;
            --muted: #787068;
            --line: #EAE4D9;
            --danger: #AE4A3C;
            --success: #3E7958;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--cream);
            color: var(--ink);
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        a { text-decoration: none; color: inherit; }

        /* Top Bar */
        .top-bar {
            background: var(--charcoal);
            color: var(--gold-light);
            font-size: 12px;
            padding: 8px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(184, 137, 43, 0.25);
        }
        .top-bar a { color: #fff; font-weight: 600; }
        .top-bar a:hover { color: var(--gold-light); text-decoration: underline; }

        /* Store Header */
        .store-header {
            background: #ffffff;
            border-bottom: 1px solid var(--line);
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        }

        /* Top Brand Center Banner */
        .brand-center-bar {
            border-bottom: 1px solid #F0EAE1;
            padding: 16px 24px 12px;
            text-align: center;
            position: relative;
        }
        .brand-crest {
            display: inline-flex;
            align-items: center;
            gap: 16px;
        }
        .brand-crest__line {
            width: 80px;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--maroon), transparent);
        }
        .brand-crest__name {
            font-family: 'Fraunces', serif;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--maroon);
        }

        /* Nav & Search Bar Container */
        .nav-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
        }

        /* Menu Nav */
        .main-nav {
            display: flex;
            align-items: center;
            gap: 2px;
        }

        .nav-item {
            position: relative;
        }

        .nav-link {
            display: block;
            padding: 16px 14px;
            font-size: 13.5px;
            font-weight: 600;
            color: #332D28;
            border-bottom: 2.5px solid transparent;
            transition: all 0.15s ease;
            white-space: nowrap;
        }
        .nav-link:hover, .nav-link.active {
            color: var(--maroon);
            border-bottom-color: var(--maroon);
        }

        /* Mega Menu Dropdown (Giống ảnh mẫu của bạn) */
        .mega-menu {
            position: absolute;
            top: 100%;
            left: 0;
            width: 580px;
            background: #ffffff;
            border: 1px solid var(--line);
            border-radius: 12px;
            box-shadow: 0 16px 36px rgba(0,0,0,0.12);
            padding: 24px 28px;
            display: none;
            z-index: 1000;
            grid-template-columns: 1fr 1fr;
            gap: 28px;
        }
        .nav-item:hover .mega-menu {
            display: grid;
        }

        .mega-col__title {
            font-family: 'Fraunces', serif;
            font-size: 15px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--maroon);
            margin-bottom: 12px;
            padding-bottom: 6px;
            border-bottom: 1.5px solid #F5EAE8;
        }

        .mega-col__list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .mega-col__list a {
            font-size: 13px;
            color: #4A443D;
            transition: color 0.15s ease, transform 0.15s ease;
            display: block;
        }
        .mega-col__list a:hover {
            color: var(--maroon);
            transform: translateX(4px);
            font-weight: 600;
        }

        /* Simple Dropdown for Trang Sức */
        .dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            min-width: 220px;
            background: #ffffff;
            border: 1px solid var(--line);
            border-radius: 10px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.1);
            padding: 10px 0;
            display: none;
            z-index: 1000;
        }
        .nav-item:hover .dropdown-menu {
            display: block;
        }
        .dropdown-menu a {
            display: block;
            padding: 9px 18px;
            font-size: 13px;
            color: #423B34;
            transition: all 0.15s ease;
        }
        .dropdown-menu a:hover {
            background: var(--maroon-light);
            color: var(--maroon);
            font-weight: 600;
        }

        /* Header Right Actions */
        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 8px;
            border: 1px solid transparent;
            cursor: pointer;
            transition: all 0.15s ease;
            white-space: nowrap;
        }
        .btn-gold {
            background: var(--gold);
            color: #ffffff;
        }
        .btn-gold:hover {
            background: var(--gold-hover);
        }
        .btn-maroon {
            background: var(--maroon);
            color: #ffffff;
        }
        .btn-maroon:hover {
            background: #661212;
        }
        .btn-ghost {
            background: #ffffff;
            color: var(--ink);
            border-color: var(--line);
        }
        .btn-ghost:hover {
            border-color: var(--maroon);
            color: var(--maroon);
        }
        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
        }

        /* Main Container */
        .store-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 28px 24px 60px;
            flex: 1;
            width: 100%;
        }

        /* Gold Price Table Widget */
        .price-board {
            background: #ffffff;
            border: 1px solid var(--gold-border);
            border-radius: 14px;
            padding: 20px 24px;
            margin-bottom: 30px;
            box-shadow: 0 4px 16px rgba(184, 137, 43, 0.08);
        }
        .price-board__header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 14px;
            flex-wrap: wrap;
            gap: 10px;
        }

        /* Footer */
        .store-footer {
            background: var(--charcoal);
            color: #D4CDC3;
            padding: 48px 24px 24px;
            margin-top: auto;
            border-top: 1px solid rgba(184, 137, 43, 0.3);
        }
        .store-footer__grid {
            max-width: 1280px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1.5fr;
            gap: 36px;
            padding-bottom: 36px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .store-footer h4 {
            font-family: 'Fraunces', serif;
            color: #FFFFFF;
            font-size: 16px;
            margin-bottom: 14px;
        }
        .store-footer ul {
            list-style: none;
            font-size: 13px;
            line-height: 2;
        }
        .store-footer a:hover {
            color: var(--gold-light);
        }

        @media (max-width: 1024px) {
            .mega-menu { width: 100%; position: static; box-shadow: none; display: none; }
            .nav-container { flex-wrap: wrap; }
            .main-nav { overflow-x: auto; width: 100%; }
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
            min-width: 38px !important;
            height: 38px !important;
            padding: 0 12px !important;
            border-radius: 8px !important;
            background: #ffffff !important;
            border: 1px solid var(--line) !important;
            font-size: 13.5px !important;
            font-weight: 600 !important;
            color: var(--ink) !important;
            text-decoration: none !important;
            transition: all 0.15s ease !important;
        }
        .page-item.active .page-link, .pagination .active span {
            background: var(--maroon) !important;
            color: #ffffff !important;
            border-color: var(--maroon) !important;
        }
        .page-item.disabled .page-link, .pagination .disabled span {
            color: var(--muted) !important;
            opacity: 0.5 !important;
            background: #FAF8F5 !important;
            cursor: not-allowed !important;
        }
        .page-item:not(.active):not(.disabled) .page-link:hover, .pagination a:hover {
            border-color: var(--maroon) !important;
            color: var(--maroon) !important;
            background: var(--maroon-light) !important;
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- Top Announcement Bar -->
    <div class="top-bar">
        <div>
            <b>Theia &amp; Co.</b> • 100% Vàng chuẩn tuổi • Kim Cương Kiểm Định GIA / PNJ • Hotline: <b>1900 6868</b>
        </div>
        <div>
            @auth
                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" style="color:var(--gold-light); font-weight:700;">
                        Dashboard (Admin)
                    </a>
                @endif
            @endauth
        </div>
    </div>

    <!-- Main Navigation Header -->
    <header class="store-header">
        
        <!-- Brand Crest Center Banner -->
        <div class="brand-center-bar">
            <div class="brand-crest">
                <div class="brand-crest__line"></div>
                <a href="{{ route('welcome') }}" class="brand-crest__name">
                    THEIA &amp; CO.
                </a>
                <div class="brand-crest__line"></div>
            </div>
        </div>

        <!-- Navigation Menu Bar with Dropdown & Mega Menus -->
        <div class="nav-container">
            <nav class="main-nav">
                <!-- 1. Bảng giá vàng, bạc -->
                <div class="nav-item">
                    <a href="{{ route('welcome') }}#price-board" class="nav-link">
                        Bảng giá vàng, bạc
                    </a>
                </div>

                <!-- 2. SẢN PHẨM TÍCH LŨY -->
                @php
                    $catTichLuy = \App\Models\Category::where('name', 'like', '%tích lũy%')->whereNull('parent_id')->first();
                    $vangTichLuySubs = \App\Models\Category::where('name', 'Vàng tích luỹ')->first();
                    $bacTichLuySubs  = \App\Models\Category::where('name', 'Bạc tích lũy')->first();
                @endphp
                <div class="nav-item">
                    <a href="{{ $catTichLuy ? route('welcome', ['category_id' => $catTichLuy->id]) : route('welcome') }}" class="nav-link {{ request('category_id') && $catTichLuy && request('category_id') == $catTichLuy->id ? 'active' : '' }}">
                        Sản phẩm tích lũy
                    </a>
                    
                    <div class="mega-menu">
                        <!-- Cột VÀNG TÍCH LUỸ -->
                        <div>
                            <div class="mega-col__title">VÀNG TÍCH LUỸ</div>
                            <ul class="mega-col__list">
                                @if($vangTichLuySubs && $vangTichLuySubs->children->count() > 0)
                                    @foreach($vangTichLuySubs->children as $c)
                                        <li><a href="{{ route('welcome', ['category_id' => $c->id]) }}">{{ $c->name }}</a></li>
                                    @endforeach
                                @else
                                    <li><a href="{{ route('welcome') }}">Nhẫn tròn ép vỉ Kim Gia Bảo</a></li>
                                    <li><a href="{{ route('welcome') }}">Đồng vàng Kim Gia Bảo Hoa Sen</a></li>
                                    <li><a href="{{ route('welcome') }}">Kim Gia Bảo Tứ Quý Thịnh Vượng</a></li>
                                    <li><a href="{{ route('welcome') }}">Tiểu Kim Cát Tứ Quý Thịnh Vượng</a></li>
                                    <li><a href="{{ route('welcome') }}">Tiểu Kim Cát Vàng Son Đất Việt</a></li>
                                @endif
                            </ul>
                        </div>

                        <!-- Cột BẠC TÍCH LŨY -->
                        <div>
                            <div class="mega-col__title">BẠC TÍCH LŨY</div>
                            <ul class="mega-col__list">
                                @if($bacTichLuySubs && $bacTichLuySubs->children->count() > 0)
                                    @foreach($bacTichLuySubs->children as $c)
                                        <li><a href="{{ route('welcome', ['category_id' => $c->id]) }}">{{ $c->name }}</a></li>
                                    @endforeach
                                @else
                                    <li><a href="{{ route('welcome') }}">Ngân Gia Bảo Tứ Quý</a></li>
                                    <li><a href="{{ route('welcome') }}">Ngân Gia Bảo Đông Sơn</a></li>
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- 3. TRANG SỨC -->
                @php
                    $catTrangSuc = \App\Models\Category::where('name', 'Trang sức')->whereNull('parent_id')->first();
                    $trangSucChildren = $catTrangSuc ? $catTrangSuc->children : collect();
                @endphp
                <div class="nav-item">
                    <a href="{{ $catTrangSuc ? route('welcome', ['category_id' => $catTrangSuc->id]) : route('welcome') }}" class="nav-link {{ request('category_id') && $catTrangSuc && request('category_id') == $catTrangSuc->id ? 'active' : '' }}">
                        Trang sức
                    </a>

                    <div class="dropdown-menu">
                        @if($trangSucChildren->count() > 0)
                            @foreach($trangSucChildren as $subCat)
                                <a href="{{ route('welcome', ['category_id' => $subCat->id]) }}">
                                    {{ $subCat->name }} ({{ $subCat->products->count() }})
                                </a>
                            @endforeach
                        @else
                            <a href="{{ route('welcome') }}">Nhẫn</a>
                            <a href="{{ route('welcome') }}">Dây chuyền</a>
                            <a href="{{ route('welcome') }}">Vòng tay</a>
                            <a href="{{ route('welcome') }}">Bông tai</a>
                            <a href="{{ route('welcome') }}">Lắc chân</a>
                            <a href="{{ route('welcome') }}">Mặt dây chuyền</a>
                        @endif
                    </div>
                </div>
            </nav>

            <!-- User Actions & Cart -->
            <div class="header-actions">
                @php
                    $cartSession = session('cart', []);
                    $cartTotalQty = array_sum(array_column($cartSession, 'quantity'));
                @endphp
                <a href="{{ route('cart.index') }}" class="btn btn-ghost btn-sm" id="cart-header-btn" style="position:relative; font-weight:700; border:1px solid var(--line); background:#fff;">
                    🛒 Giỏ hàng (<span id="cart-header-count" style="color:var(--gold);">{{ $cartTotalQty }}</span>)
                </a>

                @guest
                    <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">Đăng nhập</a>
                    <a href="{{ route('register') }}" class="btn btn-maroon btn-sm">Đăng ký</a>
                @else
                    <a href="{{ route('user.orders.index') }}" class="btn btn-ghost btn-sm" style="font-weight:600;">
                        📦 Đơn hàng
                    </a>

                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-gold btn-sm">
                            Dashboard
                        </a>
                    @endif

                    <!-- User Account Dropdown -->
                    <div style="position:relative; display:inline-block;">
                        <button type="button" id="user-menu-btn" style="display:flex; align-items:center; gap:8px; font-size:13px; font-weight:600; padding:6px 12px; background:#FAF7F2; border-radius:8px; border:1px solid var(--line); cursor:pointer; color:var(--ink); font-family:inherit; transition:all 0.15s ease;">
                            <span style="display:inline-flex; align-items:center; justify-content:center; width:22px; height:22px; border-radius:50%; background:var(--gold); color:#fff; font-size:11px; font-weight:700;">
                                {{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                            </span>
                            <span>{{ Auth::user()->name }}</span>
                            <svg width="12" height="12" viewBox="0 0 20 20" fill="currentColor" style="color:var(--muted); transition:transform 0.2s;" id="user-menu-chevron">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>

                        <div id="user-menu-dropdown" style="display:none; position:absolute; right:0; top:calc(100% + 8px); width:210px; background:#ffffff; border-radius:10px; border:1px solid var(--line); box-shadow:0 10px 25px rgba(0,0,0,0.08); padding:6px 0; z-index:1100;">
                            <div style="padding:10px 14px; border-bottom:1px solid var(--line);">
                                <div style="font-size:13px; font-weight:700; color:var(--charcoal);">{{ Auth::user()->name }}</div>
                                <div style="font-size:11.5px; color:var(--muted); overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">{{ Auth::user()->email }}</div>
                            </div>

                            <a href="{{ route('user.orders.index') }}" style="display:flex; align-items:center; gap:8px; padding:9px 14px; font-size:13px; color:var(--charcoal); text-decoration:none; transition:background 0.15s;" onmouseover="this.style.background='#FAF7F2'" onmouseout="this.style.background='transparent'">
                                <span>📦</span> Đơn hàng của tôi
                            </a>

                            @if(Auth::user()->role === 'admin')
                                <a href="{{ route('admin.dashboard') }}" style="display:flex; align-items:center; gap:8px; padding:9px 14px; font-size:13px; color:var(--charcoal); text-decoration:none; transition:background 0.15s;" onmouseover="this.style.background='#FAF7F2'" onmouseout="this.style.background='transparent'">
                                    <span>⚙️</span> Trang quản trị
                                </a>
                            @endif

                            <div style="height:1px; background:var(--line); margin:4px 0;"></div>

                            <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                                @csrf
                                <button type="submit" style="width:100%; display:flex; align-items:center; gap:8px; padding:9px 14px; font-size:13px; font-weight:600; color:var(--danger); background:none; border:none; text-align:left; cursor:pointer; font-family:inherit; transition:background 0.15s;" onmouseover="this.style.background='#FDEEEB'" onmouseout="this.style.background='transparent'">
                                    <span>🚪</span> Đăng xuất
                                </button>
                            </form>
                        </div>
                    </div>
                @endguest
            </div>
        </div>
    </header>

    <!-- Main Page Content -->
    <main class="store-container">
        @if (session('success'))
            <div style="background:#E9F2EC; color:#2E6041; padding:12px 18px; border-radius:8px; font-size:13.5px; margin-bottom:24px; border:1px solid #C4E2CF;">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div style="background:#F9ECE9; color:#98382B; padding:12px 18px; border-radius:8px; font-size:13.5px; margin-bottom:24px; border:1px solid #E8C1BB;">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Store Footer -->
    <footer class="store-footer">
        <div class="store-footer__grid">
            <div>
                <h4 style="color:var(--gold-light);">THEIA &amp; CO.</h4>
                <p style="font-size:13px; line-height:1.7; color:#A69E94; margin-bottom:14px;">
                    Thương hiệu Vàng Bạc Đá Quý &amp; Trang Sức Thiết Kế Cao Cấp Theia &amp; Co. Cam kết 100% vàng chuẩn tuổi, kim cương kiểm định GIA/PNJ.
                </p>
                <p style="font-size:13px; color:var(--gold-light);">
                    Hotline: <b>1900 6868</b> | Email: <b>contact@theia.vn</b>
                </p>
            </div>

            <div>
                <h4>Sản Phẩm Tích Lũy</h4>
                <ul>
                    <li><a href="{{ route('welcome') }}">Vàng tích lũy ép vỉ 999.9</a></li>
                    <li><a href="{{ route('welcome') }}">Đồng vàng Hoa Sen</a></li>
                    <li><a href="{{ route('welcome') }}">Kim Gia Bảo Tứ Quý</a></li>
                    <li><a href="{{ route('welcome') }}">Ngân Gia Bảo (Bạc miếng)</a></li>
                </ul>
            </div>

            <div>
                <h4>Trang Sức Cao Cấp</h4>
                <ul>
                    <li><a href="{{ route('welcome') }}">Nhẫn kim cương &amp; cưới</a></li>
                    <li><a href="{{ route('welcome') }}">Dây chuyền vàng 18K/24K</a></li>
                    <li><a href="{{ route('welcome') }}">Vòng tay &amp; Lắc tay</a></li>
                    <li><a href="{{ route('welcome') }}">Bông tai &amp; Mặt dây</a></li>
                </ul>
            </div>

            <div>
                <h4>Quản Trị Hệ Thống</h4>
                <p style="font-size:13px; color:#A69E94; margin-bottom:12px;">
                    Khu vực kiểm kê tồn kho và cập nhật giá vàng.
                </p>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-gold btn-sm">
                    Dashboard Admin
                </a>
            </div>
        </div>

        <div style="max-width:1280px; margin:20px auto 0; text-align:center; font-size:12px; color:#7A7268;">
            © {{ date('Y') }} Theia &amp; Co. Toàn bộ bản quyền được bảo hộ.
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const userBtn = document.getElementById('user-menu-btn');
            const userDropdown = document.getElementById('user-menu-dropdown');
            const userChevron = document.getElementById('user-menu-chevron');

            if (userBtn && userDropdown) {
                userBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const isOpen = userDropdown.style.display === 'block';
                    userDropdown.style.display = isOpen ? 'none' : 'block';
                    if (userChevron) {
                        userChevron.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(180deg)';
                    }
                });

                document.addEventListener('click', function(e) {
                    if (!userDropdown.contains(e.target) && !userBtn.contains(e.target)) {
                        userDropdown.style.display = 'none';
                        if (userChevron) {
                            userChevron.style.transform = 'rotate(0deg)';
                        }
                    }
                });
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
