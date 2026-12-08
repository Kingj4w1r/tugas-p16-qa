@extends('layouts.app')
@section('title', 'Katalog API Buku')
@section('page-title', 'Katalog API Buku')
@section('breadcrumb', 'Manajemen › Katalog API (P15 RESTful API)')

@section('content')
<div id="alert-box" style="display:none" class="alert"></div>

{{-- Status API --}}
<div style="display:flex;align-items:center;gap:12px;margin-bottom:20px">
    <span id="api-status" class="badge badge-blue">⚡ Menghubungkan ke API…</span>
    <a href="/api/buku" target="_blank" class="btn btn-ghost btn-sm">🔗 Buka JSON /api/buku</a>
</div>

<div style="display:grid;grid-template-columns:360px 1fr;gap:20px;align-items:start">

    {{-- Form --}}
    <div class="card">
        <div class="card-header"><h3 id="form-title">➕ Tambah Buku via API</h3></div>
        <div class="card-body">
            <p id="mode-label" style="font-size:12px;color:#94a3b8;margin-bottom:16px">POST /api/buku</p>
            <form id="form-api">
                <input type="hidden" id="edit-id">
                <div class="form-group">
                    <label class="form-label">Kode Buku</label>
                    <input type="text" id="kode_buku" class="form-control" placeholder="BK-011" required>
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
                    <input type="number" id="stok" class="form-control" min="0" placeholder="0" required>
                </div>
                <div style="display:flex;gap:8px">
                    <button type="submit" id="btn-submit" class="btn btn-primary" style="flex:1;justify-content:center">💾 Kirim ke API</button>
                    <button type="button" id="btn-batal" class="btn btn-ghost" onclick="resetForm()" style="display:none">✖</button>
                </div>
            </form>

            {{-- Error 422 --}}
            <div id="error-box" style="display:none;margin-top:14px;background:#fff1f2;border:1px solid #fecaca;border-radius:10px;padding:12px 14px">
                <div style="font-size:12px;font-weight:700;color:#991b1b;margin-bottom:6px">❌ Validasi Gagal (422)</div>
                <div id="error-list" style="font-size:12px;color:#b91c1c"></div>
            </div>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="card">
        <div class="card-header">
            <h3>📋 Respons GET /api/buku</h3>
            <span id="badge-jumlah" class="badge badge-purple">—</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th><th>Kode</th><th>Judul</th><th>Penulis</th>
                        <th style="text-align:center">Stok</th>
                        <th style="text-align:center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tabel-body">
                    <tr><td colspan="6" style="text-align:center;padding:30px;color:#94a3b8">⏳ Memanggil GET /api/buku…</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
const API = '/api/buku';

function showAlert(msg, ok=true) {
    const el=document.getElementById('alert-box');
    el.style.display='flex'; el.className='alert '+(ok?'alert-success':'alert-danger');
    el.innerHTML=(ok?'✅ ':'❌ ')+msg;
    setTimeout(()=>el.style.display='none',4000);
}

async function load() {
    try {
        const res  = await fetch(API,{headers:{'Accept':'application/json'}});
        const json = await res.json();
        const st   = document.getElementById('api-status');
        st.textContent='✅ API STATUS: 200 OK'; st.className='badge badge-green';
        document.getElementById('badge-jumlah').textContent=(json.jumlah_data??0)+' data';
        const tbody=document.getElementById('tabel-body');
        if (!json.data?.length) {
            tbody.innerHTML='<tr><td colspan="6"><div class="empty-state"><div class="icon">📭</div><p>Belum ada buku.</p></div></td></tr>';
            return;
        }
        tbody.innerHTML=json.data.map((b,i)=>`<tr>
            <td style="color:#94a3b8">${i+1}</td>
            <td><code style="background:#f1f5f9;padding:2px 7px;border-radius:5px;font-size:12px">${b.kode_buku}</code></td>
            <td><strong>${b.judul_buku}</strong></td>
            <td style="color:#64748b">${b.penulis}</td>
            <td style="text-align:center;font-weight:700">${b.stok}</td>
            <td style="text-align:center">
                <div style="display:flex;gap:5px;justify-content:center">
                    <button class="btn btn-warning btn-sm" onclick="startEdit(${b.id},'${b.kode_buku}','${b.judul_buku.replace(/'/g,"\\'")}','${b.penulis.replace(/'/g,"\\'")}',${b.stok})">✏</button>
                    <button class="btn btn-danger btn-sm" onclick="del(${b.id},'${b.judul_buku.replace(/'/g,"\\'")}')">🗑</button>
                </div>
            </td>
        </tr>`).join('');
    } catch(e) {
        document.getElementById('api-status').textContent='❌ API Error';
        document.getElementById('api-status').className='badge badge-red';
    }
}

document.getElementById('form-api').addEventListener('submit', async function(e) {
    e.preventDefault();
    document.getElementById('error-box').style.display='none';
    const id=document.getElementById('edit-id').value;
    const payload={
        kode_buku: document.getElementById('kode_buku').value.trim(),
        judul_buku:document.getElementById('judul_buku').value.trim(),
        penulis:   document.getElementById('penulis').value.trim(),
        stok:      parseInt(document.getElementById('stok').value),
    };
    const res=await fetch(id?`${API}/${id}`:API,{
        method:id?'PUT':'POST',
        headers:{'Content-Type':'application/json','Accept':'application/json'},
        body:JSON.stringify(payload),
    });
    const json=await res.json();
    if (res.ok) { showAlert(json.pesan,true); resetForm(); load(); }
    else if (res.status===422) {
        const eb=document.getElementById('error-box');
        eb.style.display='block';
        document.getElementById('error-list').innerHTML=
            Object.entries(json.errors||{}).map(([k,v])=>`<div>• <strong>${k}</strong>: ${v.join(', ')}</div>`).join('');
    } else { showAlert(json.pesan,false); }
});

function startEdit(id,kode,judul,penulis,stok) {
    document.getElementById('edit-id').value=id;
    document.getElementById('kode_buku').value=kode;
    document.getElementById('judul_buku').value=judul;
    document.getElementById('penulis').value=penulis;
    document.getElementById('stok').value=stok;
    document.getElementById('form-title').textContent='✏️ Edit Buku #'+id;
    document.getElementById('mode-label').textContent='PUT /api/buku/'+id;
    document.getElementById('btn-submit').textContent='💾 Update via API';
    document.getElementById('btn-batal').style.display='inline-flex';
    window.scrollTo({top:0,behavior:'smooth'});
}

function resetForm() {
    document.getElementById('form-api').reset();
    document.getElementById('edit-id').value='';
    document.getElementById('form-title').textContent='➕ Tambah Buku via API';
    document.getElementById('mode-label').textContent='POST /api/buku';
    document.getElementById('btn-submit').textContent='💾 Kirim ke API';
    document.getElementById('btn-batal').style.display='none';
    document.getElementById('error-box').style.display='none';
}

async function del(id,judul) {
    if (!confirm(`Hapus "${judul}"?`)) return;
    const res=await fetch(`${API}/${id}`,{method:'DELETE',headers:{'Accept':'application/json'}});
    const json=await res.json();
    showAlert(json.pesan,res.ok); load();
}

load();
</script>
@endpush
@endsection
