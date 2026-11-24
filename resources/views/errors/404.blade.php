<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>404 - Data Servis Tidak Ditemukan</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; text-align: center; padding-top: 80px; color: #333; }
        .card { max-width: 500px; margin: auto; background: white; padding: 35px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); border-top: 5px solid #e74c3c; }
        h1 { font-size: 64px; margin: 0; color: #e74c3c; }
        .detail { background: #fdf2e9; color: #d35400; padding: 10px; border-radius: 6px; font-weight: bold; margin: 15px 0; }
        .btn { display: inline-block; margin-top: 15px; padding: 10px 20px; background: #2c3e50; color: white; text-decoration: none; border-radius: 6px; }
    </style>
</head>
<body>
<div class="card">
    <h1>404</h1>
    <h3>Data Transaksi / Kode Servis Tidak Ditemukan</h3>
    @if ($exception->getMessage())
        <div class="detail">{{ $exception->getMessage() }}</div>
    @else
        <p>Halaman yang Anda cari tidak tersedia di sistem bengkel.</p>
    @endif
    <a href="{{ url('/bengkel') }}" class="btn">&laquo; Kembali ke Sistem Bengkel</a>
</div>
</body>
</html>