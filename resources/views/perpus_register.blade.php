@extends('layouts.app')
@section('title', 'Daftar Akun — E-Perpustakaan')

@section('content')
<div style="min-height:100vh;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#0f172a 0%,#1e1b4b 50%,#0f172a 100%);">
    <div style="width:100%;max-width:460px;background:white;border-radius:20px;padding:40px;box-shadow:0 25px 60px rgba(0,0,0,.4);">
        <div style="text-align:center;margin-bottom:28px;">
            <div style="font-size:36px;margin-bottom:10px;">📚</div>
            <h2 style="font-size:22px;font-weight:800;color:#0f172a;">Buat Akun Baru</h2>
            <p style="font-size:13px;color:#94a3b8;margin-top:4px;">Daftar untuk menggunakan E-Perpustakaan</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                ❌
                <div>
                @foreach($errors->all() as $e)
                    <div>{{ $e }}</div>
                @endforeach
                </div>
            </div>
        @endif

        <form method="POST" action="{{ url('/perpus/register') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>
            </div>
            <div class="form-group">
                <label class="form-label">Alamat Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="nama@kampus.ac.id" required>
            </div>
            <div class="form-group">
                <label class="form-label">Password <span style="color:#94a3b8;font-weight:400">(min. 6 karakter)</span></label>
                <input type="password" name="password" class="form-control" placeholder="Buat password" required>
            </div>
            <div class="form-group">
                <label class="form-label">Role Pengguna</label>
                <select name="role" class="form-control form-select" required>
                    <option value="anggota"    {{ old('role')=='anggota'    ? 'selected' : '' }}>🎓 Anggota — Mahasiswa Peminjam</option>
                    <option value="pustakawan" {{ old('role')=='pustakawan' ? 'selected' : '' }}>👑 Pustakawan — Pengelola Perpustakaan</option>
                </select>
            </div>
            <button type="submit" class="btn btn-success" style="width:100%;justify-content:center;padding:11px;">Daftar Sekarang</button>
        </form>

        <p style="text-align:center;margin-top:20px;font-size:13px;color:#94a3b8;">
            Sudah punya akun? <a href="{{ url('/perpus/login') }}" style="color:#6366f1;font-weight:600;text-decoration:none;">Login di sini</a>
        </p>
    </div>
</div>
@endsection
