<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard E-Perpustakaan Kampus</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 40px; }
        .box { max-width: 700px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h2 { color: #2c3e50; margin-bottom: 6px; }
        .info { font-size: 14px; color: #555; margin-bottom: 4px; }
        .badge { padding: 4px 12px; border-radius: 12px; color: white; font-size: 12px; font-weight: bold; text-transform: uppercase; }
        .bg-pustakawan { background: #8e44ad; }
        .bg-anggota    { background: #27ae60; }

        .menu-box { margin-top: 20px; padding: 16px 18px; background: #f8f9fa; border: 1px solid #ddd; border-radius: 8px; }
        .menu-box h4 { margin-bottom: 12px; color: #2c3e50; font-size: 14px; border-bottom: 1px solid #eee; padding-bottom: 8px; }

        .btn { display: inline-block; padding: 9px 16px; color: white; text-decoration: none; border-radius: 6px; margin: 4px 6px 4px 0; font-size: 13px; font-weight: bold; }
        .btn-kelola   { background: #8e44ad; }
        .btn-pinjam   { background: #27ae60; }
        .btn-katalog  { background: #2980b9; }
        .btn-laporan  { background: #e67e22; }
        .btn-logout   { background: #e74c3c; color: white; border: none; padding: 9px 16px; border-radius: 6px; cursor: pointer; font-weight: bold; margin-top: 20px; font-size: 13px; }

        .akses-ditolak { color: #aaa; font-size: 13px; font-style: italic; padding: 8px 0; }
    </style>
</head>
<body>
<div class="box">
    <h2>Selamat Datang, {{ Auth::user()->name }}!</h2>
    <p class="info">Email: <b>{{ Auth::user()->email }}</b></p>
    <p class="info">
        Role:
        @if (Auth::user()->role === 'pustakawan')
            <span class="badge bg-pustakawan">👑 Pustakawan</span>
        @else
            <span class="badge bg-anggota">🎓 Anggota</span>
        @endif
    </p>

    {{-- ── Menu Pustakawan ── --}}
    @if (Auth::user()->role === 'pustakawan')
    <div class="menu-box">
        <h4>📋 Menu Pustakawan</h4>
        <a href="{{ url('/perpus/kelola-buku') }}" class="btn btn-kelola">📚 Kelola Koleksi Buku</a>
        <a href="{{ url('/perpus/katalog-api') }}" class="btn btn-katalog">🔗 Katalog API Buku</a>
        <a href="{{ url('/perpus/laporan') }}"     class="btn btn-laporan">📊 Laporan & Export PDF/Excel</a>
    </div>
    @endif

    {{-- ── Menu Anggota ── --}}
    @if (Auth::user()->role === 'anggota')
    <div class="menu-box">
        <h4>📖 Menu Anggota</h4>
        <a href="{{ url('/perpus/pinjam-buku') }}" class="btn btn-pinjam">📗 Peminjaman Buku</a>
    </div>
    @endif

    <form method="POST" action="{{ url('/perpus/logout') }}">
        @csrf
        <button type="submit" class="btn-logout">🚪 Logout</button>
    </form>
</div>
</body>
</html>
