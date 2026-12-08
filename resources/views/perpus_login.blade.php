@extends('layouts.app')
@section('title', 'Login — E-Perpustakaan')

@section('content')
<div style="min-height:100vh;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#0f172a 0%,#1e1b4b 50%,#0f172a 100%);">
    <div style="display:flex;width:100%;max-width:900px;min-height:520px;border-radius:20px;overflow:hidden;box-shadow:0 25px 60px rgba(0,0,0,.4);">

        {{-- Panel kiri --}}
        <div style="flex:1;background:linear-gradient(135deg,#6366f1,#8b5cf6);padding:48px 40px;display:flex;flex-direction:column;justify-content:space-between;">
            <div>
                <div style="font-size:40px;margin-bottom:16px;">📚</div>
                <h1 style="color:white;font-size:26px;font-weight:800;line-height:1.3;">E-Perpustakaan<br>Kampus</h1>
                <p style="color:rgba(255,255,255,.75);font-size:14px;margin-top:12px;line-height:1.6;">Sistem manajemen perpustakaan digital kampus Teknik Informatika.</p>
            </div>
            <div style="display:flex;flex-direction:column;gap:14px;">
                @foreach(['📖 Kelola ribuan koleksi buku','🔗 RESTful API terintegrasi','📊 Laporan & export data'] as $f)
                <div style="display:flex;align-items:center;gap:10px;color:rgba(255,255,255,.85);font-size:13px;">
                    <div style="width:8px;height:8px;border-radius:50%;background:rgba(255,255,255,.5);flex-shrink:0;"></div>{{ $f }}
                </div>
                @endforeach
            </div>
        </div>

        {{-- Panel kanan --}}
        <div style="flex:1;background:white;padding:48px 40px;display:flex;flex-direction:column;justify-content:center;">
            <h2 style="font-size:22px;font-weight:800;color:#0f172a;margin-bottom:6px;">Selamat Datang! 👋</h2>
            <p style="font-size:13px;color:#94a3b8;margin-bottom:28px;">Masuk ke akun perpustakaan kamu.</p>

            @if(session('sukses'))
                <div class="alert alert-success">✅ {{ session('sukses') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">❌ {{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ url('/perpus/login') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label">Alamat Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="nama@kampus.ac.id" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:11px;">Masuk Portal</button>
            </form>

            <p style="text-align:center;margin-top:20px;font-size:13px;color:#94a3b8;">
                Belum punya akun? <a href="{{ url('/perpus/register') }}" style="color:#6366f1;font-weight:600;text-decoration:none;">Daftar sekarang</a>
            </p>
        </div>
    </div>
</div>
@endsection
