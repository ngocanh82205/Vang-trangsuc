@extends('layouts.store')

@section('title', 'Bộ Sưu Tập Vàng Bạc Đá Quý & Kim Cương')

@section('content')
<div class="space-y-10 pb-16">
    <!-- Hero Banner -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
        <div class="relative rounded-3xl overflow-hidden bg-gradient-to-r from-stone-950 via-stone-900 to-amber-950 text-white shadow-2xl p-8 sm:p-12 lg:p-16 flex flex-col justify-between min-h-[320px] border border-gold-900/50">
            <div class="absolute -right-16 -top-16 w-96 h-96 bg-gold-500/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="relative z-10 max-w-2xl space-y-4">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold bg-gold-500/20 text-gold-300 border border-gold-400/30">
                    <i class="fa-solid fa-gem text-gold-300"></i> NOANH LUXURY JEWELRY
                </span>
                <h1 class="font-cinzel text-3xl sm:text-5xl font-extrabold tracking-wide leading-tight">
                    Tinh Hoa Chế Tác <br><span class="text-transparent bg-clip-text bg-gradient-to-r from-gold-200 via-amber-100 to-gold-400">Vàng Bạc & Kim Cương</span>
                </h1>
                <p class="text-xs sm:text-sm text-stone-300 leading-relaxed max-w-xl">
                    Khám phá kiệt tác trang sức vàng 18K, 24K, kim cương tự nhiên chuẩn GIA. Đa dạng size nhẫn từ 8 đến 20, chiều dài dây chuyền và trọng lượng theo yêu cầu.
                </p>
            </div>
            
            <div class="relative z-10 pt-6 flex flex-wrap items-center gap-4">
                <a href="#products-grid" class="px-6 py-3 rounded-2xl bg-gold-500 hover:bg-gold-400 text-stone-950 font-bold text-xs sm:text-sm transition shadow-lg shadow-gold-500/25 flex items-center gap-2">
                    <span>Xem bộ sưu tập</span>
                    <i class="fa-solid fa-arrow-down text-xs"></i>
                </a>
                <a href="{{ route('admin.dashboard') }}" class="px-5 py-3 rounded-2xl bg-white/10 hover:bg-white/20 text-white font-semibold text-xs sm:text-sm transition backdrop-blur-md flex items-center gap-2 border border-white/10">
                    <i class="fa-solid fa-sliders text-gold-400"></i>
                    <span>Trang Quản Trị Hệ Thống</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Filter & Products Section -->
    <div id="products-grid" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <!-- Filter Bar -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-4 border-b border-stone-200">
            <div>
                <h2 class="text-xl font-bold text-stone-900 font-cinzel tracking-wide">
                    @if($selectedCategory)
                        {{ $selectedCategory->name }}
                    @elseif(request('search'))
                        Kết quả tìm kiếm: "{{ request('search') }}"
                    @else
                        Tất Cả Trang Sức
                    @endif
                </h2>
                <p class="text-xs text-stone-500 mt-0.5">Tìm thấy <strong>{{ $products->total() }}</strong> mẫu trang sức cao cấp</p>
            </div>

            <!-- Filter Controls -->
            <div class="flex flex-wrap items-center gap-3">
                <!-- Sort dropdown -->
                <form action="{{ route('store.index') }}" method="GET" class="flex items-center gap-2">
                    @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                    @if(request('search')) <input type="hidden" name="search" value="{{ request('search') }}"> @endif
                    
                    <select name="sort" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl border border-stone-200 text-xs font-semibold text-stone-700 bg-white focus:outline-none focus:border-gold-500">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Mới nhất</option>
                        <option value="featured" {{ request('sort') == 'featured' ? 'selected' : '' }}>Nổi bật</option>
                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Giá: Thấp đến Cao</option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Giá: Cao đến Thấp</option>
                    </select>
                </form>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($products as $prod)
                <div class="group bg-white rounded-3xl border border-stone-200 hover:border-gold-400 shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col justify-between">
                    <div>
                        <!-- Image Container with Badges -->
                        <a href="{{ route('store.product.show', $prod->slug) }}" class="block relative aspect-[4/4] bg-stone-100 overflow-hidden">
                            <img 
                                src="{{ $prod->featured_image_url }}" 
                                alt="{{ $prod->name }}" 
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-500 ease-out"
                                loading="lazy"
                            >

                            <!-- Top Badges -->
                            <div class="absolute top-3 left-3 flex flex-col gap-1.5 z-10">
                                @if($prod->discount_percent > 0)
                                    <span class="px-2.5 py-1 rounded-xl text-[11px] font-extrabold bg-rose-600 text-white shadow-md">
                                        -{{ $prod->discount_percent }}%
                                    </span>
                                @endif
                                @if($prod->is_featured)
                                    <span class="px-2.5 py-1 rounded-xl text-[11px] font-bold bg-gold-400 text-stone-950 shadow-md flex items-center gap-1">
                                        <i class="fa-solid fa-gem text-[10px]"></i> Cao cấp
                                    </span>
                                @endif
                            </div>

                            <!-- Photo Count Badge -->
                            <div class="absolute bottom-3 right-3 px-2 py-1 rounded-lg bg-stone-900/70 text-gold-200 text-[11px] font-bold backdrop-blur-sm flex items-center gap-1 shadow">
                                <i class="fa-regular fa-images text-[10px]"></i>
                                <span>{{ $prod->images->count() + ($prod->featured_image ? 1 : 0) }} ảnh</span>
                            </div>

                            <!-- Out of Stock Overlay -->
                            @if(!$prod->in_stock)
                                <div class="absolute inset-0 bg-stone-900/60 backdrop-blur-xs flex items-center justify-center">
                                    <span class="px-3 py-1.5 rounded-xl bg-rose-600 text-white font-bold text-xs uppercase tracking-wider shadow-lg">
                                        Tạm hết hàng
                                    </span>
                                </div>
                            @endif
                        </a>

                        <!-- Product Information -->
                        <div class="p-5 space-y-2.5">
                            <div class="flex items-center justify-between text-xs text-stone-400">
                                <span class="font-semibold text-gold-700">{{ $prod->category->name ?? 'Vàng Trang Sức' }}</span>
                                @if($prod->sku)
                                    <span class="font-mono text-[11px]">{{ $prod->sku }}</span>
                                @endif
                            </div>

                            <h3 class="font-bold text-stone-900 text-sm line-clamp-2 leading-snug group-hover:text-gold-700 transition">
                                <a href="{{ route('store.product.show', $prod->slug) }}">
                                    {{ $prod->name }}
                                </a>
                            </h3>

                            <!-- Sizes List Pills -->
                            <div class="pt-1">
                                @if($prod->variants->count() > 0)
                                    <div class="flex items-center gap-1.5 flex-wrap">
                                        <span class="text-[10px] text-stone-400 uppercase font-bold tracking-wider">Size/Trọng lượng:</span>
                                        @foreach($prod->variants->take(4) as $variant)
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-bold {{ $variant->stock_quantity > 0 ? 'bg-stone-100 text-stone-700' : 'bg-stone-100 text-stone-300 line-through' }}">
                                                {{ $variant->size }}
                                            </span>
                                        @endforeach
                                        @if($prod->variants->count() > 4)
                                            <span class="text-[10px] text-gold-700 font-bold">+{{ $prod->variants->count() - 4 }}</span>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Bottom Price & CTA -->
                    <div class="p-5 pt-0 border-t border-stone-100 mt-2 flex items-center justify-between">
                        <div>
                            @if($prod->sale_price)
                                <div class="font-extrabold text-rose-600 text-base">{{ $prod->formatted_sale_price }}</div>
                                <del class="text-xs text-stone-400 font-medium">{{ $prod->formatted_price }}</del>
                            @else
                                <div class="font-extrabold text-stone-900 text-base">{{ $prod->formatted_price }}</div>
                            @endif
                        </div>

                        <a href="{{ route('store.product.show', $prod->slug) }}" class="w-9 h-9 rounded-xl bg-gold-50 group-hover:bg-gold-600 text-gold-700 group-hover:text-stone-950 flex items-center justify-center transition shadow-sm font-bold" title="Xem chi tiết & Chọn size">
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-16 text-center text-stone-400 bg-white rounded-3xl border border-stone-200">
                    <i class="fa-solid fa-gem text-5xl mb-3 text-stone-300"></i>
                    <p class="text-base font-bold text-stone-700">Chưa có mẫu trang sức nào phù hợp</p>
                    <p class="text-xs text-stone-400 mt-1">Hãy thử đổi từ khóa tìm kiếm hoặc chọn danh mục khác.</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($products->hasPages())
            <div class="pt-6">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
