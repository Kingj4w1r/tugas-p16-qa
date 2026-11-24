<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku RESTful API - E-Perpustakaan Kampus</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 40px; }
        .card {
            max-width: 900px; margin: auto; background: white;
            padding: 28px; border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .header-row {
            display: flex; justify-content: space-between; align-items: center;
            border-bottom: 2px solid #eee; padding-bottom: 14px; margin-bottom: 20px;
        }
        h2 { color: #2c3e50; font-size: 20px; }
        .badge-api { background: #27ae60; color: white; padding: 6px 14px; border-radius: 12px; font-size: 12px; font-weight: bold; }
        .badge-api.error { background: #e74c3c; }
        .nav-links { margin-bottom: 16px; font-size: 13px; }
        .nav-links a { color: #3498db; text-decoration: none; margin-right: 14px; }
        .nav-links a:hover { text-decoration: underline; }

        /* Alert */
        .alert { display: none; padding: 11px 16px; border-radius: 6px; font-size: 13px; margin-bottom: 16px; }
        .alert-sukses { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error  { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

        /* Form */
        .form-section { background: #f8f9fa; border: 1px solid #dde; border-radius: 7px; padding: 18px; margin-bottom: 20px; }
        .form-section h4 { margin-bottom: 12px; color: #34495e; font-size: 15px; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .form-grid input {
            padding: 9px 12px; border: 1px solid #ccc; border-radius: 5px;
            font-size: 13px; width: 100%;
        }
        .form-grid input:focus { outline: none; border-color: #3498db; }
        .form-actions { margin-top: 12px; display: flex; gap: 10px; align-items: center; }
        .btn-simpan {
            background: #3498db; color: white; border: none;
            padding: 10px 20px; border-radius: 5px; font-weight: bold;
            cursor: pointer; font-size: 13px;
        }
        .btn-simpan:hover { background: #2980b9; }
        .btn-reset {
            background: #95a5a6; color: white; border: none;
            padding: 10px 16px; border-radius: 5px; cursor: pointer; font-size: 13px;
        }

        /* Table */
        .tabel-judul { font-size: 15px; font-weight: bold; color: #2c3e50; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        thead th { background: #2c3e50; color: white; text-align: left; padding: 11px 12px; }
        tbody td { padding: 10px 12px; border-bottom: 1px solid #eee; vertical-align: middle; }
        tbody tr:hover { background: #f9f9f9; }
        .stok-badge {
            display: inline-block; padding: 2px 10px; border-radius: 10px;
            font-size: 11px; font-weight: bold;
        }
        .stok-ada   { background: #d4edda; color: #155724; }
        .stok-habis { background: #f8d7da; color: #721c24; }
        .btn-hapus {
            background: #e74c3c; color: white; border: none;
            padding: 5px 12px; border-radius: 4px; font-size: 12px;
            font-weight: bold; cursor: pointer;
        }
        .btn-hapus:hover { background: #c0392b; }
        .empty-row td { text-align: center; color: #999; padding: 20px; font-style: italic; }
        .loading td  { text-align: center; color: #3498db; padding: 20px; }

        /* Footer nav */
        .footer-nav { margin-top: 24px; padding-top: 16px; border-top: 1px solid #eee; font-size: 13px; }
        .footer-nav a { color: #3498db; text-decoration: none; margin-right: 16px; }
    </style>
</head>
<body>
<div class="card">

    <!-- Header -->
    <div class="header-row">
        <div>
            <h2>📚 Katalog Buku E-Perpustakaan</h2>
            <small style="color:#888">Konsumen RESTful API — GET/POST/DELETE /api/buku</small>
        </div>
        <span class="badge-api" id="indikatorApi">⚡ API STATUS: MEMUAT...</span>
    </div>

    <!-- Navigasi ke halaman lain -->
    <div class="nav-links">
        <a href="{{ url('/') }}">🏠 Home</a>
        <a href="{{ url('/perpus/login') }}">🔐 Login Perpustakaan (P14)</a>
        <a href="{{ url('/bengkel') }}">🔧 Bengkel QA (P16)</a>
        <a href="{{ url('/api/buku') }}" target="_blank">🔗 Buka Endpoint JSON /api/buku</a>
    </div>

    <!-- Alert -->
    <div id="kotakPesan" class="alert"></div>

    <!-- Form Tambah Buku (POST /api/buku) -->
    <div class="form-section">
        <h4>➕ Tambah Buku Baru ke Katalog API</h4>
        <form id="formTambahBuku">
            <div class="form-grid">
                <input type="text" id="kode_buku" placeholder="Kode Buku (mis: BK-001)" required>
                <input type="text" id="judul_buku" placeholder="Judul Buku" required>
                <input type="text" id="penulis" placeholder="Nama Penulis" required>
                <input type="number" id="stok" placeholder="Stok (minimal 0)" min="0" required>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-simpan">+ Simpan ke API (POST)</button>
                <button type="button" class="btn-reset" onclick="document.getElementById('formTambahBuku').reset()">Reset</button>
            </div>
        </form>
    </div>

    <!-- Tabel Data Buku dari GET /api/buku -->
    <div class="tabel-judul">📋 Daftar Koleksi Buku (dari GET /api/buku)</div>
    <table>
        <thead>
            <tr>
                <th style="width:50px">#</th>
                <th>Kode Buku</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th style="width:80px">Stok</th>
                <th style="width:120px">Aksi API</th>
            </tr>
        </thead>
        <tbody id="tabelBuku">
            <tr class="loading"><td colspan="6">⏳ Memuat data dari /api/buku...</td></tr>
        </tbody>
    </table>

    <!-- Footer navigasi -->
    <div class="footer-nav">
        <a href="{{ url('/perpus/login') }}">← Kembali ke Login Perpustakaan</a>
        <a href="{{ url('/bengkel') }}">← Halaman Bengkel QA</a>
    </div>

</div>

<script>
    const API_URL = '/api/buku';

    function tampilkanPesan(teks, sukses = true) {
        const box = document.getElementById('kotakPesan');
        box.style.display = 'block';
        box.className = 'alert ' + (sukses ? 'alert-sukses' : 'alert-error');
        box.innerText = (sukses ? '✓ ' : '✗ ') + teks;
        setTimeout(() => { box.style.display = 'none'; }, 4000);
    }

    // 1. Konsumsi GET /api/buku — tampilkan semua buku di tabel
    async function muatDataBuku() {
        try {
            const res = await fetch(API_URL, { headers: { 'Accept': 'application/json' } });
            const json = await res.json();

            const indikator = document.getElementById('indikatorApi');
            if (res.ok) {
                indikator.textContent = '✅ API STATUS: 200 OK';
                indikator.className = 'badge-api';
            } else {
                indikator.textContent = '❌ API ERROR';
                indikator.className = 'badge-api error';
            }

            const tbody = document.getElementById('tabelBuku');
            tbody.innerHTML = '';

            if (!json.data || json.data.length === 0) {
                tbody.innerHTML = '<tr class="empty-row"><td colspan="6">Belum ada buku di katalog. Tambahkan buku lewat form di atas!</td></tr>';
                return;
            }

            json.data.forEach((buku, index) => {
                const stokClass = buku.stok > 0 ? 'stok-ada' : 'stok-habis';
                const stokLabel = buku.stok > 0 ? buku.stok + ' Tersedia' : 'Habis';
                tbody.innerHTML += `
                    <tr>
                        <td>${index + 1}</td>
                        <td><code>${buku.kode_buku}</code></td>
                        <td><strong>${buku.judul_buku}</strong></td>
                        <td>${buku.penulis}</td>
                        <td><span class="stok-badge ${stokClass}">${stokLabel}</span></td>
                        <td>
                            <button class="btn-hapus" onclick="hapusBuku(${buku.id}, '${buku.judul_buku}')">
                                🗑 Hapus
                            </button>
                        </td>
                    </tr>
                `;
            });
        } catch (err) {
            document.getElementById('indikatorApi').textContent = '❌ API TIDAK TERHUBUNG';
            document.getElementById('indikatorApi').className = 'badge-api error';
            document.getElementById('tabelBuku').innerHTML =
                '<tr class="empty-row"><td colspan="6">Gagal terhubung ke API. Pastikan server berjalan.</td></tr>';
        }
    }

    // 2. Konsumsi POST /api/buku — simpan buku baru
    document.getElementById('formTambahBuku').addEventListener('submit', async function(e) {
        e.preventDefault();

        const payload = {
            kode_buku:  document.getElementById('kode_buku').value.trim(),
            judul_buku: document.getElementById('judul_buku').value.trim(),
            penulis:    document.getElementById('penulis').value.trim(),
            stok:       parseInt(document.getElementById('stok').value),
        };

        const res = await fetch(API_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept':       'application/json',
            },
            body: JSON.stringify(payload),
        });

        const json = await res.json();

        if (res.status === 201) {
            tampilkanPesan(json.pesan, true);
            this.reset();
            muatDataBuku();
        } else {
            let pesanError = json.pesan;
            if (json.errors) {
                const errorList = Object.values(json.errors).flat().join(' | ');
                pesanError += ' → ' + errorList;
            }
            tampilkanPesan(pesanError, false);
        }
    });

    // 3. Konsumsi DELETE /api/buku/{id} — hapus buku
    async function hapusBuku(id, judul) {
        if (!confirm(`Hapus buku "${judul}" dari katalog?\nAksi ini tidak bisa dibatalkan.`)) return;

        const res = await fetch(`${API_URL}/${id}`, {
            method: 'DELETE',
            headers: { 'Accept': 'application/json' },
        });

        const json = await res.json();
        tampilkanPesan(json.pesan, res.ok);
        muatDataBuku();
    }

    // Muat data saat halaman pertama kali dibuka
    muatDataBuku();
</script>
</body>
</html>
