@extends('layouts.dashboard', ['title' => 'Company Profile', 'breadcrumb' => 'Exporter / Company Profile'])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Profil Perusahaan &amp; Verifikasi</h1>
            <p class="page-subtitle">Kelola identitas perusahaan eksportir Anda serta pantau status verifikasi Admin.</p>
        </div>
        <x-status-badge :status="$business->verification_status" />
    </div>

    @if($business->verification_status === 'rejected')
        <div class="alert alert-danger">
            <div>
                <strong>Alasan Penolakan Admin:</strong> {{ $business->rejection_reason }}
            </div>
            <form method="POST" action="{{ route('exporter.profile.resubmit') }}">
                @csrf
                <button type="submit" class="btn btn-primary btn-sm">Kirim Ulang untuk Verifikasi</button>
            </form>
        </div>
    @endif

    <div class="grid-2">
        <div class="card">
            <div class="card-header"><h2 class="card-title">Informasi Perusahaan Eksportir</h2></div>
            <div class="card-body">
                <form method="POST" action="{{ route('exporter.profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Nama PIC *</label>
                            <input class="form-input" name="name" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Telepon PIC *</label>
                            <input class="form-input" name="phone" value="{{ old('phone', $user->phone) }}" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nama Perusahaan *</label>
                        <input class="form-input" name="business_name" value="{{ old('business_name', $business->business_name) }}" required>
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Jenis Usaha *</label>
                            <input class="form-input" name="business_type" value="{{ old('business_type', $business->business_type) }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Nomor Legalitas (NIB/SIUP) *</label>
                            <input class="form-input" name="legal_number" value="{{ old('legal_number', $business->legal_number) }}" required>
                        </div>
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Negara *</label>
                            <input class="form-input" name="country" value="{{ old('country', $business->country) }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email Bisnis Publik</label>
                            <input class="form-input" type="email" name="business_email" value="{{ old('business_email', $business->business_email) }}">
                        </div>
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Telepon Bisnis Publik</label>
                            <input class="form-input" name="business_phone" value="{{ old('business_phone', $business->business_phone) }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Website</label>
                            <input class="form-input" type="url" name="website" value="{{ old('website', $business->website) }}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Alamat Lengkap Perusahaan *</label>
                        <textarea class="form-textarea" name="address" required>{{ old('address', $business->address) }}</textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Deskripsi Perusahaan</label>
                        <textarea class="form-textarea" name="description">{{ old('description', $business->description) }}</textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Logo Perusahaan (JPG/PNG/WEBP)</label>
                        <input class="form-input" type="file" name="logo" accept=".jpg,.jpeg,.png,.webp">
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan Profil Perusahaan</button>
                </form>
            </div>
        </div>

        <div>
            <div class="card">
                <div class="card-header"><h2 class="card-title">Status Legalitas &amp; Verifikasi</h2></div>
                <div class="card-body">
                    <p style="margin-bottom:10px;">Status saat ini: <x-status-badge :status="$business->verification_status" /></p>
                    @if($business->verified_at)
                        <p style="font-size:12px;color:var(--muted);">Diverifikasi pada {{ $business->verified_at->format('d M Y H:i') }} oleh {{ $business->verifier?->name ?? 'Admin' }}.</p>
                    @endif
                    <p style="font-size:12px;color:var(--muted);margin-top:10px;">Pastikan dokumen NIB, SIUP, dan sertifikasi perusahaan diunggah melalui menu Documents.</p>
                    <a href="{{ route('exporter.documents.index') }}" class="btn btn-secondary btn-sm" style="margin-top:12px;">Kelola Dokumen Legalitas →</a>
                </div>
            </div>

            <div class="card" id="settings">
                <div class="card-header"><h2 class="card-title">Keamanan &amp; Ubah Kata Sandi</h2></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('exporter.profile.password') }}">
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
    </div>
@endsection
