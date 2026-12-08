<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'E-Perpustakaan Kampus')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary:   #6366f1;
            --primary-d: #4f46e5;
            --secondary: #f1f5f9;
            --success:   #10b981;
            --warning:   #f59e0b;
            --danger:    #ef4444;
            --dark:      #0f172a;
            --text:      #334155;
            --muted:     #94a3b8;
            --border:    #e2e8f0;
            --white:     #ffffff;
            --sidebar-w: 240px;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #f8fafc; color: var(--text); min-height: 100vh; }

        /* ── Sidebar ─────────────────────────────────── */
        .sidebar {
            position: fixed; top: 0; left: 0; height: 100vh; width: var(--sidebar-w);
            background: var(--dark); display: flex; flex-direction: column;
            z-index: 100; overflow: hidden;
        }
        .sidebar-brand {
            padding: 24px 20px 20px;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }
        .sidebar-brand .logo {
            display: flex; align-items: center; gap: 10px;
            text-decoration: none;
        }
        .sidebar-brand .logo-icon {
            width: 36px; height: 36px; background: var(--primary);
            border-radius: 10px; display: flex; align-items: center; justify-content: center;
            font-size: 18px;
        }
        .sidebar-brand .logo-text { color: #fff; font-weight: 700; font-size: 15px; line-height: 1.2; }
        .sidebar-brand .logo-sub  { color: var(--muted); font-size: 11px; font-weight: 400; }

        .sidebar-user {
            padding: 16px 20px; border-bottom: 1px solid rgba(255,255,255,.08);
        }
        .sidebar-user .u-name  { color: #fff; font-weight: 600; font-size: 13px; }
        .sidebar-user .u-role  {
            display: inline-block; margin-top: 4px; padding: 2px 10px;
            border-radius: 20px; font-size: 10px; font-weight: 600; text-transform: uppercase; letter-spacing: .5px;
        }
        .role-pustakawan { background: rgba(99,102,241,.25); color: #a5b4fc; }
        .role-anggota    { background: rgba(16,185,129,.25); color: #6ee7b7; }

        .sidebar-nav { flex: 1; padding: 12px 10px; overflow-y: auto; }
        .nav-section { margin-bottom: 6px; }
        .nav-section-title {
            padding: 8px 10px 4px; font-size: 10px; font-weight: 600;
            text-transform: uppercase; letter-spacing: .8px; color: var(--muted);
        }
        .nav-link {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 12px; border-radius: 8px; text-decoration: none;
            color: #94a3b8; font-size: 13px; font-weight: 500;
            transition: background .15s, color .15s; margin-bottom: 2px;
        }
        .nav-link:hover, .nav-link.active { background: rgba(99,102,241,.18); color: #c7d2fe; }
        .nav-link .nav-icon { font-size: 16px; width: 20px; text-align: center; }

        .sidebar-footer { padding: 14px 10px; border-top: 1px solid rgba(255,255,255,.08); }
        .btn-logout-side {
            display: flex; align-items: center; gap: 10px; width: 100%;
            padding: 9px 12px; border-radius: 8px; background: none;
            border: none; color: #f87171; font-size: 13px; font-weight: 500;
            cursor: pointer; transition: background .15s;
        }
        .btn-logout-side:hover { background: rgba(239,68,68,.15); }

        /* ── Main Content ────────────────────────────── */
        .main { margin-left: var(--sidebar-w); min-height: 100vh; }
        .topbar {
            background: var(--white); border-bottom: 1px solid var(--border);
            padding: 0 28px; height: 60px; display: flex; align-items: center;
            justify-content: space-between; position: sticky; top: 0; z-index: 50;
        }
        .topbar-title { font-size: 16px; font-weight: 700; color: var(--dark); }
        .topbar-breadcrumb { font-size: 12px; color: var(--muted); margin-top: 2px; }
        .topbar-right { display: flex; align-items: center; gap: 12px; }
        .topbar-avatar {
            width: 34px; height: 34px; border-radius: 50%; background: var(--primary);
            display: flex; align-items: center; justify-content: center;
            color: white; font-weight: 700; font-size: 13px;
        }

        .content { padding: 28px; }

        /* ── Cards ───────────────────────────────────── */
        .card {
            background: var(--white); border-radius: 14px;
            border: 1px solid var(--border); overflow: hidden;
        }
        .card-header {
            padding: 18px 22px; border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
        }
        .card-header h3 { font-size: 15px; font-weight: 700; color: var(--dark); }
        .card-body { padding: 22px; }

        /* ── Stats ───────────────────────────────────── */
        .stats-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 16px; margin-bottom: 24px; }
        .stat-card {
            background: var(--white); border-radius: 14px; padding: 20px;
            border: 1px solid var(--border); display: flex; align-items: center; gap: 16px;
        }
        .stat-icon {
            width: 48px; height: 48px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center; font-size: 22px;
            flex-shrink: 0;
        }
        .stat-info .num { font-size: 26px; font-weight: 800; color: var(--dark); line-height: 1; }
        .stat-info .lbl { font-size: 12px; color: var(--muted); margin-top: 3px; }
        .si-purple { background: #ede9fe; }
        .si-green  { background: #d1fae5; }
        .si-blue   { background: #dbeafe; }
        .si-orange { background: #ffedd5; }
        .si-red    { background: #fee2e2; }

        /* ── Table ───────────────────────────────────── */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        thead th {
            padding: 11px 14px; text-align: left; font-size: 11px; font-weight: 600;
            text-transform: uppercase; letter-spacing: .5px; color: var(--muted);
            background: #f8fafc; border-bottom: 1px solid var(--border);
        }
        tbody td { padding: 13px 14px; border-bottom: 1px solid var(--border); vertical-align: middle; }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background: #f8fafc; }

        /* ── Badges ──────────────────────────────────── */
        .badge {
            display: inline-flex; align-items: center; padding: 3px 10px;
            border-radius: 20px; font-size: 11px; font-weight: 600;
        }
        .badge-green  { background: #d1fae5; color: #065f46; }
        .badge-orange { background: #ffedd5; color: #9a3412; }
        .badge-red    { background: #fee2e2; color: #991b1b; }
        .badge-blue   { background: #dbeafe; color: #1e40af; }
        .badge-purple { background: #ede9fe; color: #5b21b6; }

        /* ── Buttons ─────────────────────────────────── */
        .btn {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 600;
            text-decoration: none; border: none; cursor: pointer; transition: all .15s;
        }
        .btn-primary { background: var(--primary); color: white; }
        .btn-primary:hover { background: var(--primary-d); }
        .btn-success { background: var(--success); color: white; }
        .btn-success:hover { background: #059669; }
        .btn-warning { background: var(--warning); color: white; }
        .btn-warning:hover { background: #d97706; }
        .btn-danger  { background: var(--danger);  color: white; }
        .btn-danger:hover  { background: #dc2626; }
        .btn-ghost {
            background: transparent; color: var(--text);
            border: 1px solid var(--border);
        }
        .btn-ghost:hover { background: var(--secondary); }
        .btn-sm { padding: 5px 11px; font-size: 12px; }

        /* ── Form ────────────────────────────────────── */
        .form-group { margin-bottom: 16px; }
        .form-label { display: block; font-size: 12px; font-weight: 600; color: var(--text); margin-bottom: 6px; }
        .form-control {
            width: 100%; padding: 9px 13px; border: 1.5px solid var(--border);
            border-radius: 8px; font-size: 13px; font-family: inherit;
            transition: border .2s, box-shadow .2s; background: var(--white); color: var(--text);
        }
        .form-control:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(99,102,241,.12); }
        .form-select { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 12px center; padding-right: 36px; }

        /* ── Alert ───────────────────────────────────── */
        .alert { padding: 12px 16px; border-radius: 10px; font-size: 13px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-danger  { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .alert-info    { background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }

        /* ── Empty state ─────────────────────────────── */
        .empty-state { text-align: center; padding: 50px 20px; color: var(--muted); }
        .empty-state .icon { font-size: 48px; margin-bottom: 12px; }
        .empty-state p { font-size: 14px; }

        /* ── Print ───────────────────────────────────── */
        @media print {
            .sidebar, .topbar, .no-print { display: none !important; }
            .main { margin-left: 0; }
            .content { padding: 0; }
            .card { border: none; box-shadow: none; }
        }
    </style>
    @stack('styles')
</head>
<body>

@auth
<div class="sidebar">
    <div class="sidebar-brand">
        <a href="{{ url('/perpus/dashboard') }}" class="logo">
            <div class="logo-icon">📚</div>
            <div>
                <div class="logo-text">E-Perpustakaan</div>
                <div class="logo-sub">Kampus Teknik Informatika</div>
            </div>
        </a>
    </div>

    <div class="sidebar-user">
        <div class="u-name">{{ Auth::user()->name }}</div>
        <span class="u-role {{ Auth::user()->role === 'pustakawan' ? 'role-pustakawan' : 'role-anggota' }}">
            {{ Auth::user()->role === 'pustakawan' ? '👑 Pustakawan' : '🎓 Anggota' }}
        </span>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section">
            <div class="nav-section-title">Menu Utama</div>
            <a href="{{ url('/perpus/dashboard') }}" class="nav-link {{ request()->is('perpus/dashboard') ? 'active' : '' }}">
                <span class="nav-icon">🏠</span> Dashboard
            </a>
        </div>

        @if(Auth::user()->role === 'pustakawan')
        <div class="nav-section">
            <div class="nav-section-title">Manajemen Buku</div>
            <a href="{{ url('/perpus/kelola-buku') }}" class="nav-link {{ request()->is('perpus/kelola-buku') ? 'active' : '' }}">
                <span class="nav-icon">📖</span> Kelola Koleksi
            </a>
            <a href="{{ url('/perpus/katalog-api') }}" class="nav-link {{ request()->is('perpus/katalog-api') ? 'active' : '' }}">
                <span class="nav-icon">🔗</span> Katalog API
            </a>
        </div>
        <div class="nav-section">
            <div class="nav-section-title">Laporan</div>
            <a href="{{ url('/perpus/laporan') }}" class="nav-link {{ request()->is('perpus/laporan*') ? 'active' : '' }}">
                <span class="nav-icon">📊</span> Laporan & Export
            </a>
        </div>
        @endif

        @if(Auth::user()->role === 'anggota')
        <div class="nav-section">
            <div class="nav-section-title">Layanan</div>
            <a href="{{ url('/perpus/pinjam-buku') }}" class="nav-link {{ request()->is('perpus/pinjam-buku') ? 'active' : '' }}">
                <span class="nav-icon">📗</span> Pinjam Buku
            </a>
        </div>
        @endif
    </nav>

    <div class="sidebar-footer">
        <form method="POST" action="{{ url('/perpus/logout') }}">
            @csrf
            <button type="submit" class="btn-logout-side">
                <span>🚪</span> Logout
            </button>
        </form>
    </div>
</div>

<div class="main">
    <div class="topbar">
        <div>
            <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
            <div class="topbar-breadcrumb">@yield('breadcrumb', 'E-Perpustakaan Kampus')</div>
        </div>
        <div class="topbar-right">
            <div class="topbar-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
        </div>
    </div>
    <div class="content">
        @if(session('sukses'))
            <div class="alert alert-success">✅ {{ session('sukses') }}</div>
        @endif
        @yield('content')
    </div>
</div>

@else
    @yield('content')
@endauth

@stack('scripts')
</body>
</html>
