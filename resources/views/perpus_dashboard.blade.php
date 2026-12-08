@extends('layouts.app')
@section('title', 'Dashboard — E-Perpustakaan')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'Selamat datang kembali!')

@section('content')
@php
    $isPustakawan = Auth::user()->role === 'pustakawan';
    $totalBuku = \App\Models\Buku::count();
    $totalStok = \App\Models\Buku::sum('stok');
    $stokHabis = \App\Models\Buku::where('stok', 0)->count();
    $stokAda   = \App\Models\Buku::where('stok', '>', 0)->count();
@endphp

{{-- Greeting --}}
<div style="background:linear-gradient(135deg,#6366f1,#8b5cf6);border-radius:16px;padding:28px 32px;margin-bottom:24px;color:white;position:relative;overflow:hidden;">
    <div style="position:absolute;right:-20px;top:-20px;font-size:120px;opacity:.08;line-height:1;">📚</div>
    <h2 style="font-size:20px;font-weight:800;margin-bottom:4px;">Halo, {{ Auth::user()->name }}! 👋</h2>
    <p style="opacity:.85;font-size:13px;">
        Kamu login sebagai <strong>{{ $isPustakawan ? 'Pustakawan' : 'Anggota' }}</strong>.
        {{ $isPustakawan ? 'Kelola koleksi buku, pantau stok, dan cetak laporan.' : 'Lihat koleksi dan pinjam buku favoritmu.' }}
    </p>
</div>

{{-- Stats --}}
<div class="stats-grid" style="grid-template-columns:repeat(4,1fr)">
    <div class="stat-card">
        <div class="stat-icon si-purple">📚</div>
        <div class="stat-info">
            <div class="num">{{ $totalBuku }}</div>
            <div class="lbl">Total Judul</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon si-blue">📦</div>
        <div class="stat-info">
            <div class="num">{{ $totalStok }}</div>
            <div class="lbl">Total Stok</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon si-green">✅</div>
        <div class="stat-info">
            <div class="num">{{ $stokAda }}</div>
            <div class="lbl">Tersedia</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon si-red">❌</div>
        <div class="stat-info">
            <div class="num">{{ $stokHabis }}</div>
            <div class="lbl">Stok Habis</div>
        </div>
    </div>
</div>

{{-- Menu cards --}}
@if($isPustakawan)
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;">
    <a href="{{ url('/perpus/kelola-buku') }}" style="text-decoration:none;">
        <div class="card" style="padding:24px;cursor:pointer;transition:transform .2s,box-shadow .2s;" onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 10px 30px rgba(0,0,0,.1)'" onmouseout="this.style.transform='';this.style.boxShadow=''">
            <div style="font-size:36px;margin-bottom:14px;">📖</div>
            <h3 style="font-size:15px;font-weight:700;color:#0f172a;margin-bottom:6px;">Kelola Koleksi</h3>
            <p style="font-size:12px;color:#94a3b8;line-height:1.5;">Tambah, edit, dan hapus buku dari katalog perpustakaan.</p>
            <div style="margin-top:16px;font-size:12px;font-weight:600;color:#6366f1;">Buka →</div>
        </div>
    </a>
    <a href="{{ url('/perpus/katalog-api') }}" style="text-decoration:none;">
        <div class="card" style="padding:24px;cursor:pointer;transition:transform .2s,box-shadow .2s;" onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 10px 30px rgba(0,0,0,.1)'" onmouseout="this.style.transform='';this.style.boxShadow=''">
            <div style="font-size:36px;margin-bottom:14px;">🔗</div>
            <h3 style="font-size:15px;font-weight:700;color:#0f172a;margin-bottom:6px;">Katalog API</h3>
            <p style="font-size:12px;color:#94a3b8;line-height:1.5;">Konsumsi RESTful API buku secara langsung dari browser.</p>
            <div style="margin-top:16px;font-size:12px;font-weight:600;color:#6366f1;">Buka →</div>
        </div>
    </a>
    <a href="{{ url('/perpus/laporan') }}" style="text-decoration:none;">
        <div class="card" style="padding:24px;cursor:pointer;transition:transform .2s,box-shadow .2s;" onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 10px 30px rgba(0,0,0,.1)'" onmouseout="this.style.transform='';this.style.boxShadow=''">
            <div style="font-size:36px;margin-bottom:14px;">📊</div>
            <h3 style="font-size:15px;font-weight:700;color:#0f172a;margin-bottom:6px;">Laporan & Export</h3>
            <p style="font-size:12px;color:#94a3b8;line-height:1.5;">Ekspor laporan koleksi buku ke format PDF dan Excel/CSV.</p>
            <div style="margin-top:16px;font-size:12px;font-weight:600;color:#6366f1;">Buka →</div>
        </div>
    </a>
</div>
@else
<div style="display:grid;grid-template-columns:repeat(2,1fr);gap:16px;">
    <a href="{{ url('/perpus/pinjam-buku') }}" style="text-decoration:none;">
        <div class="card" style="padding:24px;cursor:pointer;transition:transform .2s,box-shadow .2s;" onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 10px 30px rgba(0,0,0,.1)'" onmouseout="this.style.transform='';this.style.boxShadow=''">
            <div style="font-size:36px;margin-bottom:14px;">📗</div>
            <h3 style="font-size:15px;font-weight:700;color:#0f172a;margin-bottom:6px;">Pinjam Buku</h3>
            <p style="font-size:12px;color:#94a3b8;line-height:1.5;">Lihat koleksi dan ajukan peminjaman buku favoritmu.</p>
            <div style="margin-top:16px;font-size:12px;font-weight:600;color:#10b981;">Lihat Koleksi →</div>
        </div>
    </a>
    <div class="card" style="padding:24px;background:linear-gradient(135deg,#f8fafc,#f1f5f9);">
        <div style="font-size:36px;margin-bottom:14px;">📋</div>
        <h3 style="font-size:15px;font-weight:700;color:#0f172a;margin-bottom:6px;">Koleksi Tersedia</h3>
        <p style="font-size:28px;font-weight:800;color:#6366f1;">{{ $stokAda }} <span style="font-size:14px;font-weight:500;color:#94a3b8;">judul buku</span></p>
        <p style="font-size:12px;color:#94a3b8;margin-top:4px;">siap untuk dipinjam</p>
    </div>
</div>
@endif
@endsection
