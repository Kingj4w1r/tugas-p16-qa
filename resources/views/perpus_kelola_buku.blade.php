@extends('layouts.app')
@section('title', 'Kelola Koleksi Buku')
@section('page-title', 'Kelola Koleksi Buku')
@section('breadcrumb', 'Manajemen › Kelola Buku')

@section('content')
<div style="display:grid;grid-template-columns:340px 1fr;gap:20px;align-items:start;">

    {{-- ── Form Tambah / Edit ── --}}
    <div class="card">
        <div class="card-header">
            <h3 id="form-title">➕ Tambah Buku Baru</h3>
        </div>
        <div class="card-body">
            <div id="alert-box" style="display:none" class="alert"></div>
            <p id="mode-label" style="font-size:12px;color:#94a3b8;margin-bottom:16px;">Mode: Tambah buku baru ke katalog</p>
            <form id="form-buku">
                <input type="hidden" id="edit-id">
                <div class="form-group">
                    <label class="form-label">Kode Buku</label>
                    <input type="text" id="kode_buku" class="form-control" placeholder="Contoh: BK-011" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Judul Buku</label>
                    <input type="text" id="judul_buku" class="form-control" placeholder="Judul lengkap buku" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Penulis</label>
                    <input type="text" id="penulis" class="form-control" placeholder="Nama penulis" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Stok</label>
                    <input type="number" id="stok" class="form-control" placeholder="Jumlah eksemplar" min="0" required>
                </div>
                <div style="display:flex;gap:8px;">
                    <button type="submit" id="btn-submit" class="btn btn-primary" style="flex:1;justify-content:center;">💾 Simpan</button>
                    <button type="button" id="btn-batal" class="btn btn-ghost" onclick="resetForm()" style="display:none">✖</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ── Tabel Data ── --}}
    <div class="card">
        <div class="card-header">
            <h3>📋 Daftar Koleksi Buku</h3>
            <span id="badge-jumlah" class="badge badge-purple">Memuat…</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th style="width:40px">#</th>
                        <th>Kode</th>
                        <th>Judul Buku</th>
                        <th>Penulis</th>
                        <th style="width:70px;text-align:center">Stok</th>
                        <th style="width:90px;text-align:center">Status</th>
                        <th style="width:110px;text-align:center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tabel-body">
                    <tr><td colspan="7" style="text-align:center;padding:30px;color:#94a3b8">⏳ Memuat data…</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
const API = '/api/buku';

function showAlert(msg, success=true) {
    const el = document.getElementById('alert-box');
    el.style.display = 'flex';
    el.className = 'alert ' + (success ? 'alert-success' : 'alert-danger');
    el.innerHTML = (success ? '✅ ' : '❌ ') + msg;
    setTimeout(() => el.style.display='none', 4000);
}

async function loadBuku() {
    const res  = await fetch(API, { headers:{'Accept':'application/json'} });
    const json = await res.json();
    const tbody = document.getElementById('tabel-body');
    document.getElementById('badge-jumlah').textContent = (json.jumlah_data ?? 0) + ' Buku';
    if (!json.data?.length) {
        tbody.innerHTML = `<tr><td colspan="7"><div class="empty-state"><div class="icon">📭</div><p>Belum ada buku. Tambahkan lewat form di kiri.</p></div></td></tr>`;
        return;
    }
    tbody.innerHTML = json.data.map((b,i) => {
        const stokClass = b.stok > 5 ? 'badge-green' : b.stok > 0 ? 'badge-orange' : 'badge-red';
        const stokLabel = b.stok > 5 ? 'Banyak' : b.stok > 0 ? 'Terbatas' : 'Habis';
        return `<tr>
            <td style="color:#94a3b8">${i+1}</td>
            <td><code style="background:#f1f5f9;padding:2px 7px;border-radius:5px;font-size:12px">${b.kode_buku}</code></td>
            <td><strong style="color:#0f172a">${b.judul_buku}</strong></td>
            <td style="color:#64748b">${b.penulis}</td>
            <td style="text-align:center;font-weight:700;color:#0f172a">${b.stok}</td>
            <td style="text-align:center"><span class="badge ${stokClass}">${stokLabel}</span></td>
            <td style="text-align:center">
                <div style="display:flex;gap:6px;justify-content:center">
                    <button class="btn btn-warning btn-sm" onclick="startEdit(${b.id},'${b.kode_buku}','${b.judul_buku.replace(/'/g,"\\'")}','${b.penulis.replace(/'/g,"\\'")}',${b.stok})">✏</button>
                    <button class="btn btn-danger btn-sm" onclick="deleteBuku(${b.id},'${b.judul_buku.replace(/'/g,"\\'")}')">🗑</button>
                </div>
            </td>
        </tr>`;
    }).join('');
}

document.getElementById('form-buku').addEventListener('submit', async function(e) {
    e.preventDefault();
    const id = document.getElementById('edit-id').value;
    const payload = {
        kode_buku:  document.getElementById('kode_buku').value.trim(),
        judul_buku: document.getElementById('judul_buku').value.trim(),
        penulis:    document.getElementById('penulis').value.trim(),
        stok:       parseInt(document.getElementById('stok').value),
    };
    const res  = await fetch(id ? `${API}/${id}` : API, {
        method:  id ? 'PUT' : 'POST',
        headers: {'Content-Type':'application/json','Accept':'application/json'},
        body:    JSON.stringify(payload),
    });
    const json = await res.json();
    if (res.ok) { showAlert(json.pesan, true); resetForm(); loadBuku(); }
    else {
        const err = json.errors ? Object.values(json.errors).flat().join(' | ') : '';
        showAlert(json.pesan + (err ? ' → '+err : ''), false);
    }
});

function startEdit(id, kode, judul, penulis, stok) {
    document.getElementById('edit-id').value     = id;
    document.getElementById('kode_buku').value   = kode;
    document.getElementById('judul_buku').value  = judul;
    document.getElementById('penulis').value     = penulis;
    document.getElementById('stok').value        = stok;
    document.getElementById('form-title').textContent  = '✏️ Edit Data Buku';
    document.getElementById('mode-label').textContent  = 'Mode: Edit ID #'+id;
    document.getElementById('btn-submit').textContent  = '💾 Perbarui';
    document.getElementById('btn-batal').style.display = 'inline-flex';
    window.scrollTo({top:0,behavior:'smooth'});
}

function resetForm() {
    document.getElementById('form-buku').reset();
    document.getElementById('edit-id').value           = '';
    document.getElementById('form-title').textContent  = '➕ Tambah Buku Baru';
    document.getElementById('mode-label').textContent  = 'Mode: Tambah buku baru ke katalog';
    document.getElementById('btn-submit').textContent  = '💾 Simpan';
    document.getElementById('btn-batal').style.display = 'none';
}

async function deleteBuku(id, judul) {
    if (!confirm(`Hapus buku "${judul}"?\nAksi ini tidak bisa dibatalkan.`)) return;
    const res  = await fetch(`${API}/${id}`, {method:'DELETE',headers:{'Accept':'application/json'}});
    const json = await res.json();
    showAlert(json.pesan, res.ok);
    loadBuku();
}

loadBuku();
</script>
@endpush
@endsection
