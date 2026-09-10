@extends('layouts.store')
@section('title', 'Chi Tiết Đơn Hàng #' . $order->id . ' · Theia & Co.')

@section('content')
<div class="page__header" style="margin-bottom:24px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
    <div>
        <div style="display:flex; align-items:center; gap:10px; margin-bottom:4px;">
            <h1 style="font-family:'Fraunces',serif; font-size:26px; font-weight:700; color:var(--maroon); margin:0;">
                Chi Tiết Đơn Hàng #{{ $order->id }}
            </h1>
            @if($order->status === 'paid')
                <span style="padding:4px 12px; background:#E8F5E9; color:#2E7D32; border-radius:12px; font-size:12px; font-weight:700;">
                    ✓ Đã thanh toán
                </span>
            @elseif($order->status === 'cod_ordered')
                <span style="padding:4px 12px; background:#E3F2FD; color:#1565C0; border-radius:12px; font-size:12px; font-weight:700;">
                    📦 COD Đặt thành công
                </span>
            @else
                <span style="padding:4px 12px; background:#FFF3E0; color:#E65100; border-radius:12px; font-size:12px; font-weight:700;">
                    ⏳ Chờ thanh toán
                </span>
            @endif
        </div>
        <p style="font-size:13px; color:var(--muted); margin:0;">
            Đặt ngày: {{ $order->created_at->format('d/m/Y \l\ú\c H:i') }}
        </p>
    </div>
    <div style="display:flex; gap:10px;">
        <a href="{{ route('user.orders.index') }}" class="btn btn-ghost btn-sm">
            ← Quay lại danh sách đơn hàng
        </a>
        @if($order->status !== 'paid' && $order->status !== 'cod_ordered')
            <a href="{{ route('user.orders.momo.pay', $order) }}" class="btn btn-sm" style="background:#A50064; color:#fff; text-decoration:none; font-weight:600;">
                💳 Thanh toán lại qua MoMo
            </a>
        @endif
    </div>
</div>

<div style="display:grid; grid-template-columns:2fr 1fr; gap:24px; align-items:flex-start;">
    
    <!-- Left Column: Danh sách sản phẩm & Lịch sử giao dịch -->
    <div style="display:flex; flex-direction:column; gap:24px;">
        
        <!-- Box 1: Danh sách sản phẩm -->
        <div style="background:#fff; border:1px solid var(--line); border-radius:14px; padding:24px; box-shadow:0 4px 18px rgba(0,0,0,0.02);">
            <h2 style="font-family:'Fraunces',serif; font-size:17px; font-weight:700; color:var(--charcoal); margin-bottom:16px; padding-bottom:10px; border-bottom:1px solid var(--line);">
                🛍️ Sản Phẩm Trong Đơn ({{ $order->items->count() }} món)
            </h2>

            <div style="display:flex; flex-direction:column; gap:14px;">
                @foreach($order->items as $item)
                    @php
                        $prod = $item->product;
                        $img = $prod ? ($prod->image ? (str_starts_with($prod->image, 'http') ? $prod->image : asset('storage/' . $prod->image)) : null) : null;
                    @endphp
                    <div style="display:flex; justify-content:space-between; align-items:center; gap:14px; padding-bottom:12px; border-bottom:1px solid #F5F1EB;">
                        <div style="display:flex; align-items:center; gap:14px;">
                            @if($img)
                                <img src="{{ $img }}" style="width:56px; height:56px; object-fit:cover; border-radius:8px; border:1px solid var(--line);">
                            @else
                                <div style="width:56px; height:56px; background:#F2EDE4; border-radius:8px; display:flex; align-items:center; justify-content:center; font-size:10px; color:var(--muted);">No img</div>
                            @endif
                            <div>
                                <div style="font-size:14px; font-weight:700; color:var(--ink);">
                                    {{ $prod->name ?? 'Sản phẩm không xác định' }}
                                </div>
                                <div style="font-size:12px; color:var(--muted); margin-top:3px;">
                                    Đơn giá: {{ number_format($item->price, 0, ',', '.') }} đ &times; {{ $item->quantity }}
                                </div>
                            </div>
                        </div>
                        <div style="font-family:'JetBrains Mono',monospace; font-size:14.5px; font-weight:700; color:var(--maroon);">
                            {{ number_format($item->price * $item->quantity, 0, ',', '.') }} đ
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Price calculation -->
            <div style="margin-top:20px; padding-top:16px; border-top:1.5px solid var(--line); display:flex; flex-direction:column; gap:8px; font-size:13.5px;">
                @php
                    $subtotal = $order->items->sum(fn($it) => $it->price * $it->quantity);
                @endphp
                <div style="display:flex; justify-content:space-between; color:var(--muted);">
                    <span>Tổng tiền sản phẩm:</span>
                    <span style="font-family:'JetBrains Mono',monospace; font-weight:600; color:var(--ink);">{{ number_format($subtotal, 0, ',', '.') }} đ</span>
                </div>
                <div style="display:flex; justify-content:space-between; color:var(--muted);">
                    <span>Cước vận chuyển GHN:</span>
                    <span style="font-family:'JetBrains Mono',monospace; font-weight:600; color:var(--gold);">{{ number_format($order->ghn_total_fee, 0, ',', '.') }} đ</span>
                </div>
                <div style="display:flex; justify-content:space-between; padding-top:10px; border-top:1px dashed var(--line); font-size:16px; font-weight:700;">
                    <span style="color:var(--charcoal);">Tổng số tiền thanh toán:</span>
                    <span style="font-family:'JetBrains Mono',monospace; font-size:20px; color:var(--maroon);">{{ number_format($order->total_price, 0, ',', '.') }} đ</span>
                </div>
            </div>
        </div>

        <!-- Box 2: Nhật ký giao dịch tài chính (Payment Transactions) -->
        <div style="background:#fff; border:1px solid var(--line); border-radius:14px; padding:24px; box-shadow:0 4px 18px rgba(0,0,0,0.02);">
            <div style="margin-bottom:16px; padding-bottom:10px; border-bottom:1px solid var(--line);">
                <h2 style="font-family:'Fraunces',serif; font-size:17px; font-weight:700; color:var(--charcoal); margin:0;">
                    💳 Nhật Ký Giao Dịch Tài Chính (Payment Transactions)
                </h2>
            </div>

            @if($order->paymentTransactions->count() > 0)
                <div style="overflow-x:auto;">
                    <table style="width:100%; border-collapse:collapse; font-size:12.5px; text-align:left;">
                        <thead>
                            <tr style="background:#FAF8F5; border-bottom:1px solid var(--line); color:var(--charcoal);">
                                <th style="padding:10px 12px;">Cổng TT</th>
                                <th style="padding:10px 12px;">Mã Đơn GD</th>
                                <th style="padding:10px 12px;">Mã MoMo/Đối tác</th>
                                <th style="padding:10px 12px;">Số tiền</th>
                                <th style="padding:10px 12px;">Trạng thái</th>
                                <th style="padding:10px 12px;">Thời gian</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->paymentTransactions as $tx)
                                <tr style="border-bottom:1px solid var(--line);">
                                    <td style="padding:10px 12px; font-weight:700; text-transform:uppercase;">
                                        @if($tx->gateway === 'momo')
                                            <span style="color:#A50064;">MoMo</span>
                                        @else
                                            <span style="color:var(--ink);">{{ $tx->gateway }}</span>
                                        @endif
                                    </td>
                                    <td style="padding:10px 12px; font-family:'JetBrains Mono',monospace; font-size:11.5px; color:var(--muted);">
                                        {{ $tx->gateway_order_id ?? 'N/A' }}
                                    </td>
                                    <td style="padding:10px 12px; font-family:'JetBrains Mono',monospace; font-size:11.5px;">
                                        {{ $tx->transaction_id ?? '-' }}
                                    </td>
                                    <td style="padding:10px 12px; font-family:'JetBrains Mono',monospace; font-weight:700;">
                                        {{ number_format($tx->amount, 0, ',', '.') }} đ
                                    </td>
                                    <td style="padding:10px 12px;">
                                        @if($tx->status === 'paid' || $tx->status === 'completed')
                                            <span style="color:#2E7D32; font-weight:700;">● Thành công</span>
                                        @elseif($tx->status === 'failed')
                                            <span style="color:var(--danger); font-weight:700;">● Thất bại</span>
                                        @elseif($tx->status === 'initiated')
                                            <span style="color:#F57F17; font-weight:700;">● Đang chuyển hướng</span>
                                        @else
                                            <span style="color:var(--muted); font-weight:600;">● {{ ucfirst($tx->status) }}</span>
                                        @endif
                                        @if($tx->message)
                                            <div style="font-size:11px; color:var(--muted);">{{ $tx->message }}</div>
                                        @endif
                                    </td>
                                    <td style="padding:10px 12px; color:var(--muted); font-size:11.5px;">
                                        {{ $tx->paid_at ? $tx->paid_at->format('d/m/Y H:i') : $tx->created_at->format('d/m/Y H:i') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div style="color:var(--muted); font-size:13px; font-style:italic;">
                    Chưa ghi nhận giao dịch nào cho đơn hàng này.
                </div>
            @endif
        </div>

    </div>

    <!-- Right Column: Thông tin nhận hàng & Vận chuyển GHN -->
    <div style="display:flex; flex-direction:column; gap:24px;">
        
        <!-- Người nhận -->
        <div style="background:#fff; border:1px solid var(--line); border-radius:14px; padding:22px; box-shadow:0 4px 18px rgba(0,0,0,0.02);">
            <h3 style="font-family:'Fraunces',serif; font-size:16px; font-weight:700; color:var(--charcoal); margin-bottom:14px; padding-bottom:8px; border-bottom:1px solid var(--line);">
                📍 Địa Chỉ Nhận Hàng
            </h3>
            
            <div style="display:flex; flex-direction:column; gap:10px; font-size:13.5px;">
                <div>
                    <span style="color:var(--muted); font-size:12px; display:block;">Người nhận:</span>
                    <b style="color:var(--ink);">{{ $order->name }}</b>
                </div>
                <div>
                    <span style="color:var(--muted); font-size:12px; display:block;">Số điện thoại:</span>
                    <b style="color:var(--ink);">{{ $order->phone }}</b>
                </div>
                <div>
                    <span style="color:var(--muted); font-size:12px; display:block;">Địa chỉ chi tiết:</span>
                    <div style="color:var(--ink); line-height:1.4; margin-top:2px;">{{ $order->address }}</div>
                </div>
            </div>
        </div>

        <!-- Thông tin vận đơn GHN -->
        <div style="background:#fff; border:1.5px solid #FFE0B2; border-radius:14px; padding:22px; box-shadow:0 4px 18px rgba(0,0,0,0.02);">
            <div style="margin-bottom:12px; padding-bottom:8px; border-bottom:1px solid #FFE0B2;">
                <h3 style="font-family:'Fraunces',serif; font-size:16px; font-weight:700; color:#E65100; margin:0;">
                    🚚 Giao Hàng Nhanh (GHN)
                </h3>
            </div>

            <div style="display:flex; flex-direction:column; gap:10px; font-size:13px;">
                <div>
                    <span style="color:var(--muted); font-size:12px; display:block;">Mã vận đơn:</span>
                    @if($order->ghn_order_code)
                        <span style="font-family:'JetBrains Mono',monospace; font-size:15px; font-weight:700; color:var(--maroon); background:#FAF8F5; padding:4px 8px; border-radius:6px; display:inline-block; border:1px solid var(--line); margin-top:2px;">
                            {{ $order->ghn_order_code }}
                        </span>
                    @else
                        <span style="color:var(--muted); font-style:italic;">Chưa có mã vận đơn</span>
                    @endif
                </div>

                <div>
                    <span style="color:var(--muted); font-size:12px; display:block;">Trạng thái giao hàng:</span>
                    <b style="color:var(--ink);">
                        @if($order->shipping_status === 'ready_to_pick')
                            🚚 Chờ bưu tá lấy hàng (ready_to_pick)
                        @elseif($order->shipping_status === 'delivering')
                            🚀 Đang vận chuyển giao hàng
                        @elseif($order->shipping_status === 'delivered')
                            ✅ Giao hàng thành công
                        @elseif($order->shipping_status === 'pending')
                            ⏳ Chờ GHN tiếp nhận
                        @else
                            {{ ucfirst($order->shipping_status) }}
                        @endif
                    </b>
                </div>

                <div>
                    <span style="color:var(--muted); font-size:12px; display:block;">Phí vận chuyển thực tế:</span>
                    <b style="color:var(--gold); font-family:'JetBrains Mono',monospace;">{{ number_format($order->ghn_total_fee, 0, ',', '.') }} đ</b>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
