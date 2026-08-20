@extends('layouts.store')

@section('title', $product->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-12">
    
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs font-semibold text-stone-400">
        <a href="{{ route('store.index') }}" class="hover:text-stone-900 transition">Trang chủ</a>
        <i class="fa-solid fa-chevron-right text-[10px]"></i>
        <a href="{{ route('store.index', ['category' => $product->category->slug ?? '']) }}" class="hover:text-stone-900 transition">{{ $product->category->name ?? 'Trang sức' }}</a>
        <i class="fa-solid fa-chevron-right text-[10px]"></i>
        <span class="text-stone-800 line-clamp-1 max-w-xs">{{ $product->name }}</span>
    </nav>

    <!-- Main Product Presentation (Gallery + Info) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12">
        
        <!-- Left Column: PRODUCT MULTI-IMAGE GALLERY (Key Feature) -->
        <div class="lg:col-span-7 space-y-4">
            <!-- Main Featured Large Photo -->
            <div class="relative bg-white rounded-3xl overflow-hidden border border-stone-200 shadow-md aspect-square flex items-center justify-center">
                <img 
                    id="main-gallery-image" 
                    src="{{ $product->featured_image_url }}" 
                    alt="{{ $product->name }}" 
                    class="w-full h-full object-cover transition-opacity duration-300"
                >

                @if($product->discount_percent > 0)
                    <div class="absolute top-4 left-4 px-3 py-1.5 rounded-2xl text-xs font-black bg-rose-600 text-white shadow-lg">
                        -{{ $product->discount_percent }}% ƯU ĐÃI
                    </div>
                @endif

                @if($product->is_featured)
                    <div class="absolute top-4 right-4 px-3 py-1.5 rounded-2xl text-xs font-bold bg-gold-400 text-stone-950 shadow-lg flex items-center gap-1.5">
                        <i class="fa-solid fa-gem text-xs"></i> Cao Cấp
                    </div>
                @endif
            </div>

            <!-- Gallery Thumbnails (Click to view) -->
            @php
                $allImages = $product->all_images_list;
            @endphp

            @if(count($allImages) > 1)
                <div class="space-y-2">
                    <p class="text-xs font-bold text-stone-500 uppercase tracking-wider flex items-center gap-2">
                        <i class="fa-regular fa-images text-gold-600"></i>
                        <span>Bộ sưu tập {{ count($allImages) }} hình ảnh thực tế (Click để xem góc chụp khác):</span>
                    </p>
                    <div class="flex items-center gap-3 overflow-x-auto pb-2 custom-scrollbar">
                        @foreach($allImages as $index => $img)
                            <button 
                                type="button" 
                                onclick="switchMainImage('{{ $img['url'] }}', this)" 
                                class="gallery-thumb flex-shrink-0 w-20 h-20 rounded-2xl overflow-hidden border-2 transition duration-200 {{ $index === 0 ? 'border-gold-600 shadow-md ring-2 ring-gold-500/20' : 'border-stone-200 hover:border-stone-400 opacity-70 hover:opacity-100' }}"
                            >
                                <img src="{{ $img['url'] }}" alt="Thumb {{ $index }}" class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Right Column: PRODUCT DETAIL & SIZE SELECTOR (Key Feature) -->
        <div class="lg:col-span-5 space-y-6">
            
            <!-- Category & SKU -->
            <div class="flex items-center justify-between">
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-gold-50 text-gold-800 border border-gold-200">
                    <i class="fa-solid fa-gem text-[10px] mr-1"></i> {{ $product->category->name ?? 'Vàng Trang Sức' }}
                </span>
                <span class="text-xs font-mono text-stone-400">Mã: <strong id="current-sku" class="text-stone-700">{{ $product->sku ?: 'CHƯA CẬP NHẬT' }}</strong></span>
            </div>

            <!-- Product Title -->
            <h1 class="text-2xl sm:text-3xl font-extrabold text-stone-900 leading-tight font-cinzel">
                {{ $product->name }}
            </h1>

            <!-- Price Display -->
            <div class="p-4 rounded-2xl bg-stone-100/90 border border-stone-200 flex items-baseline gap-3">
                <span class="text-2xl sm:text-3xl font-black text-rose-600" id="display-price">
                    {{ $product->sale_price ? $product->formatted_sale_price : $product->formatted_price }}
                </span>
                @if($product->sale_price)
                    <del class="text-sm font-semibold text-stone-400" id="display-original-price">
                        {{ $product->formatted_price }}
                    </del>
                @endif
                <span class="text-xs font-semibold text-emerald-800 bg-emerald-100 px-2 py-0.5 rounded ml-auto">
                    Vàng chuẩn tuổi
                </span>
            </div>

            <!-- Short Description -->
            @if($product->short_description)
                <p class="text-sm text-stone-600 leading-relaxed">
                    {{ $product->short_description }}
                </p>
            @endif

            <!-- SIZE SELECTION MATRIX (Key Feature) -->
            <div class="space-y-3 pt-2">
                <div class="flex items-center justify-between">
                    <label class="block text-xs font-bold uppercase tracking-wider text-stone-800">
                        Chọn kích thước (Size / Trọng lượng) <span class="text-rose-500">*</span>:
                    </label>
                    <button type="button" onclick="document.getElementById('size-guide-modal').classList.remove('hidden')" class="text-xs font-semibold text-gold-700 hover:text-gold-900 flex items-center gap-1 underline">
                        <i class="fa-solid fa-ruler-combined text-[10px]"></i> Hướng dẫn đo size nhẫn
                    </button>
                </div>

                @if($product->variants->count() > 0)
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5" id="size-options-container">
                        @foreach($product->variants as $variant)
                            <button 
                                type="button" 
                                data-size="{{ $variant->size }}"
                                data-stock="{{ $variant->stock_quantity }}"
                                data-sku="{{ $variant->sku ?: $product->sku }}"
                                data-price="{{ $variant->price ? number_format($variant->price, 0, ',', '.') . ' ₫' : '' }}"
                                onclick="selectSizeVariant(this)"
                                class="size-pill-btn relative py-3 px-2 rounded-2xl border-2 font-extrabold text-xs transition text-center flex flex-col items-center justify-center {{ $variant->stock_quantity > 0 ? 'border-stone-200 hover:border-gold-500 bg-white text-stone-800' : 'border-stone-100 bg-stone-100 text-stone-300 cursor-not-allowed' }}"
                                {{ $variant->stock_quantity <= 0 ? 'disabled' : '' }}
                            >
                                <span class="truncate max-w-full px-1">{{ $variant->size }}</span>
                                <span class="text-[10px] font-normal mt-0.5 {{ $variant->stock_quantity > 0 ? 'text-stone-500' : 'text-stone-400' }}">
                                    {{ $variant->stock_quantity > 0 ? 'Còn ' . $variant->stock_quantity . ' món' : 'Hết hàng' }}
                                </span>
                            </button>
                        @endforeach
                    </div>

                    <!-- Selected Variant Info Status -->
                    <div id="size-status-box" class="p-3 rounded-xl bg-gold-50/70 border border-gold-200 flex items-center justify-between text-xs">
                        <div class="flex items-center gap-2">
                            <span id="size-indicator-dot" class="w-2.5 h-2.5 rounded-full bg-stone-400"></span>
                            <span id="size-status-text" class="font-bold text-stone-800">Vui lòng chọn 1 kích cỡ</span>
                        </div>
                        <span id="size-stock-badge" class="font-bold text-gold-800"></span>
                    </div>
                @else
                    <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-800">
                        Sản phẩm này chưa được thiết lập kích thước cụ thể.
                    </div>
                @endif
            </div>

            <!-- Quantity & Actions -->
            <div class="space-y-4 pt-4 border-t border-stone-100">
                <div class="flex items-center gap-4">
                    <label class="text-xs font-bold uppercase tracking-wider text-stone-700">Số lượng:</label>
                    <div class="flex items-center border border-stone-200 rounded-xl overflow-hidden bg-white">
                        <button type="button" onclick="changeQuantity(-1)" class="px-3 py-2 text-stone-600 hover:bg-stone-100 font-bold">-</button>
                        <input type="number" id="purchase-qty" value="1" min="1" max="99" class="w-12 text-center text-sm font-bold text-stone-900 border-x border-stone-200 py-1.5 focus:outline-none" readonly>
                        <button type="button" onclick="changeQuantity(1)" class="px-3 py-2 text-stone-600 hover:bg-stone-100 font-bold">+</button>
                    </div>
                </div>

                <!-- Add to Cart & Buy Now Buttons -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                    <button 
                        type="button" 
                        onclick="addToCartAction()" 
                        class="w-full py-3.5 px-6 rounded-2xl bg-gold-600 hover:bg-gold-500 text-stone-950 font-extrabold text-sm shadow-xl shadow-gold-600/20 transition flex items-center justify-center gap-2"
                    >
                        <i class="fa-solid fa-cart-plus"></i>
                        <span>Thêm Vào Giỏ Hàng</span>
                    </button>

                    <button 
                        type="button" 
                        onclick="buyNowAction()" 
                        class="w-full py-3.5 px-6 rounded-2xl bg-stone-900 hover:bg-stone-800 text-white font-extrabold text-sm shadow-md transition flex items-center justify-center gap-2"
                    >
                        <i class="fa-solid fa-bag-shopping text-gold-400"></i>
                        <span>Đặt Mua Ngay</span>
                    </button>
                </div>
            </div>

            <!-- Store Guarantee & Badges for Jewelry -->
            <div class="grid grid-cols-3 gap-3 pt-4 border-t border-stone-100 text-center text-[11px] text-stone-600">
                <div class="p-2.5 rounded-xl bg-stone-50 border border-stone-100">
                    <i class="fa-solid fa-certificate text-gold-600 text-sm mb-1 block"></i>
                    <span class="font-bold">Kiểm định GIA / PNJ</span>
                </div>
                <div class="p-2.5 rounded-xl bg-stone-50 border border-stone-100">
                    <i class="fa-solid fa-sparkles text-gold-600 text-sm mb-1 block"></i>
                    <span class="font-bold">Đánh bóng trọn đời</span>
                </div>
                <div class="p-2.5 rounded-xl bg-stone-50 border border-stone-100">
                    <i class="fa-solid fa-hand-holding-dollar text-gold-600 text-sm mb-1 block"></i>
                    <span class="font-bold">Thu đổi ưu đãi 100%</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Description & Tabs -->
    <div class="bg-white rounded-3xl border border-stone-200 p-6 sm:p-10 shadow-sm space-y-6">
        <div class="border-b border-stone-200 flex items-center gap-8 text-sm font-bold">
            <button class="pb-3 text-gold-700 border-b-2 border-gold-600">
                Thông Số Chế Tác & Giấy Chứng Nhận
            </button>
        </div>

        <div class="text-sm text-stone-700 leading-relaxed space-y-4">
            @if($product->description)
                <div class="prose max-w-none">
                    {!! nl2br(e($product->description)) !!}
                </div>
            @else
                <p class="text-stone-400 italic">Chưa có thông tin mô tả chi tiết cho sản phẩm này.</p>
            @endif
        </div>
    </div>

    <!-- Related Products in same category -->
    @if($relatedProducts->count() > 0)
        <div class="space-y-6 pt-6">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-bold text-stone-900 font-cinzel">Trang Sức Cùng Bộ Sưu Tập</h3>
                <a href="{{ route('store.index', ['category' => $product->category->slug ?? '']) }}" class="text-xs font-bold text-gold-700 hover:text-gold-900">
                    Xem thêm →
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach($relatedProducts as $rel)
                    <a href="{{ route('store.product.show', $rel->slug) }}" class="group bg-white rounded-3xl border border-stone-200 hover:border-gold-400 shadow-sm hover:shadow-lg transition overflow-hidden">
                        <div class="aspect-square bg-stone-100 overflow-hidden">
                            <img src="{{ $rel->featured_image_url }}" alt="{{ $rel->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        </div>
                        <div class="p-4 space-y-1">
                            <h4 class="font-bold text-xs text-stone-900 line-clamp-1 group-hover:text-gold-700">{{ $rel->name }}</h4>
                            <div class="font-extrabold text-sm text-rose-600">
                                {{ $rel->sale_price ? $rel->formatted_sale_price : $rel->formatted_price }}
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>

<!-- Ring & Jewelry Size Guide Modal -->
<div id="size-guide-modal" class="fixed inset-0 z-50 bg-stone-950/70 backdrop-blur-sm flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl space-y-6">
        <div class="flex items-center justify-between border-b border-stone-100 pb-4">
            <h3 class="font-bold text-lg text-stone-900 flex items-center gap-2">
                <i class="fa-solid fa-ruler-combined text-gold-600"></i>
                <span>Bảng Quy Chuẩn Size Nhẫn</span>
            </h3>
            <button type="button" onclick="document.getElementById('size-guide-modal').classList.add('hidden')" class="text-stone-400 hover:text-stone-600 text-lg">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border border-stone-200 rounded-xl overflow-hidden">
                <thead class="bg-stone-50 text-stone-700 font-bold border-b border-stone-200">
                    <tr>
                        <th class="py-2.5 px-3">Size Nhẫn</th>
                        <th class="py-2.5 px-3">Đường kính lòng (mm)</th>
                        <th class="py-2.5 px-3">Chu vi ngón tay (mm)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 text-stone-600">
                    <tr><td class="py-2 px-3 font-bold text-gold-700">Size 9</td><td class="py-2 px-3">15.5 mm</td><td class="py-2 px-3">49 mm</td></tr>
                    <tr><td class="py-2 px-3 font-bold text-gold-700">Size 10</td><td class="py-2 px-3">15.9 mm</td><td class="py-2 px-3">50 mm</td></tr>
                    <tr><td class="py-2 px-3 font-bold text-gold-700">Size 11</td><td class="py-2 px-3">16.2 mm</td><td class="py-2 px-3">51 mm</td></tr>
                    <tr><td class="py-2 px-3 font-bold text-gold-700">Size 12</td><td class="py-2 px-3">16.5 mm</td><td class="py-2 px-3">52 mm</td></tr>
                    <tr><td class="py-2 px-3 font-bold text-gold-700">Size 13</td><td class="py-2 px-3">16.8 mm</td><td class="py-2 px-3">53 mm</td></tr>
                    <tr><td class="py-2 px-3 font-bold text-gold-700">Size 14</td><td class="py-2 px-3">17.2 mm</td><td class="py-2 px-3">54 mm</td></tr>
                    <tr><td class="py-2 px-3 font-bold text-gold-700">Size 16 (Nam)</td><td class="py-2 px-3">17.8 mm</td><td class="py-2 px-3">56 mm</td></tr>
                    <tr><td class="py-2 px-3 font-bold text-gold-700">Size 18 (Nam)</td><td class="py-2 px-3">18.5 mm</td><td class="py-2 px-3">58 mm</td></tr>
                </tbody>
            </table>
        </div>

        <p class="text-[11px] text-stone-500 italic">
            💡 Mẹo: Lấy 1 sợi chỉ quấn quanh ngón tay đeo nhẫn, đánh dấu và đo độ dài bằng thước kẻ để biết chu vi ngón tay.
        </p>

        <button type="button" onclick="document.getElementById('size-guide-modal').classList.add('hidden')" class="w-full py-2.5 rounded-xl bg-stone-900 text-white text-xs font-bold hover:bg-stone-800 transition">
            Đã hiểu
        </button>
    </div>
</div>

@push('scripts')
<script>
    let selectedSize = null;
    let selectedStock = 0;
    const baseFormattedPrice = "{{ $product->sale_price ? $product->formatted_sale_price : $product->formatted_price }}";

    // Switch Main Gallery Image
    function switchMainImage(imgUrl, btnElement) {
        const mainImg = document.getElementById('main-gallery-image');
        mainImg.style.opacity = '0';
        setTimeout(() => {
            mainImg.src = imgUrl;
            mainImg.style.opacity = '1';
        }, 150);

        document.querySelectorAll('.gallery-thumb').forEach(btn => {
            btn.classList.remove('border-gold-600', 'shadow-md', 'ring-2', 'ring-gold-500/20');
            btn.classList.add('border-stone-200', 'opacity-70');
        });

        btnElement.classList.remove('border-stone-200', 'opacity-70');
        btnElement.classList.add('border-gold-600', 'shadow-md', 'ring-2', 'ring-gold-500/20');
    }

    // Select Size Variant
    function selectSizeVariant(btn) {
        if (btn.disabled) return;

        document.querySelectorAll('.size-pill-btn').forEach(b => {
            if (!b.disabled) {
                b.classList.remove('border-gold-600', 'bg-gold-600', 'text-stone-950', 'shadow-md');
                b.classList.add('border-stone-200', 'bg-white', 'text-stone-800');
                const subSpan = b.querySelector('span:last-child');
                if (subSpan) subSpan.classList.remove('text-stone-900');
            }
        });

        btn.classList.remove('border-stone-200', 'bg-white', 'text-stone-800');
        btn.classList.add('border-gold-600', 'bg-gold-600', 'text-stone-950', 'shadow-md');
        const subSpan = btn.querySelector('span:last-child');
        if (subSpan) subSpan.classList.add('text-stone-900');

        selectedSize = btn.dataset.size;
        selectedStock = parseInt(btn.dataset.stock) || 0;
        const customPrice = btn.dataset.price;
        const sku = btn.dataset.sku;

        // Update SKU display
        if (sku) {
            document.getElementById('current-sku').textContent = sku;
        }

        // Update Custom Price if present
        if (customPrice && customPrice.trim() !== '') {
            document.getElementById('display-price').textContent = customPrice;
        } else {
            document.getElementById('display-price').textContent = baseFormattedPrice;
        }

        // Update Stock status box
        const dot = document.getElementById('size-indicator-dot');
        const statusText = document.getElementById('size-status-text');
        const badge = document.getElementById('size-stock-badge');

        if (selectedStock > 0) {
            dot.className = 'w-2.5 h-2.5 rounded-full bg-emerald-500';
            statusText.textContent = `Đang chọn: ${selectedSize}`;
            badge.textContent = `🟢 Còn ${selectedStock} món`;
            badge.className = 'font-bold text-emerald-800';
        } else {
            dot.className = 'w-2.5 h-2.5 rounded-full bg-rose-500';
            statusText.textContent = `${selectedSize} hiện đã hết hàng`;
            badge.textContent = `🔴 Tạm hết`;
            badge.className = 'font-bold text-rose-600';
        }
    }

    // Auto select first available size
    document.addEventListener('DOMContentLoaded', function() {
        const firstAvailableSizeBtn = document.querySelector('.size-pill-btn:not([disabled])');
        if (firstAvailableSizeBtn) {
            firstAvailableSizeBtn.click();
        }
    });

    // Quantity controls
    function changeQuantity(delta) {
        const input = document.getElementById('purchase-qty');
        let current = parseInt(input.value) || 1;
        let next = current + delta;
        if (next < 1) next = 1;
        if (selectedStock > 0 && next > selectedStock) {
            alert(`Hiện chỉ còn tối đa ${selectedStock} món cho phân loại này.`);
            next = selectedStock;
        }
        input.value = next;
    }

    // Add to cart action
    function addToCartAction() {
        const hasVariants = {{ $product->variants->count() > 0 ? 'true' : 'false' }};
        if (hasVariants && !selectedSize) {
            alert('Vui lòng chọn kích cỡ (Size / Trọng lượng) trước khi thêm vào giỏ hàng!');
            return;
        }

        if (hasVariants && selectedStock <= 0) {
            alert('Kích cỡ này hiện đã hết hàng trong kho!');
            return;
        }

        const qty = document.getElementById('purchase-qty').value;
        const sizeText = selectedSize ? `Phân loại: ${selectedSize}` : '';
        showCartToast('Đã thêm vào giỏ hàng!', `{{ $product->name }} (${sizeText}) x ${qty}`);
    }

    function buyNowAction() {
        addToCartAction();
        setTimeout(() => {
            alert('Chuyển đến trang đặt hàng & tư vấn trực tiếp với chuyên viên vàng bạc NoAnh!');
        }, 600);
    }
</script>
@endpush
@endsection
