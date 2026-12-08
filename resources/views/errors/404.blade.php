<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>404 — Halaman Tidak Ditemukan</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg,#0f172a,#1e1b4b); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .card { background: white; border-radius: 20px; padding: 48px 40px; text-align: center; max-width: 480px; width: 90%; box-shadow: 0 25px 60px rgba(0,0,0,.4); }
        .num { font-size: 90px; font-weight: 800; background: linear-gradient(135deg,#6366f1,#8b5cf6); -webkit-background-clip: text; -webkit-text-fill-color: transparent; line-height: 1; }
        h2  { font-size: 20px; font-weight: 700; color: #0f172a; margin: 12px 0 8px; }
        .msg { background: #fff1f2; color: #991b1b; border: 1px solid #fecaca; border-radius: 10px; padding: 12px 16px; font-size: 13px; margin: 16px 0 24px; text-align: left; }
        .btn { display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; background: #6366f1; color: white; text-decoration: none; border-radius: 10px; font-weight: 600; font-size: 14px; }
        .btn:hover { background: #4f46e5; }
    </style>
</head>
<body>
<div class="card">
    <div class="num">404</div>
    <h2>Halaman Tidak Ditemukan</h2>
    <p style="color:#94a3b8;font-size:13px">Halaman atau data yang kamu cari tidak tersedia.</p>
    @if($exception->getMessage())
        <div class="msg">⚠️ {{ $exception->getMessage() }}</div>
    @endif
    <div style="display:flex;gap:10px;justify-content:center;margin-top:8px">
        <a href="{{ url('/perpus/dashboard') }}" class="btn">🏠 Dashboard Perpustakaan</a>
        <a href="{{ url('/bengkel') }}" class="btn" style="background:#0f172a">🔧 Bengkel</a>
    </div>
</div>
</body>
</html>
