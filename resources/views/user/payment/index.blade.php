@extends('layouts.store')
@section('title', 'Thanh Toán Đơn Hàng · Theia & Co.')

@section('content')
<div class="page__header" style="margin-bottom:24px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
    <div>
        <h1 style="font-family:'Fraunces',serif; font-size:26px; font-weight:700; color:var(--maroon); margin:0;">
            🛒 Thanh Toán Đơn Hàng
        </h1>
        <p style="font-size:13px; color:var(--muted); margin:4px 0 0;">
            Tính cước vận chuyển chuẩn GHN &amp; Hỗ trợ thanh toán bảo mật MoMo
        </p>
    </div>
    <div style="display:flex; gap:10px;">
        <a href="{{ route('cart.index') }}" class="btn btn-ghost btn-sm">
            ← Quay lại giỏ hàng
        </a>
        <a href="{{ route('user.orders.index') }}" class="btn btn-ghost btn-sm" style="color:var(--gold); border-color:var(--gold-border);">
            📦 Lịch sử đơn hàng
        </a>
    </div>
</div>

@if(session('error'))
    <div style="background:#FDF2F2; border-left:4px solid var(--danger); color:var(--danger); padding:12px 16px; border-radius:6px; margin-bottom:20px; font-size:14px; font-weight:500;">
        ⚠️ {{ session('error') }}
    </div>
@endif

@if(session('warning'))
    <div style="background:#FFFBEB; border-left:4px solid #F59E0B; color:#92400E; padding:12px 16px; border-radius:6px; margin-bottom:20px; font-size:14px; font-weight:500;">
        🔔 {{ session('warning') }}
    </div>
@endif

<form id="checkout-form" action="{{ route('user.payment.process') }}" method="POST" onsubmit="return validateBeforeSubmit(event)">
    @csrf
    <div style="display:flex; gap:28px; flex-wrap:wrap; align-items:flex-start;">

        <!-- Left Column: Thông tin nhận hàng & Phương thức thanh toán -->
        <div style="flex:1; min-width:320px; display:flex; flex-direction:column; gap:24px;">
            
            <!-- Card 1: Thông tin giao hàng & GHN -->
            <div style="background:#fff; border:1px solid var(--line); border-radius:14px; padding:24px; box-shadow:0 4px 18px rgba(0,0,0,0.02);">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; padding-bottom:10px; border-bottom:1px solid var(--line);">
                    <h2 style="font-family:'Fraunces',serif; font-size:18px; font-weight:700; color:var(--charcoal); margin:0;">
                        1. Thông Tin Nhận Hàng &amp; Địa Chỉ GHN
                    </h2>
                    <span style="font-size:11px; font-weight:700; background:#FFF3E0; color:#E65100; padding:3px 8px; border-radius:12px; border:1px solid #FFE0B2;">
                        🚚 Giao Hàng Nhanh
                    </span>
                </div>

                <div style="display:flex; flex-direction:column; gap:16px;">
                    <!-- Họ và tên -->
                    <div>
                        <label style="display:block; font-size:13px; font-weight:700; color:var(--ink); margin-bottom:6px;">
                            Họ và tên người nhận <span style="color:var(--danger)">*</span>
                        </label>
                        <input type="text" name="name" id="checkout-name" value="{{ Auth::user()->name ?? '' }}" placeholder="VD: Nguyễn Văn A" required style="width:100%; padding:10px 14px; border:1px solid var(--line); border-radius:8px; font-size:14px;">
                    </div>

                    <!-- Số điện thoại -->
                    <div>
                        <label style="display:block; font-size:13px; font-weight:700; color:var(--ink); margin-bottom:6px;">
                            Số điện thoại nhận hàng <span style="color:var(--danger)">*</span>
                        </label>
                        <input type="tel" name="phone" id="checkout-phone" placeholder="VD: 0912345678 (10 số, bắt đầu bằng 0)" pattern="^0\d{9}$" required style="width:100%; padding:10px 14px; border:1px solid var(--line); border-radius:8px; font-size:14px;">
                        <span style="font-size:11px; color:var(--muted); margin-top:3px; display:block;">Định dạng: 10 chữ số bắt đầu bằng số 0</span>
                    </div>

                    <!-- Chọn địa chỉ GHN: Tỉnh/Thành -> Quận/Huyện -> Phường/Xã -->
                    <div>
                        <label style="display:block; font-size:13px; font-weight:700; color:var(--ink); margin-bottom:6px;">
                            Khu vực giao hàng (API Giao Hàng Nhanh) <span style="color:var(--danger)">*</span>
                        </label>
                        
                        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(180px, 1fr)); gap:10px;">
                            <!-- 1. Tỉnh / Thành phố -->
                            <div>
                                <label style="font-size:12px; color:var(--muted); display:block; margin-bottom:4px;">Tỉnh / Thành phố</label>
                                <select id="province_select" required style="width:100%; padding:10px 12px; border:1px solid var(--line); border-radius:8px; font-size:13.5px; background:#FAF8F5; cursor:pointer;">
                                    <option value="">-- Đang tải Tỉnh/Thành... --</option>
                                </select>
                            </div>

                            <!-- 2. Quận / Huyện -->
                            <div>
                                <label style="font-size:12px; color:var(--muted); display:block; margin-bottom:4px;">Quận / Huyện</label>
                                <select id="district_select" name="to_district_id" required style="width:100%; padding:10px 12px; border:1px solid var(--line); border-radius:8px; font-size:13.5px; background:#FAF8F5; cursor:pointer;" disabled>
                                    <option value="">-- Chọn Quận / Huyện --</option>
                                </select>
                            </div>

                            <!-- 3. Phường / Xã -->
                            <div>
                                <label style="font-size:12px; color:var(--muted); display:block; margin-bottom:4px;">Phường / Xã</label>
                                <select id="ward_select" name="to_ward_code" required style="width:100%; padding:10px 12px; border:1px solid var(--line); border-radius:8px; font-size:13.5px; background:#FAF8F5; cursor:pointer;" disabled>
                                    <option value="">-- Chọn Phường / Xã --</option>
                                </select>
                            </div>
                        </div>

                        <!-- 4. Số nhà, tên đường -->
                        <div style="margin-top:12px;">
                            <label style="display:block; font-size:12.5px; font-weight:700; color:var(--ink); margin-bottom:4px;">
                                Số nhà, tên đường cụ thể <span style="color:var(--danger)">*</span>
                            </label>
                            <input type="text" id="input_street" placeholder="VD: Số 28, ngõ 15 đường Cầu Giấy" required oninput="updateFullAddress()" style="width:100%; padding:10px 14px; border:1px solid var(--line); border-radius:8px; font-size:14px;">
                        </div>

                        <!-- Địa chỉ hoàn chỉnh xem trước -->
                        <div style="margin-top:12px; background:#FAF7F0; padding:10px 14px; border-radius:8px; border:1px dashed var(--gold-border); font-size:12.5px;">
                            <span style="font-weight:700; color:var(--gold);">📍 Địa chỉ giao hàng đầy đủ:</span>
                            <div id="full-address-preview" style="font-weight:600; margin-top:2px; color:var(--ink); line-height:1.4;">
                                Vui lòng chọn Tỉnh/Thành, Quận/Huyện, Phường/Xã và nhập số nhà tên đường.
                            </div>
                        </div>

                        <input type="hidden" name="address" id="hidden_full_address">
                    </div>
                </div>
            </div>

            <!-- Card 2: Hình thức thanh toán -->
            <div style="background:#fff; border:1px solid var(--line); border-radius:14px; padding:24px; box-shadow:0 4px 18px rgba(0,0,0,0.02);">
                <h2 style="font-family:'Fraunces',serif; font-size:18px; font-weight:700; color:var(--charcoal); margin-bottom:16px; padding-bottom:10px; border-bottom:1px solid var(--line);">
                    2. Phương Thức Thanh Toán
                </h2>

                <div style="display:flex; flex-direction:column; gap:12px;">
                    <!-- Option 1: Thanh toán Trực tiếp COD -->
                    <label id="label-cod" style="display:flex; align-items:flex-start; gap:12px; padding:14px 16px; border:1.5px solid var(--gold); background:#FAF7F0; border-radius:10px; cursor:pointer; transition:all 0.15s ease;">
                        <input type="radio" name="payment_method" value="cod" checked onchange="handlePaymentMethodChange(this)" style="margin-top:3px; accent-color:var(--gold); width:18px; height:18px;">
                        <div style="flex:1;">
                            <div style="display:flex; justify-content:space-between; align-items:center;">
                                <b style="font-size:14px; color:var(--ink);">Thanh toán khi nhận hàng (COD)</b>
                                <span style="font-size:12px; background:#E8F5E9; color:#2E7D32; padding:2px 8px; border-radius:4px; font-weight:600;">Tiện lợi</span>
                            </div>
                            <p style="font-size:12.5px; color:var(--muted); margin:4px 0 0;">
                                Khởi tạo vận đơn GHN tự động ngay khi đặt hàng. Thanh toán tiền mặt cho bưu tá khi nhận kiện trang sức.
                            </p>
                        </div>
                    </label>

                    <!-- Option 2: Thanh toán MoMo -->
                    <label id="label-momo" style="display:flex; align-items:flex-start; gap:12px; padding:14px 16px; border:1px solid var(--line); background:#fff; border-radius:10px; cursor:pointer; transition:all 0.15s ease;">
                        <input type="radio" name="payment_method" value="momo" onchange="handlePaymentMethodChange(this)" style="margin-top:3px; accent-color:#A50064; width:18px; height:18px;">
                        <div style="flex:1;">
                            <div style="display:flex; justify-content:space-between; align-items:center;">
                                <b style="font-size:14px; color:#A50064;">Ví điện tử &amp; Thẻ ATM qua MoMo Sandbox</b>
                                <span style="font-size:11px; background:#FCE4EC; color:#C2185B; padding:2px 8px; border-radius:4px; font-weight:700;">MoMo Gateway</span>
                            </div>
                            <p style="font-size:12.5px; color:var(--muted); margin:4px 0 0;">
                                Chuyển hướng tới cổng MoMo bảo mật. Quét mã QR hoặc dùng thẻ ATM test của MoMo để thanh toán tức thì.
                            </p>
                        </div>
                    </label>
                </div>
            </div>

        </div>

        <!-- Right Column: Tóm tắt đơn hàng -->
        <div style="width:380px; max-width:100%; flex-shrink:0;">
            <div style="background:#fff; border:1px solid var(--line); border-radius:14px; padding:22px; box-shadow:0 4px 18px rgba(0,0,0,0.03); position:sticky; top:20px;">
                <h3 style="font-family:'Fraunces',serif; font-size:18px; font-weight:700; color:var(--maroon); margin-bottom:14px; padding-bottom:10px; border-bottom:1px solid var(--line);">
                    🛒 Đơn Hàng Của Bạn ({{ count($cart) }} món)
                </h3>

                <!-- Product list preview -->
                <div style="max-height:260px; overflow-y:auto; margin-bottom:16px; padding-right:4px;">
                    @forelse($cart as $item)
                        <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; padding:10px 0; border-bottom:1px solid var(--line);">
                            <div style="display:flex; align-items:center; gap:10px;">
                                @if(!empty($item['image']))
                                    <img src="{{ $item['image'] }}" style="width:44px; height:44px; object-fit:cover; border-radius:6px; border:1px solid var(--line);">
                                @else
                                    <div style="width:44px; height:44px; background:#F2EDE4; border-radius:6px; display:flex; align-items:center; justify-content:center; font-size:9px; color:var(--muted);">No img</div>
                                @endif
                                <div>
                                    <div style="font-size:13px; font-weight:600; color:var(--ink); line-height:1.2;">{{ $item['name'] }}</div>
                                    <div style="margin-top:2px;">
                                        @if(!empty($item['variant']) && $item['variant'] !== 'Tiêu chuẩn')
                                            <span style="font-size:11px; color:var(--muted); background:#F2EDE4; padding:1px 6px; border-radius:4px;">
                                                {{ $item['variant'] }}
                                            </span>
                                        @endif
                                    </div>
                                    <span style="font-size:11.5px; color:var(--muted);">SL: {{ $item['quantity'] }}</span>
                                </div>
                            </div>
                            <div style="font-family:'JetBrains Mono',monospace; font-size:13px; font-weight:700; color:var(--maroon); flex-shrink:0;">
                                {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }} đ
                            </div>
                        </div>
                    @empty
                        <div style="text-align:center; padding:20px 0; color:var(--muted); font-size:13px;">
                            Chưa có sản phẩm nào được chọn.
                        </div>
                    @endforelse
                </div>

                <!-- Price summary -->
                <div style="display:flex; justify-content:space-between; font-size:13.5px; margin-bottom:10px; color:var(--muted);">
                    <span>Tiền hàng:</span>
                    <span style="font-family:'JetBrains Mono',monospace; font-weight:600; color:var(--ink);">{{ number_format($totalPrice, 0, ',', '.') }} đ</span>
                </div>

                <div style="display:flex; justify-content:space-between; font-size:13.5px; margin-bottom:14px; color:var(--muted);">
                    <span>Phí vận chuyển GHN:</span>
                    <span id="shipping_fee_text" style="color:var(--gold); font-weight:700; font-family:'JetBrains Mono',monospace;">0 VNĐ</span>
                </div>

                <div style="padding-top:14px; border-top:1px solid var(--line); margin-bottom:20px; display:flex; justify-content:space-between; align-items:baseline;">
                    <span style="font-size:14px; font-weight:700; color:var(--charcoal);">Tổng thanh toán:</span>
                    <div style="text-align:right;">
                        <div id="final_total_text" style="font-family:'JetBrains Mono',monospace; font-size:22px; font-weight:700; color:var(--maroon);">
                            {{ number_format($totalPrice, 0, ',', '.') }} VNĐ
                        </div>
                        <span style="font-size:11px; color:var(--muted);">(Đã bao gồm phí GHN)</span>
                    </div>
                </div>

                <input type="hidden" id="total_price_input" value="{{ $totalPrice }}">

                <!-- Submit Button -->
                <button type="submit" id="btn-submit-order" class="btn btn-gold" style="width:100%; justify-content:center; padding:13px; font-size:15px; font-weight:700;" {{ count($cart) == 0 ? 'disabled' : '' }}>
                    🛒 Xác Nhận Đặt Hàng
                </button>

                <div style="margin-top:12px; text-align:center;">
                    <a href="{{ route('cart.index') }}" style="font-size:12px; color:var(--muted); text-decoration:none;">
                        ← Sửa đổi giỏ hàng
                    </a>
                </div>
            </div>
        </div>

    </div>
</form>

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    const provinceSelect = document.getElementById('province_select');
    const districtSelect = document.getElementById('district_select');
    const wardSelect = document.getElementById('ward_select');
    const shippingFeeText = document.getElementById('shipping_fee_text');
    const finalTotalText = document.getElementById('final_total_text');
    const totalPriceInput = document.getElementById('total_price_input');

    const districtsUrl = "{{ route('locations.districts', ['provinceId' => '__PROVINCE__']) }}";
    const wardsUrl = "{{ route('locations.wards', ['districtId' => '__DISTRICT__']) }}";

    // Lấy tiền hàng an toàn từ input ẩn
    const subtotal = parseInt(totalPriceInput ? totalPriceInput.value : 0) || 0;

    // 1. Tải danh sách Tỉnh/Thành phố từ GHN
    fetch("{{ route('locations.provinces') }}")
        .then(res => res.json())
        .then(res => {
            if (res.data && Array.isArray(res.data)) {
                let options = '<option value="">-- Chọn Tỉnh / Thành phố --</option>';
                res.data.forEach(p => {
                    options += `<option value="${p.ProvinceID}" data-name="${p.ProvinceName}">${p.ProvinceName}</option>`;
                });
                provinceSelect.innerHTML = options;
            } else {
                // Fallback nếu API test của GHN gặp sự cố
                loadFallbackProvinces();
            }
        })
        .catch(err => {
            console.error("Lỗi load tỉnh thành:", err);
            loadFallbackProvinces();
        });

    function loadFallbackProvinces() {
        const fallbacks = [
            { id: 201, name: "Hà Nội" },
            { id: 202, name: "Hồ Chí Minh" },
            { id: 203, name: "Đà Nẵng" },
            { id: 204, name: "Hải Phòng" },
            { id: 205, name: "Cần Thơ" }
        ];
        let options = '<option value="">-- Chọn Tỉnh / Thành phố (Dự phòng) --</option>';
        fallbacks.forEach(p => {
            options += `<option value="${p.id}" data-name="${p.name}">${p.name}</option>`;
        });
        provinceSelect.innerHTML = options;
    }

    // 2. Khi chọn Tỉnh -> Tải Quận/Huyện
    provinceSelect.addEventListener('change', function () {
        districtSelect.innerHTML = '<option value="">-- Đang tải quận/huyện... --</option>';
        districtSelect.disabled = true;
        wardSelect.innerHTML = '<option value="">-- Chọn Phường/Xã --</option>';
        wardSelect.disabled = true;
        updateTotals(0);
        updateFullAddress();

        if (!this.value) {
            districtSelect.innerHTML = '<option value="">-- Chọn Quận / Huyện --</option>';
            return;
        }

        fetch(districtsUrl.replace('__PROVINCE__', this.value))
            .then(res => res.json())
            .then(res => {
                if (res.data && Array.isArray(res.data) && res.data.length > 0) {
                    let options = '<option value="">-- Chọn Quận / Huyện --</option>';
                    res.data.forEach(d => {
                        options += `<option value="${d.DistrictID}" data-name="${d.DistrictName}">${d.DistrictName}</option>`;
                    });
                    districtSelect.innerHTML = options;
                    districtSelect.disabled = false;
                } else {
                    districtSelect.innerHTML = '<option value="1450" data-name="Quận Cầu Giấy">Quận Cầu Giấy</option>';
                    districtSelect.disabled = false;
                    districtSelect.dispatchEvent(new Event('change'));
                }
            })
            .catch(err => {
                console.error("Lỗi load quận huyện:", err);
                districtSelect.innerHTML = '<option value="1450" data-name="Quận Cầu Giấy">Quận Cầu Giấy</option>';
                districtSelect.disabled = false;
                districtSelect.dispatchEvent(new Event('change'));
            });
    });

    // 3. Khi chọn Quận/Huyện -> Tải Phường/Xã
    districtSelect.addEventListener('change', function () {
        wardSelect.innerHTML = '<option value="">-- Đang tải phường/xã... --</option>';
        wardSelect.disabled = true;
        updateTotals(0);
        updateFullAddress();

        if (!this.value) {
            wardSelect.innerHTML = '<option value="">-- Chọn Phường / Xã --</option>';
            return;
        }

        fetch(wardsUrl.replace('__DISTRICT__', this.value))
            .then(res => res.json())
            .then(res => {
                if (res.data && Array.isArray(res.data) && res.data.length > 0) {
                    let options = '<option value="">-- Chọn Phường / Xã --</option>';
                    res.data.forEach(w => {
                        options += `<option value="${w.WardCode}" data-name="${w.WardName}">${w.WardName}</option>`;
                    });
                    wardSelect.innerHTML = options;
                    wardSelect.disabled = false;
                } else {
                    wardSelect.innerHTML = '<option value="20108" data-name="Phường Yên Hòa">Phường Yên Hòa</option>';
                    wardSelect.disabled = false;
                    wardSelect.dispatchEvent(new Event('change'));
                }
            })
            .catch(err => {
                console.error("Lỗi load phường xã:", err);
                wardSelect.innerHTML = '<option value="20108" data-name="Phường Yên Hòa">Phường Yên Hòa</option>';
                wardSelect.disabled = false;
                wardSelect.dispatchEvent(new Event('change'));
            });
    });

    // 4. Khi chọn Phường/Xã -> Tính cước vận chuyển GHN
    wardSelect.addEventListener('change', function () {
        updateFullAddress();
        if (!this.value || !districtSelect.value) return;

        shippingFeeText.innerText = 'Đang tính cước GHN...';

        fetch("{{ route('locations.fee') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                to_district_id: parseInt(districtSelect.value),
                to_ward_code: this.value
            })
        })
        .then(res => res.json())
        .then(res => {
            if (res.code === 200 && res.data) {
                const fee = parseInt(res.data.total) || 0;
                updateTotals(fee);
            } else {
                // Fallback nếu phí chưa có: gán phí tiêu chuẩn 25.000 VNĐ
                const defaultFee = 25000;
                updateTotals(defaultFee);
            }
        })
        .catch(err => {
            console.error("Lỗi tính phí:", err);
            updateTotals(25000);
        });
    });

    function updateTotals(fee) {
        shippingFeeText.innerText = new Intl.NumberFormat('vi-VN').format(fee) + ' VNĐ';
        const finalAmount = subtotal + fee;
        finalTotalText.innerText = new Intl.NumberFormat('vi-VN').format(finalAmount) + ' VNĐ';
        if (totalPriceInput) {
            totalPriceInput.value = finalAmount;
        }
    }
});

// Cập nhật địa chỉ ghép nối hoàn chỉnh
function updateFullAddress() {
    const provSelect = document.getElementById('province_select');
    const distSelect = document.getElementById('district_select');
    const wardSelect = document.getElementById('ward_select');
    const street = document.getElementById('input_street').value.trim();

    const provName = provSelect.options[provSelect.selectedIndex]?.dataset?.name || '';
    const distName = distSelect.options[distSelect.selectedIndex]?.dataset?.name || '';
    const wardName = wardSelect.options[wardSelect.selectedIndex]?.dataset?.name || '';

    const previewEl = document.getElementById('full-address-preview');
    const hiddenAddress = document.getElementById('hidden_full_address');

    const parts = [];
    if (street) parts.push(street);
    if (wardName) parts.push(wardName);
    if (distName) parts.push(distName);
    if (provName) parts.push(provName);

    if (parts.length > 0) {
        const full = parts.join(', ');
        previewEl.textContent = full;
        previewEl.style.color = 'var(--ink)';
        hiddenAddress.value = full;
    } else {
        previewEl.textContent = 'Vui lòng chọn Tỉnh/Thành, Quận/Huyện, Phường/Xã và nhập số nhà tên đường.';
        previewEl.style.color = 'var(--muted)';
        hiddenAddress.value = '';
    }
}

// Chuyển đổi style khi chọn hình thức thanh toán
function handlePaymentMethodChange(radio) {
    const labelCod = document.getElementById('label-cod');
    const labelMomo = document.getElementById('label-momo');

    if (radio.value === 'cod') {
        labelCod.style.borderColor = 'var(--gold)';
        labelCod.style.background = '#FAF7F0';
        labelMomo.style.borderColor = 'var(--line)';
        labelMomo.style.background = '#fff';
    } else {
        labelMomo.style.borderColor = '#A50064';
        labelMomo.style.background = '#FDF2F8';
        labelCod.style.borderColor = 'var(--line)';
        labelCod.style.background = '#fff';
    }
}

// Kiểm tra trước khi submit
function validateBeforeSubmit(e) {
    const dist = document.getElementById('district_select').value;
    const ward = document.getElementById('ward_select').value;
    const street = document.getElementById('input_street').value.trim();
    const address = document.getElementById('hidden_full_address').value.trim();

    if (!dist || !ward || !street || !address) {
        alert('Vui lòng chọn đầy đủ Tỉnh/Thành, Quận/Huyện, Phường/Xã và nhập Số nhà, tên đường để GHN tính phí chính xác!');
        return false;
    }

    const btn = document.getElementById('btn-submit-order');
    btn.disabled = true;
    btn.innerText = 'Đang xử lý đơn hàng...';
    return true;
}
</script>
@endpush
@endsection
