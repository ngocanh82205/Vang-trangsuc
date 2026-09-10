<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xác nhận đơn hàng · Theia &amp; Co.</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #F7F4EE;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #241F1B;
            -webkit-font-smoothing: antialiased;
        }
        .email-wrapper {
            width: 100%;
            background-color: #F7F4EE;
            padding: 30px 15px;
        }
        .email-card {
            max-width: 600px;
            margin: 0 auto;
            background-color: #FFFFFF;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
            border: 1px solid #E7E1D6;
        }
        .email-header {
            background-color: #171412;
            padding: 28px 24px;
            text-align: center;
            border-bottom: 3px solid #B8892B;
        }
        .email-header h1 {
            margin: 0;
            font-size: 22px;
            letter-spacing: 3px;
            color: #E7CE93;
            font-weight: 700;
            text-transform: uppercase;
        }
        .email-header p {
            margin: 6px 0 0 0;
            font-size: 11px;
            letter-spacing: 1.5px;
            color: #A69E94;
            text-transform: uppercase;
        }
        .email-body {
            padding: 32px 28px;
        }
        .status-badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-bottom: 20px;
        }
        .status-paid {
            background-color: #E9F0EA;
            color: #4C7A62;
            border: 1px solid #C4E2CF;
        }
        .status-cod {
            background-color: #FFF3E0;
            color: #E65100;
            border: 1px solid #FFE0B2;
        }
        .greeting {
            font-size: 18px;
            font-weight: 700;
            color: #171412;
            margin: 0 0 10px 0;
        }
        .subtext {
            font-size: 14px;
            line-height: 1.6;
            color: #6B6258;
            margin: 0 0 24px 0;
        }
        .order-meta-box {
            background-color: #FAF7F2;
            border: 1px solid #E7E1D6;
            border-radius: 10px;
            padding: 16px 18px;
            margin-bottom: 24px;
        }
        .order-meta-grid {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        .order-meta-grid td {
            padding: 6px 0;
            vertical-align: top;
        }
        .meta-label {
            color: #8A8078;
            width: 40%;
        }
        .meta-value {
            color: #171412;
            font-weight: 600;
            text-align: right;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
            font-size: 13px;
        }
        .items-table th {
            text-align: left;
            padding: 10px 12px;
            background-color: #FAF7F2;
            border-bottom: 1px solid #E7E1D6;
            color: #423B34;
            font-size: 11.5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .items-table td {
            padding: 12px;
            border-bottom: 1px solid #EFECE6;
            color: #241F1B;
        }
        .pricing-box {
            background-color: #FAF8F5;
            border-radius: 10px;
            padding: 16px 20px;
            margin-bottom: 28px;
            border: 1px solid #E7E1D6;
        }
        .pricing-row {
            display: flex;
            justify-content: space-between;
            font-size: 13.5px;
            padding: 4px 0;
            color: #6B6258;
        }
        .pricing-row.total {
            border-top: 1.5px dashed #D4CCC1;
            margin-top: 8px;
            padding-top: 12px;
            font-size: 16px;
            font-weight: 700;
            color: #58151c;
        }
        .btn-cta {
            display: block;
            text-align: center;
            background-color: #B8892B;
            color: #FFFFFF !important;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            padding: 14px 24px;
            border-radius: 8px;
            letter-spacing: 0.5px;
            margin: 0 auto 20px;
        }
        .email-footer {
            background-color: #FAF7F2;
            padding: 20px 28px;
            text-align: center;
            border-top: 1px solid #E7E1D6;
            font-size: 12px;
            color: #8A8078;
            line-height: 1.5;
        }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <div class="email-card">
            <!-- Header Thương hiệu -->
            <div class="email-header">
                <h1>Theia &amp; Co.</h1>
                <p>Tiệm Vàng Bạc &amp; Trang Sức Cao Cấp</p>
            </div>

            <!-- Thân Email -->
            <div class="email-body">
                @if($paymentMethod === 'MoMo')
                    <div class="status-badge status-paid">
                        ✔ Thanh Toán MoMo Thành Công
                    </div>
                @else
                    <div class="status-badge status-cod">
                        ✔ Đặt Hàng Thành Công (COD)
                    </div>
                @endif

                <h2 class="greeting">Kính chào {{ $order->name }},</h2>
                <p class="subtext">
                    Cảm ơn Quý khách đã tin tưởng mua sắm tại <b>Theia &amp; Co.</b>
                    @if($paymentMethod === 'MoMo')
                        Chúng tôi đã nhận được thanh toán thành công cho đơn hàng <b>#{{ $order->id }}</b>.
                    @else
                        Đơn hàng <b>#{{ $order->id }}</b> của Quý khách đã được tiếp nhận và chuyển sang bộ phận vận chuyển Giao Hàng Nhanh (GHN).
                    @endif
                </p>

                <!-- Thông tin đơn hàng -->
                <div class="order-meta-box">
                    <table class="order-meta-grid">
                        <tr>
                            <td class="meta-label">Mã đơn hàng:</td>
                            <td class="meta-value">#{{ $order->id }}</td>
                        </tr>
                        <tr>
                            <td class="meta-label">Thời gian đặt:</td>
                            <td class="meta-value">{{ $order->created_at->format('H:i, d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <td class="meta-label">Phương thức:</td>
                            <td class="meta-value">{{ $paymentMethod === 'MoMo' ? 'Cổng Ví MoMo' : 'COD (Tiền mặt khi nhận hàng)' }}</td>
                        </tr>
                        @if($order->ghn_order_code)
                        <tr>
                            <td class="meta-label">Mã vận đơn GHN:</td>
                            <td class="meta-value" style="color:#E65100; font-family:monospace; font-size:14px;">{{ $order->ghn_order_code }}</td>
                        </tr>
                        @endif
                        <tr>
                            <td class="meta-label">Người nhận &amp; SĐT:</td>
                            <td class="meta-value">{{ $order->name }} · {{ $order->phone }}</td>
                        </tr>
                        <tr>
                            <td class="meta-label">Địa chỉ giao:</td>
                            <td class="meta-value">{{ $order->address }}</td>
                        </tr>
                    </table>
                </div>

                <!-- Danh sách sản phẩm -->
                <table class="items-table">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th style="text-align:center; width:50px;">SL</th>
                            <th style="text-align:right; width:120px;">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td>
                                <b>{{ $item->product->name ?? 'Sản phẩm' }}</b>
                                @if(!empty($item->product->material))
                                    <br><span style="font-size:11.5px; color:#8A8078;">{{ $item->product->material }}</span>
                                @endif
                            </td>
                            <td style="text-align:center;">x{{ $item->quantity }}</td>
                            <td style="text-align:right; font-weight:600;">{{ number_format($item->price * $item->quantity, 0, ',', '.') }} đ</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- Bảng tổng tiền -->
                <div class="pricing-box">
                    <div class="pricing-row">
                        <span>Tiền hàng:</span>
                        <span>{{ number_format($order->total_price - ($order->ghn_total_fee ?? 0), 0, ',', '.') }} đ</span>
                    </div>
                    <div class="pricing-row">
                        <span>Cước vận chuyển GHN:</span>
                        <span>{{ number_format($order->ghn_total_fee ?? 0, 0, ',', '.') }} đ</span>
                    </div>
                    <div class="pricing-row total">
                        <span>Tổng thanh toán:</span>
                        <span>{{ number_format($order->total_price, 0, ',', '.') }} đ</span>
                    </div>
                </div>

                <!-- Nút theo dõi đơn hàng -->
                <a href="{{ route('user.orders.show', $order->id) }}" class="btn-cta">
                    Theo Dõi Trạng Thái Đơn Hàng
                </a>

                <p style="font-size:12.5px; color:#8A8078; text-align:center; margin:0;">
                    Nếu Quý khách có bất kỳ thắc mắc nào, vui lòng liên hệ Hotline <b>1900 6868</b> để được hỗ trợ 24/7.
                </p>
            </div>

            <!-- Footer -->
            <div class="email-footer">
                <b>Theia &amp; Co. Luxury Jewelry</b><br>
                100% Vàng chuẩn tuổi · Kim Cương Kiểm Định GIA / PNJ<br>
                Hotline: 1900 6868 · Email: contact@theia.vn
            </div>
        </div>
    </div>
</body>
</html>
