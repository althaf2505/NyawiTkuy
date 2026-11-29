@extends('layouts.dashboard', ['breadcrumb' => 'Profil & Akun', 'title' => 'Profil Sales Representative'])

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Profil & Pengaturan Akun Sales Representative</h1>
        <p class="page-subtitle">Informasi identitas koordinator perdagangan komoditas PalmTrade.</p>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-header">
            <span class="card-title">Informasi Koordinator Penjualan</span>
        </div>
        <div class="card-body">
            <form action="{{ route('sales.profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" class="form-input" value="{{ old('name', $user->name) }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Email Akun (Ditentukan oleh Administrator)</label>
                    <input type="email" class="form-input" value="{{ $user->email }}" disabled style="background:#f5f5f5;">
                </div>

                <div class="form-group">
                    <label class="form-label">Peran Sistem</label>
                    <input type="text" class="form-input" value="Sales Representative (Monitoring & Koordinasi)" disabled style="background:#f5f5f5;">
                </div>

                <div class="form-group">
                    <label class="form-label">Nomor Telepon / WhatsApp Kerja</label>
                    <input type="text" name="phone" class="form-input" value="{{ old('phone', $user->phone) }}" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%">Simpan Perubahan Profil</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <span class="card-title">Keamanan & Ubah Kata Sandi</span>
        </div>
        <div class="card-body">
            <form action="{{ route('sales.profile.password') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label">Kata Sandi Saat Ini</label>
                    <input type="password" name="current_password" class="form-input" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Kata Sandi Baru</label>
                    <input type="password" name="password" class="form-input" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" name="password_confirmation" class="form-input" required>
                </div>

                <button type="submit" class="btn btn-secondary" style="width:100%">Perbarui Kata Sandi</button>
            </form>
        </div>
    </div>
</div>
@endsection
