<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Xác thực tài khoản') · Vàng &amp; Trang Sức</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #1F1B18;
            --charcoal: #141210;
            --gold: #B8892B;
            --gold-hover: #A07420;
            --gold-light: #F4E8CB;
            --gold-border: #D8BD80;
            --cream: #F8F6F1;
            --muted: #787068;
            --line: #EAE4D9;
            --danger: #AE4A3C;
            --success: #3E7958;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #FAF8F5 0%, #EFEAE1 100%);
            color: var(--ink);
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 32px 20px 24px;
        }

        a { text-decoration: none; color: inherit; }

        /* Minimal Header */
        .auth-header {
            text-align: center;
            margin-bottom: 20px;
        }
        .auth-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
        }
        .auth-brand__mark {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--charcoal) 0%, #2E2822 100%);
            border: 2px solid var(--gold);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Fraunces', serif;
            color: var(--gold-light);
            font-size: 19px;
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(184, 137, 43, 0.25);
        }
        .auth-brand__name {
            font-family: 'Fraunces', serif;
            font-size: 22px;
            font-weight: 700;
            color: var(--charcoal);
            line-height: 1.1;
            text-align: left;
        }
        .auth-brand__name span {
            display: block;
            font-family: 'Inter', sans-serif;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1.8px;
            text-transform: uppercase;
            color: var(--gold);
        }

        /* Card Container */
        .auth-card {
            max-width: 460px;
            width: 100%;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 36px 32px;
            box-shadow: 0 12px 36px rgba(0, 0, 0, 0.05);
        }

        .auth-card__title {
            font-family: 'Fraunces', serif;
            font-size: 24px;
            font-weight: 700;
            color: var(--charcoal);
            text-align: center;
            margin-bottom: 6px;
        }
        .auth-card__subtitle {
            font-size: 13px;
            color: var(--muted);
            text-align: center;
            margin-bottom: 24px;
        }

        /* Form elements */
        .form-group {
            margin-bottom: 16px;
        }
        .form-group label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--ink);
            margin-bottom: 6px;
        }
        .form-group input {
            width: 100%;
            padding: 11px 14px;
            border: 1px solid var(--line);
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            background: #FAF8F5;
            transition: all 0.15s ease;
        }
        .form-group input:focus {
            background: #ffffff;
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(184, 137, 43, 0.15);
        }
        .form-error {
            color: var(--danger);
            font-size: 12px;
            margin-top: 4px;
        }

        /* Button */
        .btn-gold {
            width: 100%;
            background: var(--gold);
            color: #ffffff;
            font-size: 14px;
            font-weight: 600;
            padding: 12px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: all 0.15s ease;
            box-shadow: 0 3px 8px rgba(184, 137, 43, 0.25);
            margin-top: 6px;
        }
        .btn-gold:hover {
            background: var(--gold-hover);
        }

        /* Alerts */
        .alert {
            padding: 11px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 18px;
        }
        .alert-success { background: #E9F2EC; color: #2E6041; border: 1px solid #C4E2CF; }
        .alert-danger { background: #F9ECE9; color: #98382B; border: 1px solid #E8C1BB; }

        /* Minimal Footer */
        .auth-footer {
            text-align: center;
            font-size: 12.5px;
            color: var(--muted);
            margin-top: 24px;
        }
        .auth-footer a {
            color: var(--gold);
            font-weight: 600;
        }
        .auth-footer a:hover {
            text-decoration: underline;
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- Minimal Header with Clean Logo & Back Link -->
    <div class="auth-header">
        <a href="{{ route('welcome') }}" class="auth-brand">
            <div class="auth-brand__mark">V</div>
            <div class="auth-brand__name">
                Vàng &amp; Trang Sức
                <span>Thương Hiệu Kim Hoàn</span>
            </div>
        </a>
    </div>

    <!-- Main Card Body -->
    <main>
        @yield('content')
    </main>

    <!-- Minimal Bottom Footer (No heavy columns) -->
    <div class="auth-footer">
        <p style="margin-bottom:6px;">
            <a href="{{ route('welcome') }}">← Quay lại trang chủ cửa hàng</a>
        </p>
        <p style="color:#A0988E; font-size:11.5px;">
            © {{ date('Y') }} Vàng &amp; Trang Sức. Hệ thống quản lý &amp; kinh doanh trực tuyến.
        </p>
    </div>

    @stack('scripts')
</body>
</html>
