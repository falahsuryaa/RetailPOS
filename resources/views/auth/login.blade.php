
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RetailPOS — Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; margin: 0; padding: 0; box-sizing: border-box; }
        .font-display { font-family: 'Space Grotesk', sans-serif; }

        :root {
            --bg: #0f1117;
            --surface: #1a1d27;
            --surface2: #222636;
            --border: #2e3248;
            --accent: #6366f1;
            --accent2: #818cf8;
            --text: #e2e8f0;
            --muted: #64748b;
            --success: #22c55e;
            --danger: #ef4444;
        }

        body {
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        /* Background effect */
        body::before {
            content: '';
            position: fixed;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(ellipse at 60% 40%, rgba(99,102,241,0.12) 0%, transparent 60%),
                        radial-gradient(ellipse at 20% 80%, rgba(129,140,248,0.08) 0%, transparent 50%);
            pointer-events: none;
        }

        .login-wrapper {
            display: flex;
            width: 900px;
            min-height: 520px;
            border-radius: 24px;
            overflow: hidden;
            border: 1px solid var(--border);
            box-shadow: 0 32px 80px rgba(0,0,0,0.5);
            position: relative;
            z-index: 1;
        }

        /* Left Panel */
        .left-panel {
            flex: 1;
            background: linear-gradient(135deg, #1a1d27 0%, #1e2035 50%, #1a1d27 100%);
            padding: 48px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .left-panel::before {
            content: '';
            position: absolute;
            top: -100px;
            right: -100px;
            width: 350px;
            height: 350px;
            background: radial-gradient(circle, rgba(99,102,241,0.2) 0%, transparent 70%);
            pointer-events: none;
        }

        .left-panel::after {
            content: '';
            position: absolute;
            bottom: -80px;
            left: -80px;
            width: 280px;
            height: 280px;
            background: radial-gradient(circle, rgba(129,140,248,0.1) 0%, transparent 70%);
            pointer-events: none;
        }

        .brand {
            position: relative;
            z-index: 1;
        }

        .brand-logo {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .brand-logo span { color: var(--accent); }

        .brand-tagline {
            font-size: 13px;
            color: var(--muted);
        }

        .features {
            position: relative;
            z-index: 1;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .feature-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: rgba(99,102,241,0.15);
            border: 1px solid rgba(99,102,241,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .feature-text {
            font-size: 14px;
            color: var(--muted);
        }

        .feature-text strong {
            color: var(--text);
            display: block;
            font-size: 13px;
            margin-bottom: 2px;
        }

        .bottom-tag {
            position: relative;
            z-index: 1;
            font-size: 12px;
            color: var(--muted);
        }

        /* Right Panel */
        .right-panel {
            width: 380px;
            background: var(--surface);
            padding: 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            border-left: 1px solid var(--border);
        }

        .login-title {
            font-size: 24px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 6px;
        }

        .login-subtitle {
            font-size: 14px;
            color: var(--muted);
            margin-bottom: 32px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-label {
            font-size: 13px;
            color: var(--muted);
            font-weight: 500;
            display: block;
            margin-bottom: 8px;
        }

        .form-input {
            width: 100%;
            background: var(--surface2);
            border: 1px solid var(--border);
            color: var(--text);
            border-radius: 10px;
            padding: 11px 14px;
            font-size: 14px;
            outline: none;
            transition: all 0.2s;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .form-input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(99,102,241,0.15);
        }

        .form-input::placeholder { color: var(--muted); }

        .remember-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 24px;
        }

        .remember-row input[type="checkbox"] {
            width: 16px !important;
            height: 16px !important;
            padding: 0 !important;
            border-radius: 4px !important;
            accent-color: var(--accent);
        }

        .remember-row label {
            font-size: 13px;
            color: var(--muted);
        }

        .btn-login {
            width: 100%;
            background: var(--accent);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .btn-login:hover {
            background: #4f46e5;
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(99,102,241,0.3);
        }

        .error-msg {
            background: rgba(239,68,68,0.1);
            border: 1px solid rgba(239,68,68,0.3);
            color: var(--danger);
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 16px;
        }
    </style>
</head>
<body>

<div class="login-wrapper">

    {{-- Left Panel --}}
    <div class="left-panel">
        <div class="brand">
            <div class="brand-logo font-display"><span>Retail</span>POS</div>
            <div class="brand-tagline">Sistem Kasir & Manajemen Toko Modern</div>
        </div>

        <div class="features">
            <div class="feature-item">
                <div class="feature-icon">🧾</div>
                <div class="feature-text">
                    <strong>Kasir Cepat & Mudah</strong>
                    Scan barcode, proses transaksi dalam hitungan detik
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon">📦</div>
                <div class="feature-text">
                    <strong>Manajemen Stok Real-time</strong>
                    Pantau stok gudang & notifikasi stok menipis
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon">📈</div>
                <div class="feature-text">
                    <strong>Laporan & Analitik</strong>
                    Grafik penjualan, produk terlaris, rekap harian
                </div>
            </div>
           
        </div>

        <div class="bottom-tag">
            © {{ date('Y') }} RetailPOS — Built with Laravel
        </div>
    </div>

    {{-- Right Panel --}}
    <div class="right-panel">
        <div class="login-title font-display">Selamat Datang 👋</div>
        <div class="login-subtitle">Masuk ke akun RetailPOS kamu</div>

        {{-- Error --}}
        @if($errors->any())
        <div class="error-msg">
            ❌ {{ $errors->first() }}
        </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-input" placeholder="admin@retailpos.com" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-input" placeholder="••••••••" required>
            </div>

            <div class="remember-row">
                <input type="checkbox" name="remember" id="remember">
                <label for="remember">Ingat saya</label>
            </div>

            <button type="submit" class="btn-login">
                🔐 Masuk Sekarang
            </button>
        </form>
    </div>

</div>

</body>
</html>