<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tagihan {{ $kode }} — Bengkel QA</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #f8fafc; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
        .card { background: white; border-radius: 16px; border: 1px solid #e2e8f0; width: 100%; max-width: 520px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,.08); }
        .card-top { padding: 24px 28px; background: #0f172a; }
        .card-top h2 { color: white; font-size: 17px; font-weight: 700; }
        .card-top p  { color: #94a3b8; font-size: 12px; margin-top: 2px; }
        .card-body { padding: 24px 28px; }
        .row { display: flex; justify-content: space-between; align-items: center; padding: 11px 0; border-bottom: 1px solid #f1f5f9; font-size: 14px; }
        .row:last-child { border-bottom: none; }
        .row .lbl { color: #64748b; }
        .row .val { font-weight: 600; color: #0f172a; }
        .alert-error {
            margin: 0 28px 24px; padding: 14px 16px; background: #fff1f2;
            border: 1px solid #fecaca; border-radius: 10px; font-size: 13px; color: #991b1b;
        }
        .total-box {
            margin: 0 28px 24px; padding: 18px 20px;
            background: linear-gradient(135deg,#6366f1,#8b5cf6);
            border-radius: 12px; display: flex; justify-content: space-between; align-items: center;
        }
        .total-box .lbl { color: rgba(255,255,255,.8); font-size: 13px; }
        .total-box .val { color: white; font-size: 22px; font-weight: 800; }
        .card-footer { padding: 16px 28px; border-top: 1px solid #e2e8f0; display: flex; gap: 10px; }
        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 9px 18px; border-radius: 9px; font-size: 13px; font-weight: 600; text-decoration: none; }
        .btn-dark  { background: #0f172a; color: white; }
        .btn-ghost { background: transparent; border: 1px solid #e2e8f0; color: #334155; }
    </style>
</head>
<body>
<div class="card">
    <div class="card-top">
        <h2>🧾 Rincian Tagihan Servis</h2>
        <p>Kode Transaksi: {{ $kode }}</p>
    </div>

    <div class="card-body">
        <div class="row"><span class="lbl">Pelanggan</span><span class="val">{{ $servis['pelanggan'] }}</span></div>
        <div class="row"><span class="lbl">Kendaraan</span><span class="val">{{ $servis['kendaraan'] }}</span></div>
        <div class="row"><span class="lbl">Biaya Jasa</span><span class="val">Rp {{ number_format($servis['biaya_jasa']) }}</span></div>
        <div class="row"><span class="lbl">Harga Part</span><span class="val">Rp {{ number_format($servis['harga_part']) }}</span></div>
        <div class="row"><span class="lbl">Diskon</span><span class="val" style="color:#ef4444">- Rp {{ number_format($servis['diskon']) }}</span></div>
    </div>

    @if($pesan_error)
        <div class="alert-error">
            ⚠️ <strong>Error Ditangkap (try-catch):</strong><br>
            <span style="margin-top:4px;display:block">{{ $pesan_error }}</span>
        </div>
    @else
        <div class="total-box">
            <div class="lbl">Total Tagihan Akhir</div>
            <div class="val">Rp {{ number_format($total_bayar) }}</div>
        </div>
    @endif

    <div class="card-footer">
        <a href="{{ url('/bengkel') }}" class="btn btn-dark">← Kembali</a>
        <a href="{{ url('/perpus/dashboard') }}" class="btn btn-ghost">📚 Perpustakaan</a>
    </div>
</div>
</body>
</html>
