<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Koleksi Buku — E-Perpustakaan Kampus</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 36px; }

        .topbar {
            max-width: 980px; margin: 0 auto 20px;
            display: flex; justify-content: space-between; align-items: center;
        }
        .topbar-left h2 { color: #2c3e50; font-size: 20px; }
        .topbar-left small { color: #888; font-size: 13px; }
        .badge-role { background: #8e44ad; color: white; padding: 5px 12px; border-radius: 12px; font-size: 12px; font-weight: bold; }

        .nav-links { font-size: 13px; max-width: 980px; margin: 0 auto 16px; }
        .nav-links a { color: #3498db; text-decoration: none; margin-right: 14px; }
        .nav-links a:hover { text-decoration: underline; }

        .alert { padding: 11px 16px; border-radius: 6px; font-size: 13px; margin: 0 auto 16px; max-width: 980px; display: none; }
        .alert-sukses { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error  { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

        .layout { max-width: 980px; margin: auto; display: grid; grid-template-columns: 320px 1fr; gap: 20px; align-items: start; }

        /* ---- Kartu Form ---- */
        .card-form { background: white; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.07); padding: 22px; }
        .card-form h3 { color: #2c3e50; font-size: 15px; margin-bottom: 16px; padding-bottom: 10px; border-bottom: 2px solid #eee; }
        .field-group { margin-bottom: 12px; }
        .field-group label { display: block; font-size: 12px; font-weight: bold; color: #555; margin-bottom: 4px; text-transform: uppercase; letter-spacing: .4px; }
        .field-group input {
            width: 100%; padding: 9px 11px; border: 1px solid #ccc; border-radius: 5px;
            font-size: 13px; transition: border .2s;
        }
        .field-group input:focus { outline: none; border-color: #8e44ad; }
        .btn-simpan {
            width: 100%; padding: 10px; background: #8e44ad; color: white;
            border: none; border-radius: 5px; font-weight: bold; font-size: 14px;
            cursor: pointer; margin-top: 4px;
        }
        .btn-simpan:hover { background: #732d91; }
        .btn-batal {
            width: 100%; padding: 9px; background: #95a5a6; color: white;
            border: none; border-radius: 5px; font-size: 13px; cursor: pointer; margin-top: 6px;
        }
        #modeLabel { font-size: 12px; color: #888; margin-bottom: 10px; display: block; }

        /* ---- Kartu Tabel ---- */
        .card-table { background: white; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.07); padding: 22px; }
        .card-table-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; }
        .card-table-header h3 { color: #2c3e50; font-size: 15px; }
        .badge-jumlah { background: #8e44ad; color: white; padding: 3px 10px; border-radius: 10px; font-size: 12px; font-weight: bold; }

        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        thead th { background: #2c3e50; color: white; padding: 10px 12px; text-align: left; }
        tbody td { padding: 10px 12px; border-bottom: 1px solid #eee; vertical-align: middle; }
        tbody tr:hover { background: #fdf6ff; }

        .stok-badge { display: inline-block; padding: 2px 10px; border-radius: 10px; font-size: 11px; font-weight: bold; }
        .stok-ada   { background: #d4edda; color: #155724; }
        .stok-habis { background: #f8d7da; color: #721c24; }

        .aksi-buttons { display: flex; gap: 6px; }
        .btn-edit {
            background: #f39c12; color: white; border: none;
            padding: 5px 11px; border-radius: 4px; font-size: 12px; font-weight: bold; cursor: pointer;
        }
        .btn-edit:hover { background: #e08e0b; }
        .btn-hapus {
            background: #e74c3c; color: white; border: none;
            padding: 5px 11px; border-radius: 4px; font-size: 12px; font-weight: bold; cursor: pointer;
        }
        .btn-hapus:hover { background: #c0392b; }

        .empty-row td { text-align: center; color: #aaa; padding: 24px; font-style: italic; }
        .loading td  { text-align: center; color: #8e44ad; padding: 24px; }
    </style>
</head>
<body>

<!-- Topbar -->
<div class="topbar">
    <div class="topbar-left">
        <h2>📚 Kelola Koleksi Buku</h2>
        <small>Selamat datang, {{ Auth::user()->name }} — akses penuh manajemen katalog</small>
    </div>
    <span class="badge-role">👑 PUSTAKAWAN</span>
</div>

<!-- Navigasi -->
<div class="nav-links">
    <a href="{{ url('/perpus/dashboard') }}">← Dashboard</a>
    <a href="{{ url('/perpus/katalog-api') }}">📡 Katalog API (P15)</a>
    <a href="{{ url('/bengkel') }}">🔧 Bengkel QA (P16)</a>
    <a href="{{ url('/api/buku') }}" target="_blank">🔗 Lihat JSON /api/buku</a>
</div>

<!-- Alert -->
<div id="kotakPesan" class="alert"></div>

<!-- Layout dua kolom -->
<div class="layout">

    <!-- Kolom kiri: Form tambah / edit -->
    <div class="card-form">
        <h3 id="judulForm">➕ Tambah Buku Baru</h3>
        <span id="modeLabel">Mode: Tambah — isi form lalu klik Simpan</span>
        <form id="formBuku">
            <input type="hidden" id="editId" value="">
            <div class="field-group">
                <label>Kode Buku</label>
                <input type="text" id="kode_buku" placeholder="Contoh: BK-001" required>
            </div>
            <div class="field-group">
                <label>Judul Buku</label>
                <input type="text" id="judul_buku" placeholder="Judul lengkap buku" required>
            </div>
            <div class="field-group">
                <label>Penulis</label>
                <input type="text" id="penulis" placeholder="Nama penulis" required>
            </div>
            <div class="field-group">
                <label>Stok</label>
                <input type="number" id="stok" placeholder="Jumlah stok (min 0)" min="0" required>
            </div>
            <button type="submit" class="btn-simpan" id="btnSimpan">💾 Simpan Buku</button>
            <button type="button" class="btn-batal" id="btnBatal" onclick="resetForm()" style="display:none">✖ Batal Edit</button>
        </form>
    </div>

    <!-- Kolom kanan: Tabel buku -->
    <div class="card-table">
        <div class="card-table-header">
            <h3>📋 Daftar Koleksi Buku</h3>
            <span class="badge-jumlah" id="badgeJumlah">Memuat…</span>
        </div>
        <table>
            <thead>
                <tr>
                    <th style="width:40px">#</th>
                    <th>Kode</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th style="width:90px">Stok</th>
                    <th style="width:130px">Aksi</th>
                </tr>
            </thead>
            <tbody id="tabelBuku">
                <tr class="loading"><td colspan="6">⏳ Memuat data dari API…</td></tr>
            </tbody>
        </table>
    </div>

</div>

<script>
    const API = '/api/buku';

    function tampilkanPesan(teks, sukses = true) {
        const box = document.getElementById('kotakPesan');
        box.style.display = 'block';
        box.className = 'alert ' + (sukses ? 'alert-sukses' : 'alert-error');
        box.innerText = (sukses ? '✓ ' : '✗ ') + teks;
        setTimeout(() => box.style.display = 'none', 4000);
    }

    // ── GET semua buku ──────────────────────────────────────────
    async function muatBuku() {
        const res  = await fetch(API, { headers: { 'Accept': 'application/json' } });
        const json = await res.json();
        const tbody = document.getElementById('tabelBuku');
        tbody.innerHTML = '';

        document.getElementById('badgeJumlah').textContent =
            json.jumlah_data !== undefined ? json.jumlah_data + ' Buku' : '0 Buku';

        if (!json.data || json.data.length === 0) {
            tbody.innerHTML = '<tr class="empty-row"><td colspan="6">Belum ada buku. Tambahkan lewat form di kiri.</td></tr>';
            return;
        }

        json.data.forEach((b, i) => {
            const stokClass = b.stok > 0 ? 'stok-ada' : 'stok-habis';
            const stokLabel = b.stok > 0 ? b.stok + ' Eks' : 'Habis';
            tbody.innerHTML += `
                <tr>
                    <td>${i + 1}</td>
                    <td><code>${b.kode_buku}</code></td>
                    <td><strong>${b.judul_buku}</strong></td>
                    <td>${b.penulis}</td>
                    <td><span class="stok-badge ${stokClass}">${stokLabel}</span></td>
                    <td>
                        <div class="aksi-buttons">
                            <button class="btn-edit" onclick="mulaiEdit(${b.id},'${b.kode_buku}','${b.judul_buku.replace(/'/g,"\\'")}','${b.penulis.replace(/'/g,"\\'")}',${b.stok})">✏ Edit</button>
                            <button class="btn-hapus" onclick="hapusBuku(${b.id},'${b.judul_buku.replace(/'/g,"\\'")}')">🗑 Hapus</button>
                        </div>
                    </td>
                </tr>`;
        });
    }

    // ── POST / PUT ──────────────────────────────────────────────
    document.getElementById('formBuku').addEventListener('submit', async function(e) {
        e.preventDefault();
        const id = document.getElementById('editId').value;
        const payload = {
            kode_buku:  document.getElementById('kode_buku').value.trim(),
            judul_buku: document.getElementById('judul_buku').value.trim(),
            penulis:    document.getElementById('penulis').value.trim(),
            stok:       parseInt(document.getElementById('stok').value),
        };

        const url    = id ? `${API}/${id}` : API;
        const method = id ? 'PUT' : 'POST';

        const res  = await fetch(url, {
            method,
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify(payload),
        });
        const json = await res.json();

        if (res.ok) {
            tampilkanPesan(json.pesan, true);
            resetForm();
            muatBuku();
        } else {
            const detail = json.errors ? Object.values(json.errors).flat().join(' | ') : '';
            tampilkanPesan(json.pesan + (detail ? ' → ' + detail : ''), false);
        }
    });

    // ── Isi form untuk edit ─────────────────────────────────────
    function mulaiEdit(id, kode, judul, penulis, stok) {
        document.getElementById('editId').value    = id;
        document.getElementById('kode_buku').value  = kode;
        document.getElementById('judul_buku').value = judul;
        document.getElementById('penulis').value    = penulis;
        document.getElementById('stok').value       = stok;
        document.getElementById('judulForm').textContent  = '✏ Edit Data Buku';
        document.getElementById('modeLabel').textContent  = 'Mode: Edit ID #' + id + ' — ubah data lalu klik Simpan';
        document.getElementById('btnSimpan').textContent  = '💾 Perbarui Buku';
        document.getElementById('btnBatal').style.display = 'block';
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function resetForm() {
        document.getElementById('formBuku').reset();
        document.getElementById('editId').value           = '';
        document.getElementById('judulForm').textContent  = '➕ Tambah Buku Baru';
        document.getElementById('modeLabel').textContent  = 'Mode: Tambah — isi form lalu klik Simpan';
        document.getElementById('btnSimpan').textContent  = '💾 Simpan Buku';
        document.getElementById('btnBatal').style.display = 'none';
    }

    // ── DELETE ──────────────────────────────────────────────────
    async function hapusBuku(id, judul) {
        if (!confirm(`Hapus buku "${judul}" dari katalog?\nAksi ini tidak bisa dibatalkan.`)) return;
        const res  = await fetch(`${API}/${id}`, {
            method: 'DELETE',
            headers: { 'Accept': 'application/json' },
        });
        const json = await res.json();
        tampilkanPesan(json.pesan, res.ok);
        muatBuku();
    }

    muatBuku();
</script>
</body>
</html>
