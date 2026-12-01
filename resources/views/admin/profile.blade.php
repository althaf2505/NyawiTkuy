@extends('layouts.dashboard', ['title' => 'Admin Settings', 'breadcrumb' => 'Admin / Settings'])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Pengaturan Akun Administrator</h1>
            <p class="page-subtitle">Kelola profil pengelola platform dan keamanan kata sandi.</p>
        </div>
    </div>

    <div class="grid-2">
        <div class="card">
            <div class="card-header"><h2 class="card-title">Profil Administrator</h2></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.profile.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="form-group"><label class="form-label">Nama Lengkap *</label><input class="form-input" name="name" value="{{ old('name', $user->name) }}" required></div>
                    <div class="form-group"><label class="form-label">Email</label><input class="form-input" value="{{ $user->email }}" disabled></div>
                    <div class="form-group"><label class="form-label">Organisasi</label><input class="form-input" name="company_name" value="{{ old('company_name', $user->company_name) }}"></div>
                    <div class="grid-2">
                        <div class="form-group"><label class="form-label">Negara</label><input class="form-input" name="country" value="{{ old('country', $user->country) }}"></div>
                        <div class="form-group"><label class="form-label">Telepon</label><input class="form-input" name="phone" value="{{ old('phone', $user->phone) }}"></div>
                    </div>
                    <div class="form-group"><label class="form-label">Alamat</label><textarea class="form-textarea" name="business_address">{{ old('business_address', $user->business_address) }}</textarea></div>
                    <button type="submit" class="btn btn-primary">Simpan Profil</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h2 class="card-title">Ubah Kata Sandi</h2></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.profile.password') }}">
                    @csrf
                    @method('PUT')
                    <div class="form-group"><label class="form-label">Kata Sandi Saat Ini</label><input class="form-input" type="password" name="current_password" required></div>
                    <div class="form-group"><label class="form-label">Kata Sandi Baru</label><input class="form-input" type="password" name="password" required></div>
                    <div class="form-group"><label class="form-label">Konfirmasi Kata Sandi Baru</label><input class="form-input" type="password" name="password_confirmation" required></div>
                    <button type="submit" class="btn btn-secondary">Perbarui Kata Sandi</button>
                </form>
            </div>
        </div>
    </div>
@endsection
