<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard E-Perpustakaan Kampus</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 40px; }
        .box { max-width: 700px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .badge { padding: 4px 10px; border-radius: 12px; color: white; font-size: 12px; font-weight: bold; text-transform: uppercase; }
        .bg-pustakawan { background: #8e44ad; }
        .bg-anggota { background: #27ae60; }
        .menu-box { margin-top: 20px; padding: 15px; background: #f8f9fa; border: 1px solid #ddd; border-radius: 6px; }
        .menu-box h4 { margin-bottom: 12px; color: #2c3e50; }
        .btn { display: inline-block; padding: 9px 14px; background: #2c3e50; color: white; text-decoration: none; border-radius: 5px; margin: 4px 6px 4px 0; font-size: 14px; }
        .btn-api  { background: #27ae60; }
        .btn-bengkel { background: #e67e22; }
        .btn-logout { background: #e74c3c; color: white; border: none; padding: 9px 16px; border-radius: 5px; cursor: pointer; font-weight: bold; margin-top: 20px; }
    </style>
</head>
<body>
<div class="box">
    <h2>Selamat Datang di E-Perpustakaan, {{ Auth::user()->name }}!</h2>
    <p>
        Email Akun: <b>{{ Auth::user()->email }}</b><br>
        Role Akses:
        @if (Auth::user()->role === 'pustakawan')
            <span class="badge bg-pustakawan">Pustakawan</span>
        @else
            <span class="badge bg-anggota">Anggota</span>
        @endif
    </p>

    <div class="menu-box">
        <h4>Menu Layanan E-Perpustakaan (P14):</h4>
        <a href="{{ url('/perpus/kelola-buku') }}" class="btn">Kelola Koleksi Buku (Khusus Pustakawan)</a>
        <a href="{{ url('/perpus/pinjam-buku') }}" class="btn">Peminjaman Buku (Khusus Anggota)</a>
    </div>

    <div class="menu-box">
        <h4>Menu Lainnya:</h4>
        <a href="{{ url('/perpus/katalog-api') }}" class="btn btn-api">📚 Katalog API Buku (P15)</a>
        <a href="{{ url('/laporan') }}" class="btn" style="background:#8e44ad">📊 Laporan Buku (P17)</a>
        <a href="{{ url('/bengkel') }}" class="btn btn-bengkel">🔧 Bengkel QA (P16)</a>
    </div>

    <form method="POST" action="{{ url('/perpus/logout') }}">
        @csrf
        <button type="submit" class="btn-logout">Logout</button>
    </form>
</div>
</body>
</html>
