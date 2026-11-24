<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rincian Tagihan {{ $kode }}</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; padding: 40px; }
        .card { max-width: 550px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .alert-error { background: #f8d7da; color: #721c24; border-left: 5px solid #dc3545; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .alert-sukses { background: #d4edda; color: #155724; border-left: 5px solid #28a745; padding: 15px; border-radius: 5px; margin-top: 15px; }
        .btn { display: inline-block; margin-top: 20px; padding: 8px 16px; background: #2c3e50; color: white; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
<div class="card">
    <h2>Rincian Tagihan Servis ({{ $kode }})</h2>

    @if ($pesan_error)
        <div class="alert-error">
            <b>Peringatan Sistem:</b><br>
            {{ $pesan_error }}
        </div>
    @endif

    <p><b>Pelanggan:</b> {{ $servis['pelanggan'] }}</p>
    <p><b>Kendaraan:</b> {{ $servis['kendaraan'] }}</p>

    @if (!$pesan_error)
        <div class="alert-sukses">
            <b>Total Tagihan Akhir: Rp {{ number_format($total_bayar) }}</b>
        </div>
    @endif

    <a href="{{ url('/bengkel') }}" class="btn">&laquo; Kembali ke Daftar Servis</a>
</div>
</body>
</html>