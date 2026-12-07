<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Katalog Buku Resmi</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 11px; color: #222; }
        .kop { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 18px; }
        .kop h2 { margin: 0; font-size: 16px; text-transform: uppercase; }
        .kop h4 { margin: 4px 0; font-size: 12px; font-weight: normal; }
        .kop p  { margin: 2px 0; font-size: 10px; color: #555; }
        .meta-table { width: 100%; margin-bottom: 14px; }
        .meta-table td { padding: 3px 0; border: none; font-size: 11px; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        .data-table th { background-color: #2c3e50; color: #fff; padding: 7px 8px; text-align: center; font-size: 11px; }
        .data-table td { border: 1px solid #aaa; padding: 6px 8px; font-size: 11px; }
        .text-center { text-align: center; }
        .text-right  { text-align: right; }
        .b-banyak   { color: #1e8449; font-weight: bold; }
        .b-terbatas { color: #d68910; font-weight: bold; }
        .b-habis    { color: #c0392b; font-weight: bold; }
        .total-row  { background-color: #f0f4f8; font-weight: bold; }
        .ttd-table { width: 100%; margin-top: 40px; }
        .ttd-table td { border: none; text-align: center; width: 50%; vertical-align: top; }
        .ruang-ttd { height: 60px; }
    </style>
</head>
<body>

<div class="kop">
    <h2>E-Perpustakaan Kampus Teknik Informatika</h2>
    <h4>Laporan Rekapitulasi Katalog Koleksi Buku Perpustakaan</h4>
    <p>Jl. Pendidikan Raya No. 10, Gedung Perpustakaan Pusat &nbsp;|&nbsp; perpustakaan@kampus.ac.id</p>
</div>

<table class="meta-table">
    <tr>
        <td style="width:18%"><b>Filter Status</b></td>
        <td style="width:32%">: {{ $status_aktif }}</td>
        <td style="width:18%"><b>Tanggal Cetak</b></td>
        <td style="width:32%">: {{ $tanggal_cetak }}</td>
    </tr>
    <tr>
        <td><b>Jumlah Data</b></td>
        <td>: {{ count($buku) }} Judul Buku</td>
        <td><b>Status Dokumen</b></td>
        <td>: Resmi (Dicetak Otomatis dari Sistem)</td>
    </tr>
</table>

<table class="data-table">
    <thead>
        <tr>
            <th style="width:5%">No</th>
            <th style="width:12%">Kode</th>
            <th style="width:35%">Judul Buku</th>
            <th style="width:22%">Penulis</th>
            <th style="width:8%">Stok</th>
            <th style="width:18%">Status Stok</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($buku as $item)
        @php
            $cls = match($item['status']) {
                'Stok Banyak'   => 'b-banyak',
                'Stok Terbatas' => 'b-terbatas',
                default         => 'b-habis',
            };
        @endphp
        <tr>
            <td class="text-center">{{ $loop->iteration }}</td>
            <td class="text-center">{{ $item['kode_buku'] }}</td>
            <td>{{ $item['judul_buku'] }}</td>
            <td>{{ $item['penulis'] }}</td>
            <td class="text-center">{{ $item['stok'] }}</td>
            <td class="text-center {{ $cls }}">{{ $item['status'] }}</td>
        </tr>
        @endforeach
        <tr class="total-row">
            <td colspan="4" class="text-right">Total Judul Buku</td>
            <td class="text-center" colspan="2">{{ $ringkasan['total_judul'] }} Judul</td>
        </tr>
        <tr class="total-row">
            <td colspan="4" class="text-right">Total Stok Eksemplar</td>
            <td class="text-center" colspan="2">{{ $ringkasan['total_stok'] }} Eks</td>
        </tr>
        <tr class="total-row" style="background:#d9edf7">
            <td colspan="4" class="text-right">Banyak / Terbatas / Habis</td>
            <td class="text-center" colspan="2">
                {{ $ringkasan['stok_banyak'] }} / {{ $ringkasan['stok_terbatas'] }} / {{ $ringkasan['habis'] }}
            </td>
        </tr>
    </tbody>
</table>

<table class="ttd-table">
    <tr>
        <td>
            Mengetahui,<br>
            <b>Kepala Perpustakaan</b>
            <div class="ruang-ttd"></div>
            <u><b>( ...................................... )</b></u>
        </td>
        <td>
            {{ $tanggal_cetak }}<br>
            <b>Petugas Perpustakaan</b>
            <div class="ruang-ttd"></div>
            <u><b>( ...................................... )</b></u>
        </td>
    </tr>
</table>
</body>
</html>
