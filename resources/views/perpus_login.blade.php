<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Portal E-Perpustakaan</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; display: flex; justify-content: center; padding-top: 60px; }
        .card { background: white; width: 370px; padding: 25px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        h2 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        label { display: block; margin-top: 12px; font-weight: bold; font-size: 14px; }
        input { width: 100%; padding: 9px; margin-top: 5px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; margin-top: 20px; padding: 10px; background: #2980b9; color: white; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; }
        .alert-sukses { background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; font-size: 13px; margin-bottom: 10px; }
        .alert-error { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; font-size: 13px; margin-bottom: 10px; }
        .link { text-align: center; margin-top: 15px; font-size: 14px; }
        .nav-links { text-align: center; margin-top: 10px; font-size: 12px; color: #888; }
        .nav-links a { color: #3498db; text-decoration: none; margin: 0 6px; }
    </style>
</head>
<body>
<div class="card">
    <h2>Login E-Perpustakaan</h2>

    @if (session('sukses'))
        <div class="alert-sukses">{{ session('sukses') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ url('/perpus/login') }}">
        @csrf
        <label>Alamat Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Masuk Portal</button>
    </form>

    <div class="link">
        Belum punya akun? <a href="{{ url('/perpus/register') }}">Daftar Akun Baru</a>
    </div>
    <div class="nav-links">
        <a href="{{ url('/') }}">🏠 Home</a> |
        <a href="{{ url('/bengkel') }}">🔧 Bengkel QA</a> |
        <a href="{{ url('/perpus/katalog-api') }}">📚 Katalog API</a>
    </div>
</div>
</body>
</html>
