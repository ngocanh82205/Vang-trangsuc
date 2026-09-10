@extends('layouts.store')
@section('title', 'Giỏ Hàng Của Bạn · Theia & Co.')

@section('content')
<div class="page__header" style="margin-bottom:24px;">
    <div>
        <h1 style="font-family:'Fraunces',serif; font-size:26px; font-weight:700; color:var(--maroon); margin:0;">
            🛒 Giỏ Hàng Của Bạn
        </h1>
        <p style="font-size:13px; color:var(--muted); margin:4px 0 0;">
            Xem lại các sản phẩm trang sức đã chọn và chọn sản phẩm bạn muốn thanh toán
        </p>
    </div>
    <a href="{{ route('welcome') }}" class="btn btn-ghost btn-sm">
        Tiếp tục mua sắm
    </a>
</div>

@if (empty($cart) || count($cart) == 0)
    <div style="background:#fff; border:1px solid var(--line); border-radius:14px; padding:60px 20px; text-align:center; color:var(--muted);">
        <h3 style="font-family:'Fraunces',serif; font-size:20px; font-weight:600; color:var(--ink); margin-bottom:8px;">
            🛒 Giỏ hàng của bạn đang trống
        </h3>
        <p style="font-size:13.5px; margin-bottom:20px;">
            Hãy khám phá các mẫu nhẫn, dây chuyền, vàng tích lũy cao cấp của chúng tôi.
        </p>
        <a href="{{ route('welcome') }}" class="btn btn-gold">
            Khám phá sản phẩm ngay
        </a>
    </div>
@else
    <form id="checkout-form" action="{{ route('cart.checkout') }}" method="POST">
        @csrf
        <div style="display:flex; gap:28px; flex-wrap:wrap; align-items:flex-start;">
            
            <!-- Cart Items Table Left Column -->
            <div style="flex:1; min-width:320px; background:#fff; border:1px solid var(--line); border-radius:14px; overflow:hidden; box-shadow:0 4px 18px rgba(0,0,0,0.02);">
                <div style="padding:16px 20px; background:#FAF8F5; border-bottom:1px solid var(--line); display:flex; justify-content:space-between; align-items:center;">
                    <label style="display:inline-flex; align-items:center; gap:8px; font-weight:700; font-size:13.5px; cursor:pointer; color:var(--charcoal);">
                        <input type="checkbox" id="check-all" checked onchange="toggleSelectAll(this)" style="width:17px; height:17px; accent-color:var(--gold); cursor:pointer;">
                        <span>Chọn tất cả ({{ count($cart) }} sản phẩm)</span>
                    </label>
                    <span style="font-size:12px; color:var(--muted);">Tích chọn món hàng cần thanh toán</span>
                </div>

                <div style="overflow-x:auto;">
                    <table class="table-elegant" style="width:100%; border-collapse:collapse; font-size:13.5px;">
                        <thead>
                            <tr style="background:#FAF8F5; border-bottom:1px solid var(--line);">
                                <th style="width:40px; padding:12px 14px; text-align:center;"></th>
                                <th style="padding:12px 14px; text-align:left;">Sản phẩm</th>
                                <th style="padding:12px 14px; text-align:left;">Phân loại</th>
                                <th style="padding:12px 14px; text-align:left;">Danh mục</th>
                                <th style="padding:12px 14px; text-align:right;">Đơn giá</th>
                                <th style="padding:12px 14px; text-align:center; width:130px;">Số lượng</th>
                                <th style="padding:12px 14px; text-align:right;">Thành tiền</th>
                                <th style="padding:12px 14px; text-align:center; width:60px;">Xóa</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $grandTotal = 0; @endphp
                            @foreach ($cart as $id => $item)
                                @php
                                    $itemSubtotal = $item['price'] * $item['quantity'];
                                    $grandTotal += $itemSubtotal;
                                    $variantName = $item['variant'] ?? 'Chưa chọn phân loại';
                                @endphp
                                <tr id="cart-row-{{ $id }}" style="border-bottom:1px solid var(--line);">
                                    <!-- Checkbox item -->
                                    <td style="padding:14px; text-align:center;">
                                        <input type="checkbox" name="selected_items[]" value="{{ $id }}" checked class="item-checkbox" data-price="{{ $item['price'] }}" data-qty="{{ $item['quantity'] }}" data-subtotal="{{ $itemSubtotal }}" onchange="recalculateTotal()" style="width:17px; height:17px; accent-color:var(--gold); cursor:pointer;">
                                    </td>

                                    <!-- Product Info -->
                                    <td style="padding:14px;">
                                        <div style="display:flex; align-items:center; gap:12px;">
                                            @if (!empty($item['image']))
                                                <img src="{{ $item['image'] }}" style="width:54px; height:54px; object-fit:cover; border-radius:8px; border:1px solid var(--line); flex-shrink:0;">
                                            @else
                                                <div style="width:54px; height:54px; background:#F2EDE4; border-radius:8px; display:flex; align-items:center; justify-content:center; font-size:10px; color:var(--muted); flex-shrink:0;">No image</div>
                                            @endif
                                            <div>
                                                <b style="color:var(--charcoal); font-size:14px; display:block; line-height:1.3;">{{ $item['name'] }}</b>
                                                @if(!empty($item['sku']))
                                                    <span class="mono" style="font-size:11px; color:var(--muted);">Mã: {{ $item['sku'] }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Variant / Phân loại -->
                                    <td style="padding:14px;">
                                        @if($variantName === 'Chưa chọn phân loại')
                                            <span style="display:inline-block; font-size:11.5px; font-weight:700; color:#856404; background:#FFF3CD; padding:3px 8px; border-radius:6px; border:1px solid #FFEBAA;">
                                                Chưa chọn phân loại
                                            </span>
                                        @else
                                            <span style="display:inline-block; font-size:12px; font-weight:600; color:#3F3932; background:#F2EDE4; padding:3px 8px; border-radius:6px;">
                                                {{ $variantName }}
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Category -->
                                    <td style="padding:14px; color:var(--muted); font-size:13px;">
                                        {{ $item['category'] ?? 'Trang sức' }}
                                    </td>

                                    <!-- Price -->
                                    <td style="padding:14px; text-align:right; font-family:'JetBrains Mono',monospace; font-weight:600; color:var(--ink);">
                                        {{ number_format($item['price'], 0, ',', '.') }} đ
                                    </td>

                                    <!-- Quantity form -->
                                    <td style="padding:14px; text-align:center;">
                                        <div style="display:inline-flex; align-items:center; border:1px solid var(--line); border-radius:6px; overflow:hidden; background:#FAF8F5;">
                                            <button type="button" onclick="changeQty('{{ $id }}', -1)" style="padding:4px 10px; border:none; background:transparent; cursor:pointer; font-weight:bold; color:var(--charcoal); font-size:14px;">−</button>
                                            <input type="number" id="qty-input-{{ $id }}" value="{{ $item['quantity'] }}" min="1" onchange="updateCartQuantity('{{ $id }}', this.value)" style="width:42px; text-align:center; border:none; background:transparent; font-weight:700; font-family:'JetBrains Mono',monospace; font-size:13px;" readonly>
                                            <button type="button" onclick="changeQty('{{ $id }}', 1)" style="padding:4px 10px; border:none; background:transparent; cursor:pointer; font-weight:bold; color:var(--charcoal); font-size:14px;">+</button>
                                        </div>
                                    </td>

                                    <!-- Subtotal -->
                                    <td style="padding:14px; text-align:right; font-family:'JetBrains Mono',monospace; font-weight:700; color:var(--maroon); font-size:14.5px;" id="item-subtotal-{{ $id }}">
                                        {{ number_format($itemSubtotal, 0, ',', '.') }} đ
                                    </td>

                                    <!-- Delete action -->
                                    <td style="padding:14px; text-align:center;">
                                        <button type="button" onclick="removeItem('{{ $id }}')" style="background:none; border:none; color:var(--danger); cursor:pointer; font-size:13px; font-weight:700; padding:4px 8px; border-radius:4px;" title="Xóa món này">
                                            Xóa
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Order Summary Right Column -->
            <div style="width:340px; max-width:100%; flex-shrink:0;">
                <div style="background:#fff; border:1px solid var(--line); border-radius:14px; padding:22px; box-shadow:0 4px 18px rgba(0,0,0,0.03); position:sticky; top:20px;">
                    <h3 style="font-family:'Fraunces',serif; font-size:18px; font-weight:700; color:var(--maroon); margin-bottom:14px; padding-bottom:10px; border-bottom:1px solid var(--line);">
                        Tóm Tắt Đơn Hàng
                    </h3>

                    <div style="display:flex; justify-content:space-between; font-size:13.5px; margin-bottom:10px; color:var(--muted);">
                        <span>Số sản phẩm đã chọn:</span>
                        <b id="selected-count" style="color:var(--ink);">{{ count($cart) }} món</b>
                    </div>

                    <div style="display:flex; justify-content:space-between; font-size:13.5px; margin-bottom:14px; color:var(--muted);">
                        <span>Phí vận chuyển:</span>
                        <span style="color:var(--success); font-weight:700;">Miễn phí (Toàn quốc)</span>
                    </div>

                    <div style="padding-top:14px; border-top:1px solid var(--line); margin-bottom:20px; display:flex; justify-content:space-between; align-items:baseline;">
                        <span style="font-size:14px; font-weight:700; color:var(--charcoal);">Tổng tiền thanh toán:</span>
                        <div style="text-align:right;">
                            <div id="selected-total-price" style="font-family:'JetBrains Mono',monospace; font-size:22px; font-weight:700; color:var(--gold);">
                                {{ number_format($grandTotal, 0, ',', '.') }} đ
                            </div>
                            <span style="font-size:11px; color:var(--muted);">(Đã bao gồm thuế VAT)</span>
                        </div>
                    </div>

                    <button type="submit" id="btn-checkout" class="btn btn-gold" style="width:100%; justify-content:center; padding:13px; font-size:15px; font-weight:700;">
                        🛒 Tiến Hành Thanh Toán
                    </button>

                    <div style="margin-top:14px; text-align:center;">
                        <a href="{{ route('welcome') }}" style="font-size:12.5px; color:var(--muted); text-decoration:none;">
                            ← Chọn thêm sản phẩm khác
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </form>

    <!-- Hidden form for deleting items -->
    <form id="delete-item-form" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>
@endif

@push('scripts')
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    // Toggle Select All Checkbox
    function toggleSelectAll(master) {
        const checkboxes = document.querySelectorAll('.item-checkbox');
        checkboxes.forEach(cb => cb.checked = master.checked);
        recalculateTotal();
    }

    // Recalculate total price of only CHECKED items
    function recalculateTotal() {
        const checkboxes = document.querySelectorAll('.item-checkbox');
        let total = 0;
        let count = 0;

        checkboxes.forEach(cb => {
            if (cb.checked) {
                total += parseFloat(cb.getAttribute('data-subtotal')) || 0;
                count++;
            }
        });

        document.getElementById('selected-count').textContent = count + ' món';
        document.getElementById('selected-total-price').textContent = new Intl.NumberFormat('vi-VN').format(total) + ' đ';

        const btnCheckout = document.getElementById('btn-checkout');
        if (btnCheckout) {
            btnCheckout.disabled = (count === 0);
            if (count === 0) {
                btnCheckout.style.opacity = '0.5';
                btnCheckout.style.cursor = 'not-allowed';
            } else {
                btnCheckout.style.opacity = '1';
                btnCheckout.style.cursor = 'pointer';
            }
        }

        // Sync check-all box state
        const master = document.getElementById('check-all');
        if (master && checkboxes.length > 0) {
            master.checked = (count === checkboxes.length);
        }
    }

    // Quantity buttons +/-
    function changeQty(id, delta) {
        const input = document.getElementById(`qty-input-${id}`);
        if (!input) return;
        let val = parseInt(input.value) || 1;
        val += delta;
        if (val < 1) val = 1;
        input.value = val;
        updateCartQuantity(id, val);
    }

    // Update Quantity via AJAX PATCH
    function updateCartQuantity(id, qty) {
        fetch(`/cart/${id}`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ quantity: qty })
        })
        .then(res => res.json())
        .then(data => {
            if (data && data.status === 'success') {
                const subtotalEl = document.getElementById(`item-subtotal-${id}`);
                if (subtotalEl) subtotalEl.textContent = data.item_total;

                const cb = document.querySelector(`.item-checkbox[value="${id}"]`);
                if (cb) {
                    const price = parseFloat(cb.getAttribute('data-price')) || 0;
                    const newSubtotal = price * parseInt(qty);
                    cb.setAttribute('data-qty', qty);
                    cb.setAttribute('data-subtotal', newSubtotal);
                }
                recalculateTotal();
            }
        })
        .catch(err => console.error(err));
    }

    // Remove single item from cart
    function removeItem(id) {
        if (!confirm('Bạn có chắc muốn xoá sản phẩm này khỏi giỏ hàng?')) return;
        const deleteForm = document.getElementById('delete-item-form');
        deleteForm.action = `/cart/remove/${id}`;
        deleteForm.submit();
    }
</script>
@endpush

@endsection
