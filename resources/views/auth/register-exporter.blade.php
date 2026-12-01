@extends('layouts.public')

@section('content')
<style>
    .auth-page{display:grid;place-items:center;padding:52px 0}
    .auth-card{width:min(100%,760px);padding:36px;border:1px solid var(--line);background:white;border-radius:4px}
    .auth-card h1{margin:10px 0 8px;color:var(--forest);font:400 36px/1.05 var(--serif);letter-spacing:-.04em}
    .auth-card>p{margin:0 0 24px;color:var(--muted);font-size:13px;line-height:1.7}
    .auth-form{display:grid;grid-template-columns:1fr 1fr;gap:15px}
    .auth-form label{display:grid;gap:6px;color:var(--forest);font-size:12px;font-weight:750}
    .auth-form label.full{grid-column:1/-1}
    .auth-form input,.auth-form select,.auth-form textarea{width:100%;padding:10px 12px;border:1px solid var(--line);border-radius:4px;outline:none;background:white}
    .auth-form input,.auth-form select{height:44px}
    .auth-form textarea{min-height:84px;resize:vertical}
    .section-sep{grid-column:1/-1;margin:8px 0 2px;padding-top:14px;border-top:1px solid var(--line);font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.1em;color:var(--brass)}
    .field-error{margin:0;color:#b71c1c;font-size:11px}
    .auth-form button{grid-column:1/-1}
    @media(max-width:600px){.auth-card{padding:24px}.auth-form{grid-template-columns:1fr}}
</style>
<main class="container auth-page">
    <section class="auth-card">
        <p class="eyebrow">Registrasi Perusahaan Eksportir</p>
        <h1>Daftar Sebagai Exporter.</h1>
        <p>Lengkapi identitas PIC, profil perusahaan, dan unggah dokumen legalitas (NIB / SIUP / NPWP / Izin Ekspor). Akun dan profil perusahaan akan diperiksa oleh Admin sebelum dapat mempublikasikan produk.</p>

        @if($errors->any())
            <div class="alert-banner alert-danger">{{ $errors->first() }}</div>
        @endif

        <form class="auth-form" method="POST" action="{{ route('register.exporter.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="section-sep">1. Informasi Akun PIC</div>
            <label>Nama Lengkap PIC *<input name="name" value="{{ old('name') }}" required placeholder="Budi Santoso"></label>
            <label>Email Login PIC *<input type="email" name="email" value="{{ old('email') }}" required placeholder="export@perusahaan.co.id"></label>
            <label>Nomor Telepon PIC *<input name="phone" value="{{ old('phone') }}" required placeholder="+62 812 3456 7890"></label>
            <label>Negara *<input name="country" value="{{ old('country', 'Indonesia') }}" required></label>
            <label>Kata Sandi *<input type="password" name="password" required placeholder="Minimal 8 karakter"></label>
            <label>Konfirmasi Kata Sandi *<input type="password" name="password_confirmation" required></label>

            <div class="section-sep">2. Profil Perusahaan Eksportir</div>
            <label>Nama Perusahaan *<input name="business_name" value="{{ old('business_name') }}" required placeholder="PT Palm Nusantara Sejahtera"></label>
            <label>Jenis Usaha *
                <select name="business_type" required>
                    <option value="Palm Oil Exporter" @selected(old('business_type') === 'Palm Oil Exporter')>Palm Oil Exporter</option>
                    <option value="Producer & Exporter" @selected(old('business_type') === 'Producer & Exporter')>Producer &amp; Exporter</option>
                    <option value="Refinery & Exporter" @selected(old('business_type') === 'Refinery & Exporter')>Refinery &amp; Exporter</option>
                    <option value="Trading Company" @selected(old('business_type') === 'Trading Company')>Trading Company</option>
                </select>
            </label>
            <label>Nomor Legalitas (NIB / SIUP / NPWP) *<input name="legal_number" value="{{ old('legal_number') }}" required placeholder="NIB-1234567890123"></label>
            <label>Email Bisnis Publik<input type="email" name="business_email" value="{{ old('business_email') }}" placeholder="sales@perusahaan.co.id"></label>
            <label>Telepon Bisnis Publik<input name="business_phone" value="{{ old('business_phone') }}" placeholder="+62 721 555 889"></label>
            <label>Website Perusahaan<input type="url" name="website" value="{{ old('website') }}" placeholder="https://perusahaan.co.id"></label>
            <label class="full">Alamat Lengkap Perusahaan *<textarea name="address" required placeholder="Alamat kantor pusat / pabrik / pelabuhan muat...">{{ old('address') }}</textarea></label>
            <label class="full">Deskripsi Perusahaan<textarea name="description" placeholder="Jelaskan kapasitas produksi, pelabuhan ekspor utama, dan sertifikasi perusahaan...">{{ old('description') }}</textarea></label>

            <div class="section-sep">3. Dokumen Legalitas Perusahaan</div>
            <label>Jenis Dokumen *
                <select name="document_type" required>
                    <option value="NIB">NIB (Nomor Induk Berusaha)</option>
                    <option value="SIUP">SIUP / Izin Usaha</option>
                    <option value="NPWP">NPWP Perusahaan</option>
                    <option value="Export License">Izin Ekspor / ET-CPO</option>
                    <option value="RSPO/ISPO">Sertifikat RSPO / ISPO</option>
                </select>
            </label>
            <label>Judul Dokumen *<input name="document_title" value="{{ old('document_title', 'NIB & Izin Usaha Eksportir') }}" required></label>
            <label class="full">Unggah Berkas Legalitas (PDF, JPG, PNG · Maks 5MB) *
                <input type="file" name="legality_document" accept=".pdf,.jpg,.jpeg,.png" required style="padding:8px;">
            </label>

            <button class="button button-primary" type="submit">Kirim Pendaftaran Eksportir</button>
        </form>
        <p style="margin-top:20px;padding-top:16px;border-top:1px solid var(--line);font-size:12px;">
            Sudah terdaftar? <a class="text-link" href="{{ route('login') }}">Masuk di sini →</a>
        </p>
    </section>
</main>
@endsection
