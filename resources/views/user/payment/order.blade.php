@extends('layouts.store')
@section('title', 'Lịch Sử Đơn Hàng · Theia & Co.')

@section('content')
<div class="page__header" style="margin-bottom:24px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
    <div>
        <h1 style="font-family:'Fraunces',serif; font-size:26px; font-weight:700; color:var(--maroon); margin:0;">
            📦 Lịch Sử Đơn Hàng Của Bạn
        </h1>
        <p style="font-size:13px; color:var(--muted); margin:4px 0 0;">
            Theo dõi trạng thái đơn hàng, vận chuyển GHN và tiến trình thanh toán MoMo
        </p>
    </div>
    <div style="display:flex; gap:10px;">
        <a href="{{ route('welcome') }}" class="btn btn-ghost btn-sm">
            ← Tiếp tục mua sắm
        </a>
        <a href="{{ route('cart.index') }}" class="btn btn-gold btn-sm">
            🛒 Giỏ hàng
        </a>
    </div>
</div>

@if(session('success'))
    <div style="background:#E8F5E9; border-left:4px solid var(--success); color:#1B5E20; padding:14px 18px; border-radius:8px; margin-bottom:22px; font-size:14px; font-weight:600; display:flex; align-items:center; gap:8px;">
        <span>✅</span>
        <span>{{ session('success') }}</span>
    </div>
@endif

@if(session('warning'))
    <div style="background:#FFFBEB; border-left:4px solid #F59E0B; color:#92400E; padding:14px 18px; border-radius:8px; margin-bottom:22px; font-size:14px; font-weight:600; display:flex; align-items:center; gap:8px;">
        <span>⚠️</span>
        <span>{{ session('warning') }}</span>
    </div>
@endif

@if(session('error'))
    <div style="background:#FDF2F2; border-left:4px solid var(--danger); color:var(--danger); padding:14px 18px; border-radius:8px; margin-bottom:22px; font-size:14px; font-weight:600; display:flex; align-items:center; gap:8px;">
        <span>❌</span>
        <span>{{ session('error') }}</span>
    </div>
@endif

<div style="background:#fff; border:1px solid var(--line); border-radius:14px; box-shadow:0 4px 18px rgba(0,0,0,0.02); overflow:hidden;">
    @if($orders->count() > 0)
        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; text-align:left; font-size:13.5px;">
                <thead>
                    <tr style="background:#FAF8F5; border-bottom:1.5px solid var(--line); color:var(--charcoal); font-weight:700;">
                        <th style="padding:14px 16px;">Mã Đơn</th>
                        <th style="padding:14px 16px;">Ngày Đặt</th>
                        <th style="padding:14px 16px;">Người Nhận</th>
                        <th style="padding:14px 16px;">Sản Phẩm</th>
                        <th style="padding:14px 16px;">Tổng Tiền</th>
                        <th style="padding:14px 16px;">Thanh Toán</th>
                        <th style="padding:14px 16px;">Vận Chuyển (GHN)</th>
                        <th style="padding:14px 16px; text-align:center;">Thao Tác</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        @php
                            $latestTx = $order->paymentTransactions->first();
                            $isMomo = $latestTx && $latestTx->gateway === 'momo';
                            $canPayAgain = ($order->status !== 'paid' && $order->status !== 'cod_ordered') || ($isMomo && $order->status !== 'paid');
                        @endphp
                        <tr style="border-bottom:1px solid var(--line); transition:background 0.15s ease;" onmouseover="this.style.background='#FDFAF7'" onmouseout="this.style.background='#fff'">
                            <!-- Order ID -->
                            <td style="padding:14px 16px; font-family:'JetBrains Mono',monospace; font-weight:700; color:var(--maroon);">
                                #{{ $order->id }}
                            </td>

                            <!-- Date -->
                            <td style="padding:14px 16px; color:var(--muted); font-size:12.5px;">
                                {{ $order->created_at->format('d/m/Y H:i') }}
                            </td>

                            <!-- Recipient -->
                            <td style="padding:14px 16px;">
                                <div style="font-weight:600; color:var(--ink);">{{ $order->name }}</div>
                                <div style="font-size:12px; color:var(--muted);">{{ $order->phone }}</div>
                                <div style="font-size:11.5px; color:#9E978E; max-width:180px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" title="{{ $order->address }}">
                                    📍 {{ $order->address }}
                                </div>
                            </td>

                            <!-- Items summary -->
                            <td style="padding:14px 16px;">
                                <div style="display:flex; flex-direction:column; gap:4px; max-width:200px;">
                                    @foreach($order->items->take(2) as $item)
                                        <div style="font-size:12.5px; color:var(--ink); line-height:1.2; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" title="{{ $item->product->name ?? 'Sản phẩm' }}">
                                            • {{ $item->product->name ?? 'Sản phẩm' }} (x{{ $item->quantity }})
                                        </div>
                                    @endforeach
                                    @if($order->items->count() > 2)
                                        <span style="font-size:11px; color:var(--muted);">+{{ $order->items->count() - 2 }} món khác</span>
                                    @endif
                                </div>
                            </td>

                            <!-- Total Price & Fee -->
                            <td style="padding:14px 16px;">
                                <div style="font-family:'JetBrains Mono',monospace; font-weight:700; color:var(--maroon); font-size:14px;">
                                    {{ number_format($order->total_price, 0, ',', '.') }} đ
                                </div>
                                <div style="font-size:11px; color:var(--muted);">
                                    Ship GHN: {{ number_format($order->ghn_total_fee, 0, ',', '.') }} đ
                                </div>
                            </td>

                            <!-- Payment status badge -->
                            <td style="padding:14px 16px;">
                                @if($order->status === 'paid')
                                    <span style="display:inline-block; padding:3px 10px; background:#E8F5E9; color:#2E7D32; border-radius:12px; font-size:12px; font-weight:700;">
                                        ✓ Đã thanh toán
                                    </span>
                                @elseif($order->status === 'cod_ordered')
                                    <span style="display:inline-block; padding:3px 10px; background:#E3F2FD; color:#1565C0; border-radius:12px; font-size:12px; font-weight:700;">
                                        📦 COD Đặt thành công
                                    </span>
                                @else
                                    <span style="display:inline-block; padding:3px 10px; background:#FFF3E0; color:#E65100; border-radius:12px; font-size:12px; font-weight:700;">
                                        ⏳ Chờ thanh toán
                                    </span>
                                @endif

                                @if($latestTx)
                                    <div style="font-size:11px; color:var(--muted); margin-top:3px; text-transform:uppercase; font-weight:600;">
                                        Qua: {{ $latestTx->gateway }}
                                    </div>
                                @endif
                            </td>

                            <!-- GHN Shipping Status & Tracking Code -->
                            <td style="padding:14px 16px;">
                                @if($order->ghn_order_code)
                                    <div style="margin-bottom:4px;">
                                        <span style="font-family:'JetBrains Mono',monospace; font-size:12px; font-weight:700; background:#FFF8E1; color:#F57F17; padding:2px 8px; border-radius:4px; border:1px solid #FFE082;">
                                            {{ $order->ghn_order_code }}
                                        </span>
                                    </div>
                                    @if($order->shipping_status === 'ready_to_pick')
                                        <span style="font-size:11.5px; color:#2E7D32; font-weight:600;">● Chờ GHN lấy hàng</span>
                                    @elseif($order->shipping_status === 'delivering')
                                        <span style="font-size:11.5px; color:#1565C0; font-weight:600;">● Đang giao hàng</span>
                                    @elseif($order->shipping_status === 'delivered')
                                        <span style="font-size:11.5px; color:#2E7D32; font-weight:600;">● Giao thành công</span>
                                    @else
                                        <span style="font-size:11.5px; color:var(--muted);">● {{ ucfirst($order->shipping_status) }}</span>
                                    @endif
                                @else
                                    <span style="font-size:12px; color:var(--muted); font-style:italic;">
                                        Chưa tạo vận đơn GHN
                                    </span>
                                @endif
                            </td>

                            <!-- Actions -->
                            <td style="padding:14px 16px; text-align:center; white-space:nowrap;">
                                <div style="display:flex; flex-direction:column; gap:6px; align-items:center;">
                                    <a href="{{ route('user.orders.show', $order) }}" class="btn btn-ghost btn-sm" style="width:100%; justify-content:center;">
                                        👁️ Chi tiết
                                    </a>

                                    @if($canPayAgain)
                                        <a href="{{ route('user.orders.momo.pay', $order) }}" class="btn btn-sm" style="background:#A50064; color:#fff; border:none; width:100%; justify-content:center; font-weight:600; text-decoration:none;" title="Thanh toán lại đơn hàng qua MoMo">
                                            💳 Trả lại MoMo
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($orders->hasPages())
            <div style="padding:16px 20px; border-top:1px solid var(--line);">
                {{ $orders->links() }}
            </div>
        @endif
    @else
        <div style="text-align:center; padding:60px 20px;">
            <div style="font-size:48px; margin-bottom:12px;">🛍️</div>
            <h3 style="font-family:'Fraunces',serif; font-size:18px; color:var(--charcoal); margin-bottom:8px;">
                Bạn chưa có đơn hàng nào
            </h3>
            <p style="font-size:13.5px; color:var(--muted); margin-bottom:20px;">
                Hãy khám phá các mẫu trang sức quý phái tại Theia &amp; Co. và đặt hàng ngay hôm nay.
            </p>
            <a href="{{ route('welcome') }}" class="btn btn-gold">
                Khám phá sản phẩm
            </a>
        </div>
    @endif
</div>
@endsection
