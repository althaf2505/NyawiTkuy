@extends('layouts.public')

@section('content')
<<<<<<< HEAD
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
=======
<main class="container-shell grid place-items-center py-12">
    <section class="card w-full max-w-[780px] p-8 mb-0">
        <p class="eyebrow">{{ __('auth.register_exp_eyebrow') }}</p>
        <h1 class="mt-2 text-[28px] font-bold tracking-[-0.02em] text-ink">{{ __('auth.register_exp_title') }}</h1>
        <p class="mt-1.5 mb-6 text-[14px] text-muted leading-[1.65]">{{ __('auth.register_exp_desc') }}</p>

        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form class="grid grid-cols-1 sm:grid-cols-2 gap-4" method="POST" action="{{ route('register.exporter.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="sm:col-span-2 pt-3 border-t border-border text-[12px] font-bold uppercase tracking-wider text-primary-700">{{ __('auth.step1_pic') }}</div>
            <div><label class="form-label">{{ __('auth.pic_name') }}</label><input class="form-input" name="name" value="{{ old('name') }}" required placeholder="Budi Santoso"></div>
            <div><label class="form-label">{{ __('auth.pic_login_email') }}</label><input class="form-input" type="email" name="email" value="{{ old('email') }}" required placeholder="export@perusahaan.co.id"></div>
            <div><label class="form-label">{{ __('auth.phone_req') }}</label><input class="form-input" name="phone" value="{{ old('phone') }}" required placeholder="+62 812 3456 7890"></div>
            <div><label class="form-label">{{ __('auth.country_req') }}</label><input class="form-input" name="country" value="{{ old('country', 'Indonesia') }}" required></div>
            <div><label class="form-label">{{ __('auth.password_req') }}</label><input class="form-input" type="password" name="password" required placeholder="••••••••"></div>
            <div><label class="form-label">{{ __('auth.password_confirm_req') }}</label><input class="form-input" type="password" name="password_confirmation" required></div>

            <div class="sm:col-span-2 pt-4 mt-2 border-t border-border text-[12px] font-bold uppercase tracking-wider text-primary-700">{{ __('auth.step2_company') }}</div>
            <div><label class="form-label">{{ __('auth.company_name_req') }}</label><input class="form-input" name="business_name" value="{{ old('business_name') }}" required placeholder="PT Palm Nusantara Sejahtera"></div>
            <div>
                <label class="form-label">{{ __('auth.business_type_req') }}</label>
                <select class="form-select" name="business_type" required>
>>>>>>> e97a005 (update penampilan)
                    <option value="Palm Oil Exporter" @selected(old('business_type') === 'Palm Oil Exporter')>Palm Oil Exporter</option>
                    <option value="Producer & Exporter" @selected(old('business_type') === 'Producer & Exporter')>Producer &amp; Exporter</option>
                    <option value="Refinery & Exporter" @selected(old('business_type') === 'Refinery & Exporter')>Refinery &amp; Exporter</option>
                    <option value="Trading Company" @selected(old('business_type') === 'Trading Company')>Trading Company</option>
                </select>
<<<<<<< HEAD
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
=======
            </div>
            <div><label class="form-label">{{ __('auth.legal_number_req') }}</label><input class="form-input font-mono-num" name="legal_number" value="{{ old('legal_number') }}" required placeholder="NIB-1234567890123"></div>
            <div><label class="form-label">{{ __('auth.public_email') }}</label><input class="form-input" type="email" name="business_email" value="{{ old('business_email') }}" placeholder="sales@perusahaan.co.id"></div>
            <div><label class="form-label">{{ __('auth.public_phone') }}</label><input class="form-input" name="business_phone" value="{{ old('business_phone') }}" placeholder="+62 721 555 889"></div>
            <div><label class="form-label">{{ __('auth.company_website') }}</label><input class="form-input" type="url" name="website" value="{{ old('website') }}" placeholder="https://perusahaan.co.id"></div>
            <div class="sm:col-span-2"><label class="form-label">{{ __('auth.company_address_req') }}</label><textarea class="form-textarea" name="address" required>{{ old('address') }}</textarea></div>
            <div class="sm:col-span-2"><label class="form-label">{{ __('auth.company_desc') }}</label><textarea class="form-textarea" name="description">{{ old('description') }}</textarea></div>

            <div class="sm:col-span-2 pt-4 mt-2 border-t border-border text-[12px] font-bold uppercase tracking-wider text-primary-700">{{ __('auth.step3_docs') }}</div>
            <div>
                <label class="form-label">{{ __('auth.doc_type_req') }}</label>
                <select class="form-select" name="document_type" required>
>>>>>>> e97a005 (update penampilan)
                    <option value="NIB">NIB (Nomor Induk Berusaha)</option>
                    <option value="SIUP">SIUP / Izin Usaha</option>
                    <option value="NPWP">NPWP Perusahaan</option>
                    <option value="Export License">Izin Ekspor / ET-CPO</option>
                    <option value="RSPO/ISPO">Sertifikat RSPO / ISPO</option>
                </select>
<<<<<<< HEAD
            </label>
            <label>Judul Dokumen *<input name="document_title" value="{{ old('document_title', 'NIB & Izin Usaha Eksportir') }}" required></label>
            <label class="full">Unggah Berkas Legalitas (PDF, JPG, PNG · Maks 5MB) *
                <input type="file" name="legality_document" accept=".pdf,.jpg,.jpeg,.png" required style="padding:8px;">
            </label>

            <button class="button button-primary" type="submit">Kirim Pendaftaran Eksportir</button>
        </form>
        <p style="margin-top:20px;padding-top:16px;border-top:1px solid var(--line);font-size:12px;">
            Sudah terdaftar? <a class="text-link" href="{{ route('login') }}">Masuk di sini →</a>
=======
            </div>
            <div><label class="form-label">{{ __('auth.doc_title_req') }}</label><input class="form-input" name="document_title" value="{{ old('document_title', 'NIB & Izin Usaha Eksportir') }}" required></div>
            <div class="sm:col-span-2">
                <label class="form-label">{{ __('auth.legality_file_req') }}</label>
                <input class="form-input py-2" type="file" name="legality_document" accept=".pdf,.jpg,.jpeg,.png" required>
            </div>

            <div class="sm:col-span-2 pt-2">
                <button class="btn btn-primary w-full" type="submit">{{ __('auth.register_exp_btn') }}</button>
            </div>
        </form>

        <p class="mt-5 pt-4 border-t border-border text-[13px] text-muted">
            {{ __('auth.have_account') }} <a class="text-link" href="{{ route('login') }}">{{ __('auth.login_here') }}</a>
>>>>>>> e97a005 (update penampilan)
        </p>
    </section>
</main>
@endsection
