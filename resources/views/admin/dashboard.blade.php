@extends('layouts.admin')

@section('title', 'Bảng Điều Khiển')
@section('page_title', 'Tổng Quan Vàng Bạc Đá Quý')

@section('content')
<div class="space-y-8">
    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-2xl border border-stone-200 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-stone-400">Tổng Mẫu Trang Sức</p>
                    <h3 class="text-3xl font-extrabold text-stone-900 mt-2">{{ number_format($totalProducts) }}</h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-gold-50 text-gold-700 flex items-center justify-center text-xl shadow-sm">
                    <i class="fa-solid fa-gem"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-2 text-xs text-stone-500">
                <span class="text-emerald-600 font-bold flex items-center gap-1"><i class="fa-solid fa-arrow-trend-up"></i> Đang bán</span>
                <span>trong hệ thống tủ vàng</span>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-stone-200 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-stone-400">Danh Mục Vàng / Đá</p>
                    <h3 class="text-3xl font-extrabold text-stone-900 mt-2">{{ number_format($totalCategories) }}</h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-700 flex items-center justify-center text-xl shadow-sm">
                    <i class="fa-solid fa-layer-group"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-2 text-xs text-stone-500">
                <a href="{{ route('admin.categories.index') }}" class="text-gold-700 hover:underline font-semibold">Xem danh sách →</a>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-stone-200 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-stone-400">Phân Loại Size / Trọng Lượng</p>
                    <h3 class="text-3xl font-extrabold text-stone-900 mt-2">{{ number_format($totalVariants) }}</h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-yellow-50 text-yellow-700 flex items-center justify-center text-xl shadow-sm">
                    <i class="fa-solid fa-ring"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-2 text-xs text-stone-500">
                <span>Tổng tồn kho: <strong class="text-stone-800">{{ number_format($totalStock) }}</strong> sản phẩm</span>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-stone-200 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-stone-400">Mẫu Tạm Hết Hàng</p>
                    <h3 class="text-3xl font-extrabold text-stone-900 mt-2">{{ number_format($outOfStockCount) }}</h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl shadow-sm">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-2 text-xs text-stone-500">
                <span class="{{ $outOfStockCount > 0 ? 'text-rose-600 font-semibold' : 'text-emerald-600' }}">
                    {{ $outOfStockCount > 0 ? 'Cần chế tác thêm' : 'Đầy đủ hàng trong kho' }}
                </span>
            </div>
        </div>
    </div>

    <!-- Quick actions & Highlights -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Banner card -->
        <div class="lg:col-span-2 bg-gradient-to-r from-stone-950 via-stone-900 to-amber-950 rounded-3xl p-8 text-white relative overflow-hidden shadow-xl flex flex-col justify-between border border-gold-900/40">
            <div class="absolute top-0 right-0 -mt-8 -mr-8 w-64 h-64 bg-gold-500/10 rounded-full blur-3xl pointer-events-none"></div>
            <div>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-gold-500/20 text-gold-300 border border-gold-400/30 uppercase tracking-wider">Hệ Thống Vàng Trang Sức NoAnh</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold mt-4 leading-tight">Quản Lý Phân Loại Size Nhẫn / Dây & Album Ảnh Kiểm Định</h2>
                <p class="text-stone-300 text-sm mt-2 max-w-xl">
                    Đã tích hợp đầy đủ phân loại kích cỡ (Size 8-20, mm đường kính, chiều dài dây chuyền, trọng lượng vàng chỉ/lượng) và tải nhiều ảnh góc cạnh thực tế cho từng mẫu trang sức cao cấp.
                </p>
            </div>
            <div class="mt-8 flex flex-wrap items-center gap-4">
                <a href="{{ route('admin.products.create') }}" class="px-5 py-2.5 rounded-xl bg-gold-500 hover:bg-gold-400 text-stone-950 font-bold text-sm transition shadow-lg flex items-center gap-2">
                    <i class="fa-solid fa-gem text-stone-900"></i>
                    <span>Tạo Trang Sức & Size Mới</span>
                </a>
                <a href="{{ route('store.index') }}" target="_blank" class="px-5 py-2.5 rounded-xl bg-stone-800/80 text-gold-200 font-semibold text-sm hover:bg-stone-700/80 transition border border-stone-700 flex items-center gap-2">
                    <i class="fa-solid fa-eye"></i>
                    <span>Xem giao diện bán hàng</span>
                </a>
            </div>
        </div>

        <!-- Quick Info box -->
        <div class="bg-white p-6 rounded-3xl border border-stone-200 shadow-sm flex flex-col justify-between">
            <div>
                <h3 class="font-bold text-base text-stone-900 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-crown text-gold-600"></i>
                    <span>Tính năng cốt lõi</span>
                </h3>
                <ul class="space-y-3.5 text-xs text-stone-600">
                    <li class="flex items-start gap-3">
                        <div class="w-6 h-6 rounded-lg bg-gold-100 text-gold-800 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i class="fa-solid fa-check text-[10px]"></i>
                        </div>
                        <div>
                            <strong class="text-stone-800">Album nhiều ảnh sắc nét:</strong> Tải lên ảnh cận cảnh giác cắt đá, ảnh đeo thực tế trên tay/cổ và chứng thư kiểm định.
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="w-6 h-6 rounded-lg bg-amber-100 text-amber-800 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i class="fa-solid fa-check text-[10px]"></i>
                        </div>
                        <div>
                            <strong class="text-stone-800">Phân loại Size & Tồn kho:</strong> Thêm size nhẫn (9-14 nữ, 15-20 nam), chiều dài dây chuyền, trọng lượng vàng (chỉ/lượng) linh hoạt.
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="w-6 h-6 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i class="fa-solid fa-check text-[10px]"></i>
                        </div>
                        <div>
                            <strong class="text-stone-800">Bộ chọn tương tác trên Web:</strong> Khách hàng chọn size nhẫn sẽ lập tức hiển thị giá và tồn kho chính xác.
                        </div>
                    </li>
                </ul>
            </div>
            <div class="pt-4 border-t border-stone-100 mt-4">
                <a href="{{ route('admin.categories.create') }}" class="w-full text-center block py-2 rounded-xl text-xs font-bold text-gold-800 bg-gold-50 hover:bg-gold-100 transition border border-gold-200">
                    + Thêm danh mục trang sức
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Products Table -->
    <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-stone-100 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-base text-stone-900">Mẫu trang sức gần đây</h3>
                <p class="text-xs text-stone-400 mt-0.5">Danh sách các mẫu vàng bạc đá quý mới nhất cùng các size và hình ảnh</p>
            </div>
            <a href="{{ route('admin.products.index') }}" class="text-xs font-bold text-gold-700 hover:text-gold-900">
                Xem tất cả ({{ $totalProducts }}) →
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-stone-600">
                <thead class="bg-stone-50 text-[11px] uppercase tracking-wider text-stone-400 font-bold border-b border-stone-100">
                    <tr>
                        <th class="py-3 px-6">Trang sức</th>
                        <th class="py-3 px-4">Danh mục</th>
                        <th class="py-3 px-4">Giá bán</th>
                        <th class="py-3 px-4">Phân loại Size & Tồn kho</th>
                        <th class="py-3 px-4">Số ảnh</th>
                        <th class="py-3 px-4 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($recentProducts as $prod)
                        <tr class="hover:bg-stone-50/80 transition">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $prod->featured_image_url }}" alt="{{ $prod->name }}" class="w-12 h-12 object-cover rounded-xl border border-stone-200 shadow-sm">
                                    <div>
                                        <a href="{{ route('admin.products.edit', $prod->id) }}" class="font-bold text-stone-900 hover:text-gold-700 transition block">
                                            {{ $prod->name }}
                                        </a>
                                        <span class="text-xs text-stone-400">SKU: {{ $prod->sku ?: '—' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-stone-100 text-stone-700 border border-stone-200">
                                    {{ $prod->category->name ?? 'Không có' }}
                                </span>
                            </td>
                            <td class="py-4 px-4 font-semibold text-stone-900">
                                @if($prod->sale_price)
                                    <span class="text-rose-600 font-bold">{{ $prod->formatted_sale_price }}</span>
                                    <del class="text-xs text-stone-400 block font-normal">{{ $prod->formatted_price }}</del>
                                @else
                                    <span>{{ $prod->formatted_price }}</span>
                                @endif
                            </td>
                            <td class="py-4 px-4">
                                @if($prod->variants->count() > 0)
                                    <div class="flex flex-wrap gap-1.5 max-w-xs">
                                        @foreach($prod->variants as $v)
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-bold {{ $v->stock_quantity > 0 ? 'bg-gold-50 text-gold-800 border border-gold-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                                {{ $v->size }}: <span class="font-normal">{{ $v->stock_quantity }}</span>
                                            </span>
                                        @endforeach
                                    </div>
                                    <span class="text-[11px] text-stone-400 block mt-1">Tổng tồn: <strong>{{ $prod->total_stock }}</strong></span>
                                @else
                                    <span class="text-xs text-amber-600 bg-amber-50 px-2 py-0.5 rounded border border-amber-200">Chưa có size</span>
                                @endif
                            </td>
                            <td class="py-4 px-4">
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-2.5 py-1 rounded-lg bg-stone-100 text-stone-700">
                                    <i class="fa-regular fa-images text-gold-600"></i>
                                    <span>{{ $prod->images->count() + ($prod->featured_image ? 1 : 0) }} ảnh</span>
                                </span>
                            </td>
                            <td class="py-4 px-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('store.product.show', $prod->slug) }}" target="_blank" class="w-8 h-8 rounded-lg bg-stone-100 hover:bg-stone-200 text-stone-600 flex items-center justify-center transition" title="Xem trên web">
                                        <i class="fa-solid fa-eye text-xs"></i>
                                    </a>
                                    <a href="{{ route('admin.products.edit', $prod->id) }}" class="w-8 h-8 rounded-lg bg-gold-50 hover:bg-gold-100 text-gold-800 flex items-center justify-center transition" title="Chỉnh sửa">
                                        <i class="fa-solid fa-pen-to-square text-xs"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-stone-400">
                                <i class="fa-solid fa-gem text-3xl mb-2 text-stone-300"></i>
                                <p>Chưa có sản phẩm trang sức nào trong hệ thống.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
