@extends('layouts.app')
@section('title', 'Laporan Koleksi Buku')
@section('page-title', 'Laporan & Export Data')
@section('breadcrumb', 'Laporan › Katalog Buku')

@section('content')
{{-- Stats --}}
<div class="stats-grid" style="grid-template-columns:repeat(5,1fr);margin-bottom:24px">
    <div class="stat-card"><div class="stat-icon si-purple">📚</div><div class="stat-info"><div class="num">{{ $ringkasan['total_judul'] }}</div><div class="lbl">Total Judul</div></div></div>
    <div class="stat-card"><div class="stat-icon si-blue">📦</div><div class="stat-info"><div class="num">{{ $ringkasan['total_stok'] }}</div><div class="lbl">Total Stok</div></div></div>
    <div class="stat-card"><div class="stat-icon si-green">✅</div><div class="stat-info"><div class="num">{{ $ringkasan['stok_banyak'] }}</div><div class="lbl">Stok Banyak</div></div></div>
    <div class="stat-card"><div class="stat-icon si-orange">⚠️</div><div class="stat-info"><div class="num">{{ $ringkasan['stok_terbatas'] }}</div><div class="lbl">Stok Terbatas</div></div></div>
    <div class="stat-card"><div class="stat-icon si-red">❌</div><div class="stat-info"><div class="num">{{ $ringkasan['habis'] }}</div><div class="lbl">Stok Habis</div></div></div>
</div>

<div class="card">
    {{-- Toolbar --}}
    <div class="card-header no-print" style="flex-wrap:wrap;gap:12px">
        <form method="GET" action="{{ url('/perpus/laporan') }}" style="display:flex;align-items:center;gap:10px">
            <label style="font-size:13px;font-weight:600;color:#334155">Filter:</label>
            <select name="status" class="form-control form-select" style="width:180px">
                @foreach(['Semua','Stok Banyak','Stok Terbatas','Habis'] as $opt)
                    <option value="{{ $opt }}" {{ $status===$opt?'selected':'' }}>{{ $opt==='Semua'?'Semua Status':$opt }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-ghost btn-sm">🔍 Terapkan</button>
        </form>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
            <a href="{{ url('/perpus/laporan/pdf?status='.$status.'&mode=stream') }}" target="_blank" class="btn btn-warning btn-sm">👁 Preview PDF</a>
            <a href="{{ url('/perpus/laporan/pdf?status='.$status.'&mode=download') }}" class="btn btn-danger btn-sm">⬇ Download PDF</a>
            <a href="{{ url('/perpus/laporan/excel?status='.$status) }}" class="btn btn-success btn-sm">📊 Export Excel</a>
            <button onclick="window.print()" class="btn btn-primary btn-sm">🖨 Cetak</button>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th style="width:40px">#</th>
                    <th>Kode</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th style="text-align:center;width:70px">Stok</th>
                    <th style="width:120px">Status Stok</th>
                </tr>
            </thead>
            <tbody>
                @forelse($buku as $item)
                @php
                    $cls = match($item['status']) {
                        'Stok Banyak'   => 'badge-green',
                        'Stok Terbatas' => 'badge-orange',
                        default         => 'badge-red',
                    };
                @endphp
                <tr>
                    <td style="color:#94a3b8">{{ $loop->iteration }}</td>
                    <td><code style="background:#f1f5f9;padding:2px 7px;border-radius:5px;font-size:12px">{{ $item['kode_buku'] }}</code></td>
                    <td><strong style="color:#0f172a">{{ $item['judul_buku'] }}</strong></td>
                    <td style="color:#64748b">{{ $item['penulis'] }}</td>
                    <td style="text-align:center;font-weight:700">{{ $item['stok'] }}</td>
                    <td><span class="badge {{ $cls }}">{{ $item['status'] }}</span></td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <div class="icon">📭</div>
                            <p>Tidak ada data untuk filter ini.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Summary --}}
    <div style="padding:16px 22px;background:#f8fafc;border-top:1px solid #e2e8f0;font-size:13px;color:#64748b">
        📋 <strong>{{ $ringkasan['total_judul'] }}</strong> judul &nbsp;|&nbsp;
        Stok: <strong>{{ $ringkasan['total_stok'] }}</strong> eks &nbsp;|&nbsp;
        Banyak: <strong style="color:#10b981">{{ $ringkasan['stok_banyak'] }}</strong> &nbsp;|&nbsp;
        Terbatas: <strong style="color:#f59e0b">{{ $ringkasan['stok_terbatas'] }}</strong> &nbsp;|&nbsp;
        Habis: <strong style="color:#ef4444">{{ $ringkasan['habis'] }}</strong>
    </div>
</div>
@endsection
