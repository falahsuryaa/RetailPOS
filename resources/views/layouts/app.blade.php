<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>RetailPOS — @yield('title')</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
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
            --warning: #f59e0b;
            --danger: #ef4444;
        }

        body { background: var(--bg); color: var(--text); margin: 0; }

        .sidebar {
            background: var(--surface);
            border-right: 1px solid var(--border);
            width: 260px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 10px;
            color: var(--muted);
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
            text-decoration: none;
        }

        .nav-link:hover, .nav-link.active {
            background: var(--surface2);
            color: var(--text);
        }

        .nav-link.active {
            border-left: 3px solid var(--accent);
            color: var(--accent2);
        }

        .nav-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            background: var(--surface2);
        }

        .nav-link.active .nav-icon {
            background: rgba(99,102,241,0.15);
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 20px;
        }

        .badge {
            font-size: 11px;
            padding: 2px 8px;
            border-radius: 20px;
            font-weight: 600;
        }

        .badge-accent { background: rgba(99,102,241,0.15); color: var(--accent2); }
        .badge-success { background: rgba(34,197,94,0.15); color: var(--success); }
        .badge-warning { background: rgba(245,158,11,0.15); color: var(--warning); }
        .badge-danger { background: rgba(239,68,68,0.15); color: var(--danger); }

        .btn {
            padding: 9px 18px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }

        .btn-primary { background: var(--accent); color: white; }
        .btn-primary:hover { background: #4f46e5; transform: translateY(-1px); }

        .btn-ghost {
            background: var(--surface2);
            color: var(--text);
            border: 1px solid var(--border);
        }

        .btn-ghost:hover { border-color: var(--accent); color: var(--accent2); }

        .header {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 14px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        input, select, textarea {
            background: var(--surface2) !important;
            border: 1px solid var(--border) !important;
            color: var(--text) !important;
            border-radius: 10px !important;
            padding: 9px 14px !important;
            font-size: 14px !important;
            outline: none !important;
            width: 100%;
        }

        input:focus, select:focus {
            border-color: var(--accent) !important;
            box-shadow: 0 0 0 3px rgba(99,102,241,0.15) !important;
        }

        table { width: 100%; border-collapse: collapse; }
        thead th {
            background: var(--surface2);
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 10px 16px;
            text-align: left;
        }
        tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background 0.15s;
        }
        tbody tr:hover { background: var(--surface2); }
        tbody td { padding: 12px 16px; font-size: 14px; }

        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--bg); }
        ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 10px; }
    </style>
</head>
<body>

<div style="display:flex; height:100vh; overflow:hidden;">

    {{-- SIDEBAR --}}
    <aside class="sidebar">
        {{-- Logo --}}
        <div style="padding: 20px; border-bottom: 1px solid var(--border);">
            <div class="font-display" style="font-size:20px; font-weight:700; color:var(--text);">
                <span style="color:var(--accent);">Retail</span>POS
            </div>
            <div style="font-size:11px; color:var(--muted); margin-top:2px;">Sistem Kasir & Manajemen Toko</div>
        </div>

        {{-- Nav --}}
        <nav style="flex:1; padding:16px 12px; display:flex; flex-direction:column; gap:4px; overflow-y:auto;">

            <div style="font-size:10px; color:var(--muted); font-weight:700; letter-spacing:0.08em; padding: 8px 14px 4px; text-transform:uppercase;">Menu Utama</div>

            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="nav-icon">📊</span> Dashboard
            </a>

            <a href="{{ route('transactions.create') }}" class="nav-link {{ request()->routeIs('transactions.create') ? 'active' : '' }}">
                <span class="nav-icon">🧾</span> Kasir
            </a>

            <a href="{{ route('transactions.index') }}" class="nav-link {{ request()->routeIs('transactions.index') ? 'active' : '' }}">
                <span class="nav-icon">📋</span> Riwayat Transaksi
            </a>

            <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <span class="nav-icon">📈</span> Laporan
            </a>

            <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                <span class="nav-icon">📦</span> Produk
            </a>

            <a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                <span class="nav-icon">🗂️</span> Kategori
            </a>

            <a href="{{ route('stock.index') }}" class="nav-link {{ request()->routeIs('stock.*') ? 'active' : '' }}">
                <span class="nav-icon">🏪</span> Stok & Gudang
            </a>

            @role('superadmin|manager')
            <div style="font-size:10px; color:var(--muted); font-weight:700; letter-spacing:0.08em; padding: 16px 14px 4px; text-transform:uppercase;">Manajemen</div>

            <a href="{{ route('purchase-orders.index') }}" class="nav-link {{ request()->routeIs('purchase-orders.*') ? 'active' : '' }}">
                <span class="nav-icon">🛒</span> Purchase Order
            </a>

            <a href="{{ route('suppliers.index') }}" class="nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                <span class="nav-icon">🚚</span> Supplier
            </a>
            @endrole

            @role('superadmin')
            <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <span class="nav-icon">👥</span> Manajemen User
            </a>
            @endrole

        </nav>

        {{-- User Info --}}
        <div style="padding:16px 12px; border-top:1px solid var(--border);">
            <div style="display:flex; align-items:center; gap:10px; padding:10px; background:var(--surface2); border-radius:12px;">
                <div style="width:36px; height:36px; border-radius:10px; background:rgba(99,102,241,0.2); display:flex; align-items:center; justify-content:center; font-size:16px;">
                    👤
                </div>
                <div style="flex:1; min-width:0;">
                    <div style="font-size:13px; font-weight:600; color:var(--text); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                        {{ auth()->user()->name }}
                    </div>
                    <span class="badge badge-accent">{{ auth()->user()->getRoleNames()->first() }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" style="background:none; border:none; cursor:pointer; color:var(--muted); font-size:16px; padding:0;" title="Logout">🚪</button>
                </form>
            </div>
        </div>
    </aside>

    {{-- MAIN --}}
    <div style="flex:1; display:flex; flex-direction:column; overflow:hidden;">

        {{-- Header --}}
        <div class="header">
            <div>
                <h1 class="font-display" style="font-size:18px; font-weight:700; color:var(--text); margin:0;">@yield('title')</h1>
                @hasSection('subtitle')
                <p style="font-size:13px; color:var(--muted); margin:2px 0 0 0;">@yield('subtitle')</p>
                @endif
            </div>
            <div style="display:flex; align-items:center; gap:10px;">
                @yield('header-actions')
                <div style="font-size:13px; color:var(--muted); border-left:1px solid var(--border); padding-left:10px; margin-left:5px;">
                    {{ now()->format('d M Y') }}
                </div>
            </div>
        </div>

        {{-- Content --}}
        <main style="flex:1; overflow-y:auto; padding:24px; background:var(--bg);">
            @if(session('success'))
                <div style="background:rgba(34,197,94,0.1); border:1px solid rgba(34,197,94,0.3); color:var(--success); padding:12px 16px; border-radius:10px; margin-bottom:20px; font-size:14px;">
                    ✅ {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div style="background:rgba(239,68,68,0.1); border:1px solid rgba(239,68,68,0.3); color:var(--danger); padding:12px 16px; border-radius:10px; margin-bottom:20px; font-size:14px;">
                    ❌ {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

</body>
</html>