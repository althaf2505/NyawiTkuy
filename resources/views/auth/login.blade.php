@extends('layouts.public')

@section('content')
<<<<<<< HEAD
<style>
    .auth-page{display:grid;min-height:calc(100vh - 76px);place-items:center;padding:52px 0}
    .auth-card{width:min(100%,490px);padding:36px;border:1px solid var(--line);background:white;border-radius:4px}
    .auth-card h1{margin:10px 0 8px;color:var(--forest);font:400 38px/1.05 var(--serif);letter-spacing:-.04em}
    .auth-card>p{margin:0 0 22px;color:var(--muted);font-size:13px;line-height:1.7}
    .auth-form{display:grid;gap:15px}
    .auth-form label{display:grid;gap:6px;color:var(--forest);font-size:12px;font-weight:750}
    .auth-form input{height:44px;width:100%;padding:0 12px;border:1px solid var(--line);border-radius:4px;outline:none}
    .auth-form input:focus{border-color:var(--green)}
    .auth-error{margin:0 0 12px;padding:10px 12px;background:#ffebee;border:1px solid #ffcdd2;color:#b71c1c;font-size:12px;border-radius:4px}
    .auth-note{margin-top:18px;padding-top:16px;border-top:1px solid var(--line);font-size:12px;line-height:1.7}
    .remember{display:flex!important;align-items:center;gap:8px;color:var(--muted)!important;font-weight:500!important}
    .remember input{width:15px;height:15px}
</style>
<main class="container auth-page">
    <section class="auth-card">
        <p class="eyebrow">PalmTrade Portal Access</p>
        <h1>Masuk ke PalmTrade.</h1>
        <p>Masuk menggunakan akun Buyer, Exporter, atau Administrator Anda.</p>

        @if(session('success'))
            <div class="alert-banner alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <p class="auth-error">{{ $errors->first() }}</p>
        @endif

        <form class="auth-form" method="POST" action="{{ route('login') }}">
=======
<main class="container-shell min-h-[calc(100vh-140px)] grid place-items-center py-12">
    <section class="card w-full max-w-[490px] p-8 mb-0">
        <p class="eyebrow">{{ __('auth.login_eyebrow') }}</p>
        <h1 class="mt-2 text-[28px] font-bold tracking-[-0.02em] text-ink">{{ __('auth.login_title') }}</h1>
        <p class="mt-1.5 mb-6 text-[14px] text-muted">{{ __('auth.login_subtitle') }}</p>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form class="space-y-4" method="POST" action="{{ route('login') }}">
>>>>>>> e97a005 (update penampilan)
            @csrf
            <div class="form-group mb-0">
                <label class="form-label">{{ __('auth.email') }}</label>
                <input class="form-input" type="email" name="email" value="{{ old('email') }}" autocomplete="email" placeholder="nama@perusahaan.com" required autofocus>
            </div>
            <div class="form-group mb-0">
                <label class="form-label">{{ __('auth.password') }}</label>
                <input class="form-input" type="password" name="password" autocomplete="current-password" placeholder="••••••••" required>
            </div>
            <label class="flex items-center gap-2 text-[13px] text-muted cursor-pointer">
                <input type="checkbox" name="remember" value="1" class="w-4 h-4 accent-primary-700">
                <span>{{ __('auth.remember') }}</span>
            </label>
<<<<<<< HEAD
            <label>
                Kata Sandi
                <input type="password" name="password" autocomplete="current-password" placeholder="••••••••" required>
            </label>
            <label class="remember">
                <input type="checkbox" name="remember" value="1">
                Ingat saya di perangkat ini
            </label>
            <button class="button button-primary" type="submit">Masuk ke Dashboard</button>
        </form>

        <div class="auth-note">
            Belum memiliki akun?<br>
            <a class="text-link" href="{{ route('register', request()->only('redirect_to')) }}">Daftar sebagai Buyer →</a> ·
            <a class="text-link" href="{{ route('register.exporter') }}">Daftar sebagai Exporter →</a>
        </div>

        <div class="auth-note" style="background:#f9f9f6;padding:12px;border-radius:4px;border:1px solid var(--line);">
            <strong>Akun Pengujian Seeder:</strong><br>
            • Admin: <code>admin@palmtrade.id</code> / <code>password</code><br>
            • Exporter 1: <code>lampung@palmtrade.id</code> / <code>password</code><br>
            • Exporter 2: <code>ivomas@palmtrade.id</code> / <code>password</code><br>
            • Exporter 3: <code>bumimadu@palmtrade.id</code> / <code>password</code><br>
            • Buyer: <code>buyer@palmtrade.id</code> / <code>password</code>
=======
            <button class="btn btn-primary w-full" type="submit">{{ __('auth.login_btn') }}</button>
        </form>

        <div class="mt-5 pt-4 border-t border-border text-[13px] text-muted leading-[1.8]">
            {{ __('auth.no_account') }}<br>
            <a class="text-link" href="{{ route('register', request()->only('redirect_to')) }}">{{ __('auth.register_buyer_link') }}</a> ·
            <a class="text-link" href="{{ route('register.exporter') }}">{{ __('auth.register_exporter_link') }}</a>
        </div>

        <div class="mt-4 p-3.5 rounded-[8px] bg-surface-subtle border border-border text-[12px] text-muted leading-[1.7]">
            <strong class="text-ink block mb-1">{{ __('auth.demo_accounts') }}:</strong>
            • {{ __('common.role_admin') }}: <code class="font-mono-num text-ink">admin@palmtrade.id</code> / <code class="font-mono-num text-ink">password</code><br>
            • {{ __('common.role_exporter') }} 1: <code class="font-mono-num text-ink">lampung@palmtrade.id</code> / <code class="font-mono-num text-ink">password</code><br>
            • {{ __('common.role_exporter') }} 2: <code class="font-mono-num text-ink">ivomas@palmtrade.id</code> / <code class="font-mono-num text-ink">password</code><br>
            • {{ __('common.role_exporter') }} 3: <code class="font-mono-num text-ink">bumimadu@palmtrade.id</code> / <code class="font-mono-num text-ink">password</code><br>
            • {{ __('common.role_buyer') }}: <code class="font-mono-num text-ink">buyer@palmtrade.id</code> / <code class="font-mono-num text-ink">password</code>
>>>>>>> e97a005 (update penampilan)
        </div>
    </section>
</main>
@endsection
