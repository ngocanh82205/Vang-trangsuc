<!DOCTYPE html>
<html lang="vi" class="h-full bg-stone-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Quản Trị Vàng Trang Sức') - NoAnh Jewelry Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        gold: {
                            50: '#fbf8ee',
                            100: '#f6efd5',
                            200: '#eddcaa',
                            300: '#e1c374',
                            400: '#d7ab48',
                            500: '#c5932c',
                            600: '#a87522',
                            700: '#86561e',
                        },
                        primary: {
                            50: '#fbf8ee',
                            100: '#f6efd5',
                            500: '#c5932c',
                            600: '#a87522',
                            700: '#86561e',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
    </style>
    @stack('styles')
</head>
<body class="h-full text-slate-800 antialiased flex flex-col md:flex-row">
    
    <!-- Sidebar -->
    <aside class="w-full md:w-64 bg-stone-900 text-stone-200 flex-shrink-0 flex flex-col justify-between min-h-screen border-r border-stone-800 shadow-xl z-20">
        <div>
            <!-- Brand Logo -->
            <div class="h-16 px-6 flex items-center justify-between border-b border-stone-800 bg-stone-950/60">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 font-bold text-base text-white tracking-wide">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-gold-600 to-amber-400 flex items-center justify-center text-stone-950 shadow-lg shadow-gold-500/20 font-bold">
                        <i class="fa-solid fa-gem text-sm"></i>
                    </div>
                    <div>
                        <span class="tracking-wider">NOANH <span class="text-gold-400 font-normal text-xs uppercase px-1.5 py-0.5 rounded bg-gold-500/20 border border-gold-500/30">Jewelry</span></span>
                    </div>
                </a>
            </div>

            <!-- Navigation Links -->
            <div class="px-4 py-6 space-y-1.5">
                <div class="px-3 pb-2 text-[11px] font-bold uppercase tracking-wider text-stone-400">Tổng quan</div>
                
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-gold-600 text-stone-950 font-bold shadow-lg shadow-gold-600/30' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                    <i class="fa-solid fa-chart-pie w-5 text-center text-base"></i>
                    <span>Dashboard</span>
                </a>

                <div class="pt-4 px-3 pb-2 text-[11px] font-bold uppercase tracking-wider text-stone-400">Quản lý Vàng Trang Sức</div>

                <a href="{{ route('admin.categories.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('admin.categories.*') ? 'bg-gold-600 text-stone-950 font-bold shadow-lg shadow-gold-600/30' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-layer-group w-5 text-center text-base"></i>
                        <span>Danh Mục Vàng/Đá</span>
                    </div>
                    <span class="text-xs bg-stone-800 text-gold-300 px-2 py-0.5 rounded-full">{{ \App\Models\Category::count() }}</span>
                </a>

                <a href="{{ route('admin.products.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('admin.products.index') || request()->routeIs('admin.products.edit') ? 'bg-gold-600 text-stone-950 font-bold shadow-lg shadow-gold-600/30' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-ring w-5 text-center text-base"></i>
                        <span>Sản Phẩm & Size</span>
                    </div>
                    <span class="text-xs bg-gold-500/20 text-gold-300 px-2 py-0.5 rounded-full border border-gold-500/30">{{ \App\Models\Product::count() }}</span>
                </a>

                <a href="{{ route('admin.products.create') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('admin.products.create') ? 'bg-gold-600 text-stone-950 font-bold shadow-lg shadow-gold-600/30' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                    <i class="fa-solid fa-circle-plus w-5 text-center text-base text-gold-400"></i>
                    <span>Thêm Trang Sức Mới</span>
                </a>

                <a href="{{ route('admin.users.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('admin.users.*') ? 'bg-gold-600 text-stone-950 font-bold shadow-lg shadow-gold-600/30' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-users w-5 text-center text-base"></i>
                        <span>Quản Lý Người Dùng</span>
                    </div>
                    <span class="text-xs bg-stone-800 text-gold-300 px-2 py-0.5 rounded-full">{{ \App\Models\User::count() }}</span>
                </a>

                <div class="pt-4 px-3 pb-2 text-[11px] font-bold uppercase tracking-wider text-stone-400">Khách hàng & Giao diện</div>

                <a href="{{ route('store.index') }}" target="_blank" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-medium text-gold-300 hover:bg-gold-500/10 transition-all border border-gold-500/20">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-arrow-up-right-from-square w-5 text-center text-base"></i>
                        <span>Xem Cửa Hàng (Web)</span>
                    </div>
                    <i class="fa-solid fa-chevron-right text-xs"></i>
                </a>
            </div>
        </div>

        <!-- Footer in Sidebar -->
        <div class="p-4 border-t border-stone-800 bg-stone-950/60 text-xs text-stone-400 flex items-center justify-between">
            <div>
                <p class="font-semibold text-stone-200">NoAnh Jewelry</p>
                <p class="text-[11px]">Vàng Bạc Đá Quý</p>
            </div>
            <div class="w-2.5 h-2.5 rounded-full bg-emerald-500 ring-4 ring-emerald-500/20"></div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 bg-stone-50 overflow-y-auto">
        <!-- Topbar -->
        <header class="h-16 bg-white border-b border-stone-200 px-6 flex items-center justify-between sticky top-0 z-10 shadow-sm">
            <div class="flex items-center gap-3">
                <h1 class="text-base font-bold text-stone-900">@yield('page_title', 'Hệ Thống Quản Trị Vàng Trang Sức')</h1>
            </div>
            <div class="flex items-center gap-4">
                <a href="{{ route('store.index') }}" target="_blank" class="hidden sm:inline-flex items-center gap-2 px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-gold-50 text-gold-800 border border-gold-200 hover:bg-gold-100 transition">
                    <i class="fa-solid fa-eye"></i>
                    <span>Xem giao diện khách</span>
                </a>
                <div class="flex items-center gap-3 pl-4 border-l border-stone-200">
                    <div class="w-9 h-9 rounded-full bg-gradient-to-r from-gold-600 to-amber-500 flex items-center justify-center text-stone-950 font-bold text-sm shadow">
                        NJ
                    </div>
                    <div class="hidden sm:block text-left text-xs">
                        <div class="font-bold text-stone-800">Quản Trị Viên</div>
                        <div class="text-stone-400">admin@noanhjewelry.vn</div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Notification Alerts -->
        <main class="p-6 flex-1 max-w-7xl w-full mx-auto">
            @if(session('success'))
                <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-emerald-500 text-white flex items-center justify-center">
                            <i class="fa-solid fa-check"></i>
                        </div>
                        <span class="font-medium text-sm">{{ session('success') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-rose-500 text-white flex items-center justify-center">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                        </div>
                        <span class="font-medium text-sm">{{ session('error') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl shadow-sm">
                    <div class="flex items-center gap-2 font-bold text-sm mb-2 text-rose-700">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>Vui lòng kiểm tra các lỗi sau:</span>
                    </div>
                    <ul class="list-disc list-inside text-xs space-y-1 text-rose-600">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
