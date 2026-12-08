<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Bengkel QA — P16</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --primary:#6366f1; --dark:#0f172a; --border:#e2e8f0; --muted:#94a3b8; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #f8fafc; color: #334155; }
        .topnav {
            background: var(--dark); padding: 0 28px; height: 56px;
            display: flex; align-items: center; justify-content: space-between;
        }
        .topnav .brand { color: white; font-weight: 700; font-size: 15px; display:flex;align-items:center;gap:8px; }
        .topnav .nav-links a { color: #94a3b8; text-decoration: none; font-size: 13px; margin-left: 16px; }
        .topnav .nav-links a:hover { color: white; }
        .page { max-width: 1000px; margin: 32px auto; padding: 0 20px; }
        .page-header { margin-bottom: 24px; }
        .page-header h1 { font-size: 22px; font-weight: 800; color: var(--dark); }
        .page-header p  { font-size: 13px; color: var(--muted); margin-top: 4px; }
        .card { background: white; border-radius: 14px; border: 1px solid var(--border); overflow: hidden; }
        .card-header { padding: 16px 22px; border-bottom: 1px solid var(--border); display:flex;align-items:center;justify-content:space-between; }
        .card-header h3 { font-size: 15px; font-weight: 700; color: var(--dark); }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        thead th { padding: 11px 14px; background: #f8fafc; border-bottom: 1px solid var(--border); font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: .5px; color: var(--muted); text-align: left; }
        tbody td { padding: 14px; border-bottom: 1px solid var(--border); vertical-align: middle; }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background: #f8fafc; }
        .btn { display: inline-flex; align-items: center; gap: 5px; padding: 6px 13px; border-radius: 7px; font-size: 12px; font-weight: 600; text-decoration: none; cursor: pointer; border: none; }
        .btn-green  { background: #d1fae5; color: #065f46; }
        .btn-purple { background: #ede9fe; color: #5b21b6; }
        .btn-red    { background: #fee2e2; color: #991b1b; }
        .badge { display:inline-flex;align-items:center;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600; }
        .badge-blue { background:#dbeafe;color:#1e40af; }
        code { background: #f1f5f9; padding: 2px 7px; border-radius: 5px; font-size: 12px; }
        .rupiah { font-weight: 600; color: var(--dark); }
        .uji-error { margin-top: 20px; padding: 14px 18px; background: #fff7ed; border: 1px solid #fed7aa; border-radius: 10px; font-size: 13px; }
        .uji-error a { color: #ea580c; font-weight: 600; text-decoration: none; }
    </style>
</head>
<body>

<nav class="topnav">
    <div class="brand">🔧 Bengkel QA System</div>
    <div class="nav-links">
        <a href="{{ url('/perpus/dashboard') }}">📚 E-Perpustakaan</a>
        <a href="{{ url('/perpus/login') }}">🔐 Login</a>
    </div>
</nav>

<div class="page">
    <div class="page-header">
        <h1>Sistem Kasir & Quality Assurance Bengkel Servis</h1>
        <p>Pertemuan 16 — Error Handling, Debugging & Automated Testing</p>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>🚗 Daftar Transaksi Servis</h3>
            <span class="badge badge-blue">{{ count($daftar_servis) }} Transaksi</span>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Kode</th><th>Pelanggan</th><th>Kendaraan</th>
                    <th>Biaya Jasa</th><th>Harga Part</th><th>Diskon</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($daftar_servis as $kode => $item)
                <tr>
                    <td><code>{{ $kode }}</code></td>
                    <td><strong style="color:#0f172a">{{ $item['pelanggan'] }}</strong></td>
                    <td style="color:#64748b">{{ $item['kendaraan'] }}</td>
                    <td class="rupiah">Rp {{ number_format($item['biaya_jasa']) }}</td>
                    <td class="rupiah">Rp {{ number_format($item['harga_part']) }}</td>
                    <td class="rupiah" style="{{ $item['diskon'] > ($item['biaya_jasa']+$item['harga_part']) ? 'color:#ef4444' : '' }}">
                        Rp {{ number_format($item['diskon']) }}
                        @if($item['diskon'] > ($item['biaya_jasa']+$item['harga_part']))
                            <span class="badge" style="background:#fee2e2;color:#991b1b;margin-left:4px">⚠ Ekstrem</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:6px">
                            <a href="{{ url('/bengkel/tagihan/'.$kode) }}" class="btn btn-green">📋 Tagihan</a>
                            <a href="{{ url('/bengkel/tagihan/'.$kode.'?debug=1') }}" class="btn btn-purple">🐛 Debug</a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="uji-error">
        🧪 <strong>Uji Error Handling:</strong>
        <a href="{{ url('/bengkel/tagihan/SRV99') }}">Klik untuk menguji kode palsu SRV99 → 404 kustom</a>
    </div>
</div>
</body>
</html>
