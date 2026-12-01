@extends('layouts.public')

@section('content')
<style>
    .auth-page{display:grid;place-items:center;padding:52px 0}
    .auth-card{width:min(100%,660px);padding:36px;border:1px solid var(--line);background:white;border-radius:4px}
    .auth-card h1{margin:10px 0 8px;color:var(--forest);font:400 36px/1.05 var(--serif);letter-spacing:-.04em}
    .auth-card>p{margin:0 0 24px;color:var(--muted);font-size:13px;line-height:1.7}
    .auth-form{display:grid;grid-template-columns:1fr 1fr;gap:15px}
    .auth-form label{display:grid;gap:6px;color:var(--forest);font-size:12px;font-weight:750}
    .auth-form label.full{grid-column:1/-1}
    .auth-form input,.auth-form textarea{width:100%;padding:10px 12px;border:1px solid var(--line);border-radius:4px;outline:none}
    .auth-form input{height:44px}
    .auth-form textarea{min-height:84px;resize:vertical}
    .field-error{margin:0;color:#b71c1c;font-size:11px}
    .auth-form button{grid-column:1/-1}
    .auth-note{margin-top:20px;padding-top:16px;border-top:1px solid var(--line);font-size:12px}
    @media(max-width:560px){.auth-card{padding:24px}.auth-form{grid-template-columns:1fr}}
</style>
<main class="container auth-page">
    <section class="auth-card">
        <p class="eyebrow">Registrasi Buyer / Importir</p>
        <h1>Daftar Sebagai Buyer.</h1>
        <p>Buat akun Buyer untuk mengirim Request for Quotation (RFQ), bernegosiasi harga dengan eksportir, dan mengelola pesanan ekspor. Tidak diperlukan persetujuan manual Admin—cukup verifikasi email Anda.</p>

        <form class="auth-form" method="POST" action="{{ route('register') }}">
            @csrf
            <input type="hidden" name="redirect_to" value="{{ old('redirect_to', request()->query('redirect_to')) }}">
            <label>
                Nama Lengkap PIC *
                <input name="name" value="{{ old('name') }}" required placeholder="John Doe">
                @error('name')<small class="field-error">{{ $message }}</small>@enderror
            </label>
            <label>
                Email Bisnis *
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="procurement@company.com">
                @error('email')<small class="field-error">{{ $message }}</small>@enderror
            </label>
            <label>
                Nama Perusahaan Importir *
                <input name="company_name" value="{{ old('company_name') }}" required placeholder="Global Oils Pte Ltd">
                @error('company_name')<small class="field-error">{{ $message }}</small>@enderror
            </label>
            <label>
                Negara *
                <input name="country" value="{{ old('country') }}" required placeholder="Singapore, India, Netherlands...">
                @error('country')<small class="field-error">{{ $message }}</small>@enderror
            </label>
            <label>
                Nomor Telepon / WhatsApp *
                <input name="phone" value="{{ old('phone') }}" required placeholder="+65 8123 4567">
                @error('phone')<small class="field-error">{{ $message }}</small>@enderror
            </label>
            <label>
                Kata Sandi *
                <input type="password" name="password" required placeholder="Minimal 8 karakter">
                @error('password')<small class="field-error">{{ $message }}</small>@enderror
            </label>
            <label class="full">
                Konfirmasi Kata Sandi *
                <input type="password" name="password_confirmation" required placeholder="Ulangi kata sandi">
            </label>
            <label class="full">
                Alamat Perusahaan (Opsional)
                <textarea name="business_address" placeholder="Alamat lengkap kantor atau pelabuhan tujuan...">{{ old('business_address') }}</textarea>
            </label>
            <button class="button button-primary" type="submit">Daftar Akun Buyer</button>
        </form>
        <div class="auth-note">
            Sudah punya akun? <a class="text-link" href="{{ route('login', request()->only('redirect_to')) }}">Masuk di sini →</a> ·
            Ingin mendaftar sebagai perusahaan penjual? <a class="text-link" href="{{ route('register.exporter') }}">Daftar sebagai Exporter →</a>
        </div>
    </section>
</main>
@endsection
