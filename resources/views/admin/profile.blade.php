@extends('layouts.dashboard', ['breadcrumb' => 'Profil & Akun', 'title' => 'Pengaturan Profil Admin'])

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Profil & Pengaturan Akun Eksportir</h1>
        <p class="page-subtitle">Informasi representasi eksportir PalmTrade dan kredensial keamanan.</p>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-header">
            <span class="card-title">Informasi Eksportir / Penjual</span>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label">Nama Lengkap Penanggung Jawab</label>
                    <input type="text" name="name" class="form-input" value="{{ old('name', $user->name) }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Email Resmi (Tidak dapat diubah)</label>
                    <input type="email" class="form-input" value="{{ $user->email }}" disabled style="background:#f5f5f5;">
                </div>

                <div class="form-group">
                    <label class="form-label">Nama Perusahaan Eksportir</label>
                    <input type="text" name="company_name" class="form-input" value="{{ old('company_name', $user->company_name) }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Negara Domisili Bisnis</label>
                    <input type="text" name="country" class="form-input" value="{{ old('country', $user->country ?? 'Indonesia') }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Nomor Telepon / WhatsApp Bisnis</label>
                    <input type="text" name="phone" class="form-input" value="{{ old('phone', $user->phone) }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Alamat Kantor / Pabrik Pengolahan</label>
                    <textarea name="business_address" class="form-textarea" rows="3">{{ old('business_address', $user->business_address) }}</textarea>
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
            <form action="{{ route('admin.profile.password') }}" method="POST">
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

                <div style="background:var(--ivory); border:1px solid var(--line); border-radius:6px; padding:12px; margin-bottom:18px; font-size:12px; color:var(--muted)">
                    Gunakan kombinasi minimal 8 karakter dengan huruf, angka, dan simbol untuk melindungi akses eksportir.
                </div>

                <button type="submit" class="btn btn-secondary" style="width:100%">Perbarui Kata Sandi</button>
            </form>
        </div>
    </div>
</div>
@endsection
