<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman Buku — E-Perpustakaan Kampus</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 36px; }
        .topbar { max-width: 900px; margin: 0 auto 20px; display: flex; justify-content: space-between; align-items: center; }
        .topbar-left h2 { color: #2c3e50; font-size: 20px; }
        .topbar-left small { color: #888; font-size: 13px; }
        .badge-role { background: #27ae60; color: white; padding: 5px 12px; border-radius: 12px; font-size: 12px; font-weight: bold; }
        .nav-links { font-size: 13px; max-width: 900px; margin: 0 auto 16px; }
        .nav-links a { color: #3498db; text-decoration: none; margin-right: 14px; }
        .nav-links a:hover { text-decoration: underline; }
        .alert { padding: 11px 16px; border-radius: 6px; font-size: 13px; max-width: 900px; margin: 0 auto 16px; display: none; }
        .alert-sukses { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error  { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .card { max-width: 900px; margin: auto; background: white; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.07); padding: 24px; }
    </style>
    <style>
        .stats-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-bottom: 24px; }
        .stat-box { background: #f8f9fa; border-radius: 8px; padding: 14px 16px; border-left: 4px solid #27ae60; }
        .stat-box .label { font-size: 11px; color: #888; text-transform: uppercase; letter-spacing: .4px; margin-bottom: 4px; }
        .stat-box .value { font-size: 24px; font-weight: bold; color: #2c3e50; }
        .search-row { display: flex; gap: 10px; margin-bottom: 20px; }
        .search-row input { flex: 1; padding: 9px 12px; border: 1px solid #ccc; border-radius: 5px; font-size: 13px; }
        .search-row input:focus { outline: none; border-color: #27ae60; }
        #gridBuku { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 16px; }
        .buku-card { border: 1px solid #e0e0e0; border-radius: 8px; padding: 16px; transition: box-shadow .2s, transform .15s; }
        .buku-card:hover { box-shadow: 0 6px 16px rgba(0,0,0,0.1); transform: translateY(-2px); }
        .buku-card .kode { font-size: 11px; color: #aaa; margin-bottom: 6px; font-family: monospace; }
        .buku-card .judul { font-size: 14px; font-weight: bold; color: #2c3e50; margin-bottom: 4px; line-height: 1.3; }
        .buku-card .penulis { font-size: 12px; color: #777; margin-bottom: 10px; }
        .stok-badge { display: inline-block; padding: 2px 10px; border-radius: 10px; font-size: 11px; font-weight: bold; margin-bottom: 10px; }
        .stok-ada   { background: #d4edda; color: #155724; }
        .stok-habis { background: #f8d7da; color: #721c24; }
        .btn-pinjam { width: 100%; padding: 8px; background: #27ae60; color: white; border: none; border-radius: 5px; font-size: 12px; font-weight: bold; cursor: pointer; transition: background .2s; }
        .btn-pinjam:hover:not(:disabled) { background: #219150; }
        .btn-pinjam:disabled { background: #bdc3c7; cursor: not-allowed; }
        .riwayat-section { margin-top: 28px; border-top: 2px solid #eee; padding-top: 20px; }
        .riwayat-section h3 { color: #2c3e50; font-size: 15px; margin-bottom: 14px; }
        .riwayat-item { display: flex; justify-content: space-between; align-items: center; padding: 9px 12px; background: #f8f9fa; border-radius: 6px; margin-bottom: 8px; font-size: 13px; }
        .riwayat-item .riwayat-judul { font-weight: bold; color: #2c3e50; }
        .riwayat-item .riwayat-waktu { font-size: 11px; color: #aaa; }
        .riwayat-kosong { color: #aaa; font-style: italic; font-size: 13px; }
        .btn-kembalikan { background: #e74c3c; color: white; border: none; padding: 4px 10px; border-radius: 4px; font-size: 11px; cursor: pointer; }
        .loading-grid { text-align: center; color: #27ae60; padding: 30px; grid-column: 1/-1; }
    </style>
</head>
<body>

<div class="topbar">
    <div class="topbar-left">
        <h2>📖 Peminjaman Buku</h2>
        <small>Halo, {{ Auth::user()->name }} — pilih buku yang ingin kamu pinjam</small>
    </div>
    <span class="badge-role">🎓 ANGGOTA</span>
</div>

<div class="nav-links">
    <a href="{{ url('/perpus/dashboard') }}">← Dashboard</a>
    <a href="{{ url('/perpus/katalog-api') }}">📡 Katalog API (P15)</a>
    <a href="{{ url('/bengkel') }}">🔧 Bengkel QA (P16)</a>
</div>

<div id="kotakPesan" class="alert"></div>

<div class="card">
    <!-- Statistik -->
    <div class="stats-row">
        <div class="stat-box">
            <div class="label">Total Koleksi</div>
            <div class="value" id="statTotal">—</div>
        </div>
        <div class="stat-box" style="border-color:#3498db">
            <div class="label">Tersedia</div>
            <div class="value" id="statTersedia" style="color:#3498db">—</div>
        </div>
        <div class="stat-box" style="border-color:#e74c3c">
            <div class="label">Dipinjam Saya</div>
            <div class="value" id="statPinjam" style="color:#e74c3c">0</div>
        </div>
    </div>

    <!-- Search -->
    <div class="search-row">
        <input type="text" id="searchInput" placeholder="🔍 Cari judul buku atau nama penulis..." oninput="filterBuku()">
    </div>

    <!-- Grid kartu buku -->
    <div id="gridBuku">
        <div class="loading-grid">⏳ Memuat katalog dari API…</div>
    </div>

    <!-- Riwayat pinjam (sesi) -->
    <div class="riwayat-section">
        <h3>📋 Riwayat Peminjaman Sesi Ini</h3>
        <div id="listRiwayat"><p class="riwayat-kosong">Belum ada buku yang dipinjam di sesi ini.</p></div>
    </div>
</div>

<script>
    const API = '/api/buku';
    let semuaBuku = [];
    let riwayat   = [];

    function tampilkanPesan(teks, sukses = true) {
        const box = document.getElementById('kotakPesan');
        box.style.display = 'block';
        box.className = 'alert ' + (sukses ? 'alert-sukses' : 'alert-error');
        box.innerText = (sukses ? '✓ ' : '✗ ') + teks;
        setTimeout(() => box.style.display = 'none', 4000);
    }

    async function muatKatalog() {
        const res  = await fetch(API, { headers: { 'Accept': 'application/json' } });
        const json = await res.json();
        semuaBuku  = json.data || [];

        const tersedia = semuaBuku.filter(b => b.stok > 0).length;
        document.getElementById('statTotal').textContent    = semuaBuku.length;
        document.getElementById('statTersedia').textContent = tersedia;

        renderGrid(semuaBuku);
    }

    function renderGrid(daftar) {
        const grid = document.getElementById('gridBuku');
        if (daftar.length === 0) {
            grid.innerHTML = '<div class="loading-grid" style="color:#aaa">Tidak ada buku yang cocok dengan pencarian.</div>';
            return;
        }
        grid.innerHTML = daftar.map(b => {
            const dipinjam  = riwayat.some(r => r.id === b.id);
            const stokClass = b.stok > 0 ? 'stok-ada' : 'stok-habis';
            const stokLabel = b.stok > 0 ? b.stok + ' Tersedia' : 'Stok Habis';
            const disabled  = (b.stok <= 0 || dipinjam) ? 'disabled' : '';
            const btnLabel  = dipinjam ? '✅ Sudah Dipinjam' : (b.stok > 0 ? '📚 Pinjam Buku' : '❌ Tidak Tersedia');
            return `
                <div class="buku-card">
                    <div class="kode">${b.kode_buku}</div>
                    <div class="judul">${b.judul_buku}</div>
                    <div class="penulis">✍ ${b.penulis}</div>
                    <span class="stok-badge ${stokClass}">${stokLabel}</span><br>
                    <button class="btn-pinjam" onclick="pinjamBuku(${b.id},'${b.judul_buku.replace(/'/g,"\\'")}','${b.kode_buku}')" ${disabled}>${btnLabel}</button>
                </div>`;
        }).join('');
    }

    function filterBuku() {
        const kata = document.getElementById('searchInput').value.toLowerCase();
        const hasil = semuaBuku.filter(b =>
            b.judul_buku.toLowerCase().includes(kata) ||
            b.penulis.toLowerCase().includes(kata) ||
            b.kode_buku.toLowerCase().includes(kata)
        );
        renderGrid(hasil);
    }

    function pinjamBuku(id, judul, kode) {
        if (riwayat.some(r => r.id === id)) {
            tampilkanPesan('Kamu sudah meminjam buku ini di sesi ini.', false);
            return;
        }
        const waktu = new Date().toLocaleTimeString('id-ID');
        riwayat.push({ id, judul, kode, waktu });
        document.getElementById('statPinjam').textContent = riwayat.length;
        tampilkanPesan(`Berhasil meminjam "${judul}"! Silakan ambil di meja perpustakaan.`, true);
        renderGrid(semuaBuku);
        renderRiwayat();
    }

    function kembalikanBuku(id) {
        riwayat = riwayat.filter(r => r.id !== id);
        document.getElementById('statPinjam').textContent = riwayat.length;
        tampilkanPesan('Buku berhasil dikembalikan dari daftar pinjam.', true);
        renderGrid(semuaBuku);
        renderRiwayat();
    }

    function renderRiwayat() {
        const el = document.getElementById('listRiwayat');
        if (riwayat.length === 0) {
            el.innerHTML = '<p class="riwayat-kosong">Belum ada buku yang dipinjam di sesi ini.</p>';
            return;
        }
        el.innerHTML = riwayat.map(r => `
            <div class="riwayat-item">
                <div>
                    <div class="riwayat-judul">${r.judul}</div>
                    <div class="riwayat-waktu">Kode: ${r.kode} &nbsp;|&nbsp; Waktu pinjam: ${r.waktu}</div>
                </div>
                <button class="btn-kembalikan" onclick="kembalikanBuku(${r.id})">Kembalikan</button>
            </div>`).join('');
    }

    muatKatalog();
</script>
</body>
</html>
