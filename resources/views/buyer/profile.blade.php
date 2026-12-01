@extends('layouts.dashboard', ['title' => 'Buyer Profile', 'breadcrumb' => 'Buyer / Company Profile'])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Profil Pribadi &amp; Perusahaan Buyer</h1>
            <p class="page-subtitle">Kelola data importir, alamat pengiriman default, dan kata sandi akun Anda.</p>
        </div>
    </div>

    <div class="grid-2">
        <div class="card">
            <div class="card-header"><h2 class="card-title">Informasi Buyer &amp; Perusahaan</h2></div>
            <div class="card-body">
                <form method="POST" action="{{ route('buyer.profile.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap PIC *</label>
                        <input class="form-input" name="name" value="{{ old('name', $user->name) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email Akun</label>
                        <input class="form-input" value="{{ $user->email }}" disabled>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nama Perusahaan / Importir *</label>
                        <input class="form-input" name="company_name" value="{{ old('company_name', $user->company_name) }}" required>
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Negara *</label>
                            <input class="form-input" name="country" value="{{ old('country', $user->country) }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Nomor Telepon *</label>
                            <input class="form-input" name="phone" value="{{ old('phone', $user->phone) }}" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Alamat Perusahaan</label>
                        <textarea class="form-textarea" name="business_address">{{ old('business_address', $user->business_address) }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan Profil</button>
                </form>
            </div>
        </div>

        <div class="card" id="settings">
            <div class="card-header"><h2 class="card-title">Keamanan &amp; Ubah Kata Sandi</h2></div>
            <div class="card-body">
                <form method="POST" action="{{ route('buyer.profile.password') }}">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label class="form-label">Kata Sandi Saat Ini</label>
                        <input class="form-input" type="password" name="current_password" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kata Sandi Baru</label>
                        <input class="form-input" type="password" name="password" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Konfirmasi Kata Sandi Baru</label>
                        <input class="form-input" type="password" name="password_confirmation" required>
                    </div>
                    <button type="submit" class="btn btn-secondary">Perbarui Kata Sandi</button>
                </form>
            </div>
        </div>
    </div>
@endsection
