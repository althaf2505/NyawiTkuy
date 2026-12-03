@extends('layouts.public')

@section('content')
<<<<<<< HEAD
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
=======
<main class="container-shell grid place-items-center py-12">
    <section class="card w-full max-w-[680px] p-8 mb-0">
        <p class="eyebrow">{{ __('auth.register_buyer_eyebrow') }}</p>
        <h1 class="mt-2 text-[28px] font-bold tracking-[-0.02em] text-ink">{{ __('auth.register_buyer_title') }}</h1>
        <p class="mt-1.5 mb-6 text-[14px] text-muted leading-[1.65]">{{ __('auth.register_buyer_desc') }}</p>

        <form class="grid grid-cols-1 sm:grid-cols-2 gap-4" method="POST" action="{{ route('register') }}">
            @csrf
            <input type="hidden" name="redirect_to" value="{{ old('redirect_to', request()->query('redirect_to')) }}">
            <div>
                <label class="form-label">{{ __('auth.pic_name') }}</label>
                <input class="form-input" name="name" value="{{ old('name') }}" required placeholder="John Doe">
                @error('name')<small class="form-error">{{ $message }}</small>@enderror
            </div>
            <div>
                <label class="form-label">{{ __('auth.business_email_req') }}</label>
                <input class="form-input" type="email" name="email" value="{{ old('email') }}" required placeholder="procurement@company.com">
                @error('email')<small class="form-error">{{ $message }}</small>@enderror
            </div>
            <div>
                <label class="form-label">{{ __('auth.importer_company') }}</label>
                <input class="form-input" name="company_name" value="{{ old('company_name') }}" required placeholder="Global Oils Pte Ltd">
                @error('company_name')<small class="form-error">{{ $message }}</small>@enderror
            </div>
            <div>
                <label class="form-label">{{ __('auth.country_req') }}</label>
                <input class="form-input" name="country" value="{{ old('country') }}" required placeholder="Singapore, India, Netherlands...">
                @error('country')<small class="form-error">{{ $message }}</small>@enderror
            </div>
            <div>
                <label class="form-label">{{ __('auth.phone_req') }}</label>
                <input class="form-input" name="phone" value="{{ old('phone') }}" required placeholder="+65 8123 4567">
                @error('phone')<small class="form-error">{{ $message }}</small>@enderror
            </div>
            <div>
                <label class="form-label">{{ __('auth.password_req') }}</label>
                <input class="form-input" type="password" name="password" required placeholder="••••••••">
                @error('password')<small class="form-error">{{ $message }}</small>@enderror
            </div>
            <div class="sm:col-span-2">
                <label class="form-label">{{ __('auth.password_confirm_req') }}</label>
                <input class="form-input" type="password" name="password_confirmation" required placeholder="••••••••">
            </div>
            <div class="sm:col-span-2">
                <label class="form-label">{{ __('auth.company_address_opt') }}</label>
                <textarea class="form-textarea" name="business_address" placeholder="{{ __('exporter.address') }}...">{{ old('business_address') }}</textarea>
            </div>
            <div class="sm:col-span-2 pt-2">
                <button class="btn btn-primary w-full" type="submit">{{ __('auth.register_buyer_btn') }}</button>
            </div>
        </form>

        <div class="mt-5 pt-4 border-t border-border text-[13px] text-muted">
            {{ __('auth.have_account') }} <a class="text-link" href="{{ route('login', request()->only('redirect_to')) }}">{{ __('auth.login_here') }}</a> ·
            {{ __('auth.sell_as_exporter') }} <a class="text-link" href="{{ route('register.exporter') }}">{{ __('auth.register_exporter_link') }}</a>
>>>>>>> e97a005 (update penampilan)
        </div>
    </section>
</main>
@endsection
