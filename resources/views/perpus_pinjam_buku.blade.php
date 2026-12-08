@extends('layouts.app')
@section('title', 'Peminjaman Buku')
@section('page-title', 'Peminjaman Buku')
@section('breadcrumb', 'Layanan › Pinjam Buku')

@section('content')

<div id="alert-box" style="display:none" class="alert"></div>

{{-- Stats row --}}
<div class="stats-grid" style="grid-template-columns:repeat(3,1fr);margin-bottom:24px">
    <div class="stat-card">
        <div class="stat-icon si-purple">📚</div>
        <div class="stat-info"><div class="num" id="stat-total">—</div><div class="lbl">Total Koleksi</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon si-green">✅</div>
        <div class="stat-info"><div class="num" id="stat-tersedia">—</div><div class="lbl">Tersedia</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon si-orange">📋</div>
        <div class="stat-info"><div class="num" id="stat-pinjam" style="color:#f59e0b">0</div><div class="lbl">Dipinjam Sesi Ini</div></div>
    </div>
</div>

{{-- Search --}}
<div class="card" style="margin-bottom:20px">
    <div class="card-body" style="padding:16px 22px">
        <input type="text" id="search-input" class="form-control" placeholder="🔍  Cari judul buku atau nama penulis…" oninput="filterBuku()" style="max-width:420px">
    </div>
</div>

{{-- Grid buku --}}
<div id="grid-buku" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:16px;margin-bottom:28px">
    <div style="grid-column:1/-1;text-align:center;padding:40px;color:#94a3b8">⏳ Memuat katalog…</div>
</div>

{{-- Riwayat --}}
<div class="card">
    <div class="card-header">
        <h3>📋 Riwayat Peminjaman Sesi Ini</h3>
        <span id="badge-riwayat" class="badge badge-blue">0 buku</span>
    </div>
    <div class="card-body" id="riwayat-body">
        <div class="empty-state" style="padding:20px 0">
            <div class="icon" style="font-size:32px">📭</div>
            <p>Belum ada buku yang dipinjam.</p>
        </div>
    </div>
</div>

@push('scripts')
<script>
const API = '/api/buku';
let semuaBuku = [], riwayat = [];

function showAlert(msg, ok=true) {
    const el = document.getElementById('alert-box');
    el.style.display='flex'; el.className='alert '+(ok?'alert-success':'alert-danger');
    el.innerHTML=(ok?'✅ ':'❌ ')+msg;
    setTimeout(()=>el.style.display='none',4000);
}

async function loadKatalog() {
    const res  = await fetch(API,{headers:{'Accept':'application/json'}});
    const json = await res.json();
    semuaBuku  = json.data||[];
    document.getElementById('stat-total').textContent    = semuaBuku.length;
    document.getElementById('stat-tersedia').textContent = semuaBuku.filter(b=>b.stok>0).length;
    renderGrid(semuaBuku);
}

function renderGrid(list) {
    const el = document.getElementById('grid-buku');
    if (!list.length) {
        el.innerHTML='<div style="grid-column:1/-1;text-align:center;padding:40px;color:#94a3b8">Tidak ada buku yang cocok.</div>';
        return;
    }
    el.innerHTML = list.map(b => {
        const dipinjam  = riwayat.some(r=>r.id===b.id);
        const available = b.stok > 0 && !dipinjam;
        const stokBadge = b.stok>0 ? `<span class="badge badge-green">${b.stok} tersedia</span>` : `<span class="badge badge-red">Stok habis</span>`;
        const btnLabel  = dipinjam ? '✅ Dipinjam' : (b.stok>0 ? '📗 Pinjam' : '❌ Habis');
        const btnClass  = dipinjam ? 'btn-primary' : (b.stok>0 ? 'btn-success' : 'btn-ghost');
        return `<div class="card" style="padding:20px;transition:transform .2s,box-shadow .2s" onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 10px 25px rgba(0,0,0,.08)'" onmouseout="this.style.transform='';this.style.boxShadow=''">
            <div style="font-size:11px;color:#94a3b8;margin-bottom:6px;font-family:monospace">${b.kode_buku}</div>
            <div style="font-size:14px;font-weight:700;color:#0f172a;margin-bottom:4px;line-height:1.3">${b.judul_buku}</div>
            <div style="font-size:12px;color:#64748b;margin-bottom:12px">✍ ${b.penulis}</div>
            <div style="margin-bottom:14px">${stokBadge}</div>
            <button class="btn ${btnClass}" style="width:100%;justify-content:center;font-size:12px" onclick="pinjam(${b.id},'${b.judul_buku.replace(/'/g,"\\'")}','${b.kode_buku}')" ${!available?'disabled':''}>${btnLabel}</button>
        </div>`;
    }).join('');
}

function filterBuku() {
    const q = document.getElementById('search-input').value.toLowerCase();
    renderGrid(semuaBuku.filter(b=>b.judul_buku.toLowerCase().includes(q)||b.penulis.toLowerCase().includes(q)||b.kode_buku.toLowerCase().includes(q)));
}

function pinjam(id, judul, kode) {
    if (riwayat.some(r=>r.id===id)) { showAlert('Buku ini sudah ada di daftar pinjam.',false); return; }
    riwayat.push({id,judul,kode,waktu:new Date().toLocaleTimeString('id-ID')});
    document.getElementById('stat-pinjam').textContent = riwayat.length;
    document.getElementById('badge-riwayat').textContent = riwayat.length+' buku';
    showAlert(`Berhasil meminjam "${judul}"!`, true);
    renderGrid(semuaBuku);
    renderRiwayat();
}

function kembalikan(id) {
    riwayat = riwayat.filter(r=>r.id!==id);
    document.getElementById('stat-pinjam').textContent = riwayat.length;
    document.getElementById('badge-riwayat').textContent = riwayat.length+' buku';
    renderGrid(semuaBuku);
    renderRiwayat();
    showAlert('Buku dikembalikan dari daftar pinjam.');
}

function renderRiwayat() {
    const el = document.getElementById('riwayat-body');
    if (!riwayat.length) {
        el.innerHTML='<div class="empty-state" style="padding:20px 0"><div class="icon" style="font-size:32px">📭</div><p>Belum ada buku yang dipinjam.</p></div>';
        return;
    }
    el.innerHTML = riwayat.map(r=>`
        <div style="display:flex;justify-content:space-between;align-items:center;padding:12px 16px;background:#f8fafc;border-radius:10px;margin-bottom:8px">
            <div>
                <div style="font-weight:600;color:#0f172a;font-size:13px">${r.judul}</div>
                <div style="font-size:11px;color:#94a3b8;margin-top:2px">Kode: ${r.kode} &nbsp;|&nbsp; ${r.waktu}</div>
            </div>
            <button class="btn btn-danger btn-sm" onclick="kembalikan(${r.id})">Kembalikan</button>
        </div>`).join('');
}

loadKatalog();
</script>
@endpush
@endsection
