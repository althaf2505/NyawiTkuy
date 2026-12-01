@extends('layouts.public')

@section('content')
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
            @csrf
            <label>
                Alamat Email
                <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" placeholder="nama@perusahaan.com" required autofocus>
            </label>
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
        </div>
    </section>
</main>
@endsection
