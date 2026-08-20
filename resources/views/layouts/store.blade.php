<!DOCTYPE html>
<html lang="vi" class="h-full bg-stone-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Vàng Bạc Đá Quý NoAnh') - Trang Sức Cao Cấp</title>
    <meta name="description" content="Thương hiệu Vàng Bạc Đá Quý NoAnh - Nhẫn cưới, Kim cương, Dây chuyền vàng 18K/24K với đầy đủ kích thước và hình ảnh chi tiết.">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        serif: ['"Cinzel"', 'serif'],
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
                            800: '#70451e',
                            900: '#5f3a1d',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-cinzel { font-family: 'Cinzel', serif; }
        .glass-nav { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(16px); }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .gold-gradient { background: linear-gradient(135deg, #c5932c 0%, #eddcaa 50%, #a87522 100%); }
    </style>
    @stack('styles')
</head>
<body class="min-h-full flex flex-col text-slate-800 antialiased bg-stone-50">
    
    <!-- Top notification banner -->
    <div class="bg-stone-900 text-gold-300 text-xs py-2 px-4 text-center font-medium tracking-wide flex items-center justify-center gap-3 border-b border-gold-900/40">
        <span>💎 <strong>NOANH JEWELRY</strong> - Cam kết 100% vàng chuẩn tuổi, kim cương kiểm định quốc tế GIA / PNJ</span>
        <span class="hidden md:inline-block text-stone-600">|</span>
        <a href="{{ route('admin.dashboard') }}" class="hidden md:inline-flex items-center gap-1 text-gold-400 hover:text-white font-semibold underline">
            <i class="fa-solid fa-lock text-[10px]"></i> Bảng Quản Trị Hệ Thống
        </a>
    </div>

    <!-- Main Navigation Header -->
    <header class="sticky top-0 z-40 w-full glass-nav border-b border-stone-200/80 shadow-sm transition-all">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Brand Logo -->
                <a href="{{ route('store.index') }}" class="flex items-center gap-3.5 group">
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-stone-900 via-gold-700 to-amber-500 flex items-center justify-center text-white shadow-lg shadow-gold-500/20 group-hover:scale-105 transition transform">
                        <i class="fa-solid fa-gem text-lg text-gold-200"></i>
                    </div>
                    <div>
                        <span class="font-cinzel font-extrabold text-2xl tracking-wider text-stone-900">NOANH<span class="text-gold-600">.</span></span>
                        <span class="block text-[9px] uppercase font-bold tracking-[0.25em] text-gold-700 -mt-1">VÀNG BẠC ĐÁ QUÝ</span>
                    </div>
                </a>

                <!-- Search bar in center -->
                <form action="{{ route('store.index') }}" method="GET" class="hidden md:flex flex-1 max-w-md mx-8 relative">
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}" 
                        placeholder="Tìm nhẫn kim cương, dây chuyền vàng 18K/24K, lắc tay..." 
                        class="w-full bg-stone-100/90 border border-stone-200 focus:bg-white focus:border-gold-500 focus:ring-2 focus:ring-gold-500/20 rounded-full py-2.5 pl-11 pr-4 text-xs transition outline-none"
                    >
                    <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-stone-400 text-xs"></i>
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                </form>

                <!-- Navigation Actions -->
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold text-stone-700 bg-stone-100 hover:bg-stone-200 border border-stone-200 transition">
                        <i class="fa-solid fa-sliders text-gold-600"></i>
                        <span>Quản trị viên</span>
                    </a>

                    <!-- Cart button -->
                    <button onclick="toggleCartModal()" class="relative p-2.5 rounded-xl text-stone-700 hover:bg-stone-100 transition">
                        <i class="fa-solid fa-bag-shopping text-lg text-stone-800"></i>
                        <span id="cart-count-badge" class="absolute -top-1 -right-1 w-5 h-5 rounded-full bg-gold-600 text-white text-[11px] font-bold flex items-center justify-center shadow">
                            0
                        </span>
                    </button>
                </div>
            </div>

            <!-- Categories bar -->
            <div class="flex items-center gap-2 overflow-x-auto py-2.5 border-t border-stone-100 hide-scrollbar text-xs font-semibold">
                <a href="{{ route('store.index') }}" class="px-3.5 py-1.5 rounded-full whitespace-nowrap transition {{ !request('category') ? 'bg-stone-900 text-gold-200' : 'text-stone-600 hover:bg-stone-200' }}">
                    <i class="fa-solid fa-sparkles text-[10px] mr-1"></i> Tất cả trang sức
                </a>
                @foreach(\App\Models\Category::where('is_active', true)->orderBy('sort_order')->get() as $cat)
                    <a href="{{ route('store.index', ['category' => $cat->slug]) }}" class="px-3.5 py-1.5 rounded-full whitespace-nowrap transition {{ request('category') == $cat->slug ? 'bg-gold-600 text-white shadow-sm' : 'text-stone-600 hover:bg-stone-200' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        </div>
    </header>

    <!-- Page Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-stone-950 text-stone-400 text-sm mt-16 border-t border-stone-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-gold-600 flex items-center justify-center text-white font-bold">
                        <i class="fa-solid fa-gem text-stone-950"></i>
                    </div>
                    <div>
                        <span class="font-cinzel font-bold text-xl text-white">NOANH JEWELRY</span>
                        <p class="text-[10px] text-gold-400 uppercase tracking-widest">Vàng Bạc & Kim Cương</p>
                    </div>
                </div>
                <p class="text-xs text-stone-400 leading-relaxed">
                    Trung tâm chế tác và phân phối Vàng Bạc Đá Quý cao cấp. Đầy đủ kích thước size nhẫn, chiều dài dây chuyền, trọng lượng vàng và hình ảnh kiểm định sắc nét.
                </p>
            </div>

            <div>
                <h4 class="text-gold-400 font-bold text-xs uppercase tracking-wider mb-3">Danh Mục Trang Sức</h4>
                <ul class="space-y-2 text-xs">
                    @foreach(\App\Models\Category::take(5)->get() as $cat)
                        <li><a href="{{ route('store.index', ['category' => $cat->slug]) }}" class="hover:text-gold-200 transition">{{ $cat->name }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h4 class="text-gold-400 font-bold text-xs uppercase tracking-wider mb-3">Hỗ Trợ & Hướng Dẫn</h4>
                <ul class="space-y-2 text-xs">
                    <li><a href="#" class="hover:text-gold-200 transition">💍 Bảng đo size nhẫn & vòng tay</a></li>
                    <li><a href="#" class="hover:text-gold-200 transition">📜 Giấy kiểm định Kim cương GIA</a></li>
                    <li><a href="#" class="hover:text-gold-200 transition">🔄 Chính sách thu đổi & bảo hành vàng trọn đời</a></li>
                    <li><a href="#" class="hover:text-gold-200 transition">🚚 Giao hàng bảo hiểm toàn quốc</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-gold-400 font-bold text-xs uppercase tracking-wider mb-3">Liên Hệ & Quản Trị</h4>
                <p class="text-xs text-stone-400 mb-2">📍 Hotline tư vấn vàng: 1900 6868</p>
                <p class="text-xs text-stone-400 mb-4">✉️ Email: contact@noanhjewelry.vn</p>
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold bg-gold-600 text-stone-950 font-bold hover:bg-gold-500 transition shadow">
                    <i class="fa-solid fa-lock"></i> Trang quản trị Admin
                </a>
            </div>
        </div>
        <div class="border-t border-stone-900 py-6 text-center text-xs text-stone-600">
            &copy; {{ date('Y') }} NOANH JEWELRY. Hệ thống quản trị Vàng Bạc Đá Quý trên nền tảng Laravel 13.
        </div>
    </footer>

    <!-- Cart Toast / Notification -->
    <div id="cart-toast" class="fixed bottom-6 right-6 z-50 transform translate-y-20 opacity-0 transition-all duration-300 pointer-events-none">
        <div class="bg-stone-900 text-white px-5 py-4 rounded-2xl shadow-2xl flex items-center gap-4 border border-gold-600/30 max-w-sm">
            <div class="w-10 h-10 rounded-xl bg-gold-500 text-stone-900 flex items-center justify-center text-lg flex-shrink-0 font-bold">
                <i class="fa-solid fa-check"></i>
            </div>
            <div>
                <div class="font-bold text-sm text-gold-300" id="toast-title">Đã thêm vào giỏ hàng!</div>
                <div class="text-xs text-stone-300" id="toast-desc">Sản phẩm trang sức đã được chọn.</div>
            </div>
        </div>
    </div>

    <script>
        let cartItemsCount = 0;
        function showCartToast(title, desc) {
            const toast = document.getElementById('cart-toast');
            document.getElementById('toast-title').textContent = title || 'Đã thêm vào giỏ hàng!';
            document.getElementById('toast-desc').textContent = desc || 'Trang sức đã được chọn thành công.';
            
            toast.classList.remove('translate-y-20', 'opacity-0', 'pointer-events-none');
            toast.classList.add('translate-y-0', 'opacity-100');

            cartItemsCount++;
            document.getElementById('cart-count-badge').textContent = cartItemsCount;

            setTimeout(() => {
                toast.classList.add('translate-y-20', 'opacity-0', 'pointer-events-none');
                toast.classList.remove('translate-y-0', 'opacity-100');
            }, 3500);
        }

        function toggleCartModal() {
            alert('Giỏ hàng trang sức hiện có ' + cartItemsCount + ' món đã chọn.');
        }
    </script>

    @stack('scripts')
</body>
</html>
