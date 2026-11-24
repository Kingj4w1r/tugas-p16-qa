<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Kasir & Servis Bengkel</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; padding: 30px; }
        .container { max-width: 850px; margin: auto; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #2c3e50; color: white; }
        .btn { padding: 6px 12px; background: #27ae60; color: white; text-decoration: none; border-radius: 4px; font-size: 13px; }
        .btn-debug { background: #8e44ad; }
    </style>
</head>
<body>
<div class="container">
    <h2>Sistem Kasir & Quality Assurance Bengkel Servis</h2>
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Pelanggan</th>
                <th>Kendaraan</th>
                <th>Biaya Jasa</th>
                <th>Harga Part</th>
                <th>Diskon</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($daftar_servis as $kode => $item)
                <tr>
                    <td><b>{{ $kode }}</b></td>
                    <td>{{ $item['pelanggan'] }}</td>
                    <td>{{ $item['kendaraan'] }}</td>
                    <td>Rp {{ number_format($item['biaya_jasa']) }}</td>
                    <td>Rp {{ number_format($item['harga_part']) }}</td>
                    <td>Rp {{ number_format($item['diskon']) }}</td>
                    <td>
                        <a href="{{ url('/bengkel/tagihan/' . $kode) }}" class="btn">Hitung Tagihan</a>
                        <a href="{{ url('/bengkel/tagihan/' . $kode . '?debug=1') }}" class="btn btn-debug">Debug dd()</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <p style="margin-top:20px;"><b>Uji Error 404:</b> <a href="{{ url('/bengkel/tagihan/SRV99') }}">Klik untuk menguji kode servis palsu (SRV99)</a></p>
</div>
</body>
</html>