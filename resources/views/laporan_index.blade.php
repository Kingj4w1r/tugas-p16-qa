<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Katalog Buku — E-Perpustakaan Kampus</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f4f6f9; padding: 30px; color: #333; }
        .container { max-width: 1000px; margin: auto; background: white; padding: 28px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .page-header { border-bottom: 3px solid #2980b9; padding-bottom: 14px; margin-bottom: 20px; display:flex; justify-content:space-between; align-items:center; }
        .page-header h2 { color: #2c3e50; font-size: 20px; }
        .nav-links a { font-size: 12px; color: #3498db; text-decoration: none; margin-left: 12px; }

        .stats-row { display: grid; grid-template-columns: repeat(5,1fr); gap: 12px; margin-bottom: 20px; }
        .stat-box { padding: 14px; border-radius: 8px; text-align: center; }
        .stat-box .num { font-size: 26px; font-weight: bold; }
        .stat-box .lbl { font-size: 11px; margin-top: 2px; text-transform: uppercase; }
        .s-total  { background: #eaf0fb; color: #2980b9; }
        .s-stok   { background: #eafaf1; color: #27ae60; }
        .s-banyak { background: #d4efdf; color: #1e8449; }
        .s-sedikit{ background: #fef9e7; color: #d68910; }
        .s-habis  { background: #fde8e8; color: #c0392b; }

        .toolbar { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:20px; background:#f8f9fa; padding:14px 16px; border-radius:8px; border:1px solid #e9ecef; }
        .toolbar form { display:flex; align-items:center; gap:10px; }
        .toolbar select { padding:8px 12px; border-radius:5px; border:1px solid #ccc; font-size:13px; }
        .toolbar-buttons { display:flex; gap:8px; flex-wrap:wrap; }
        .btn { padding:8px 14px; border-radius:5px; text-decoration:none; color:white; font-size:13px; font-weight:bold; border:none; cursor:pointer; display:inline-block; }
        .btn-filter  { background:#34495e; }
        .btn-preview { background:#e67e22; }
        .btn-pdf     { background:#e74c3c; }
        .btn-excel   { background:#27ae60; }
        .btn-print   { background:#3498db; }

        table { width:100%; border-collapse:collapse; font-size:13px; }
        thead th { background:#2c3e50; color:white; padding:10px 12px; text-align:left; }
        tbody td { padding:10px 12px; border-bottom:1px solid #eee; vertical-align:middle; }
        tbody tr:hover { background:#f9fbff; }

        .badge { display:inline-block; padding:3px 10px; border-radius:10px; font-size:11px; font-weight:bold; color:white; }
        .b-banyak   { background:#1e8449; }
        .b-terbatas { background:#e67e22; }
        .b-habis    { background:#e74c3c; }

        .summary-box { margin-top:20px; padding:15px 18px; background:#eef6ff; border-left:5px solid #2980b9; border-radius:5px; font-size:14px; line-height:2; }
        .empty-row td { text-align:center; color:#aaa; padding:30px; font-style:italic; }

        @media print {
            .no-print { display:none !important; }
            body { background:white; padding:0; }
            .container { box-shadow:none; max-width:100%; padding:0; border-radius:0; }
        }
    </style>
</head>
<body>
<div class="container">

    <div class="page-header">
        <div>
            <h2>📚 Laporan Katalog Buku E-Perpustakaan Kampus</h2>
            <small style="color:#888">Filter: <strong>{{ $status }}</strong> &nbsp;|&nbsp; {{ date('d F Y') }}</small>
        </div>
        <div class="nav-links no-print">
            <a href="{{ url('/perpus/dashboard') }}">🏠 Dashboard</a>
            <a href="{{ url('/perpus/katalog-api') }}">📡 Katalog API</a>
            <a href="{{ url('/perpus/kelola-buku') }}">📖 Kelola Buku</a>
            <a href="{{ url('/bengkel') }}">🔧 Bengkel</a>
        </div>
    </div>

    <!-- Statistik -->
    <div class="stats-row">
        <div class="stat-box s-total">
            <div class="num">{{ $ringkasan['total_judul'] }}</div>
            <div class="lbl">Total Judul</div>
        </div>
        <div class="stat-box s-stok">
            <div class="num">{{ $ringkasan['total_stok'] }}</div>
            <div class="lbl">Total Stok</div>
        </div>
        <div class="stat-box s-banyak">
            <div class="num">{{ $ringkasan['stok_banyak'] }}</div>
            <div class="lbl">Stok Banyak</div>
        </div>
        <div class="stat-box s-sedikit">
            <div class="num">{{ $ringkasan['stok_terbatas'] }}</div>
            <div class="lbl">Stok Terbatas</div>
        </div>
        <div class="stat-box s-habis">
            <div class="num">{{ $ringkasan['habis'] }}</div>
            <div class="lbl">Stok Habis</div>
        </div>
    </div>

    <!-- Toolbar -->
    <div class="toolbar no-print">
        <form method="GET" action="{{ url('/perpus/laporan') }}">
            <label><b>Filter Status Stok:</b></label>
            <select name="status">
                @foreach (['Semua','Stok Banyak','Stok Terbatas','Habis'] as $opt)
                    <option value="{{ $opt }}" {{ $status === $opt ? 'selected' : '' }}>
                        {{ $opt === 'Semua' ? 'Semua Status' : $opt }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-filter">🔍 Terapkan</button>
        </form>
        <div class="toolbar-buttons">
            <a href="{{ url('/perpus/laporan/pdf?status='.$status.'&mode=stream') }}" target="_blank" class="btn btn-preview">👁 Preview PDF</a>
            <a href="{{ url('/perpus/laporan/pdf?status='.$status.'&mode=download') }}" class="btn btn-pdf">⬇ Download PDF</a>
            <a href="{{ url('/perpus/laporan/excel?status='.$status) }}" class="btn btn-excel">📊 Export Excel</a>
            <button onclick="window.print()" class="btn btn-print">🖨 Cetak</button>
        </div>
    </div>

    <!-- Tabel -->
    <table>
        <thead>
            <tr>
                <th style="width:40px">No</th>
                <th style="width:90px">Kode</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th style="width:70px;text-align:center">Stok</th>
                <th style="width:120px">Status Stok</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($buku as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td><code>{{ $item['kode_buku'] }}</code></td>
                <td><strong>{{ $item['judul_buku'] }}</strong></td>
                <td>{{ $item['penulis'] }}</td>
                <td style="text-align:center">{{ $item['stok'] }}</td>
                <td>
                    @php
                        $cls = match($item['status']) {
                            'Stok Banyak'    => 'b-banyak',
                            'Stok Terbatas'  => 'b-terbatas',
                            default          => 'b-habis',
                        };
                    @endphp
                    <span class="badge {{ $cls }}">{{ $item['status'] }}</span>
                </td>
            </tr>
            @empty
            <tr class="empty-row"><td colspan="6">Belum ada data buku. Tambahkan buku melalui <a href="{{ url('/perpus/katalog-api') }}">Katalog API</a>.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary-box">
        <strong>📋 Ringkasan:</strong> &nbsp;
        Total <strong>{{ $ringkasan['total_judul'] }}</strong> judul &nbsp;|&nbsp;
        Stok total <strong>{{ $ringkasan['total_stok'] }}</strong> eks &nbsp;|&nbsp;
        Stok banyak <strong>{{ $ringkasan['stok_banyak'] }}</strong> &nbsp;|&nbsp;
        Stok terbatas <strong>{{ $ringkasan['stok_terbatas'] }}</strong> &nbsp;|&nbsp;
        Habis <strong>{{ $ringkasan['habis'] }}</strong>
    </div>

</div>
</body>
</html>
