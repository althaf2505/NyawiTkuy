@extends('layouts.public')

@section('content')
<<<<<<< HEAD
<main class="container" style="min-height:65vh;display:grid;place-items:center;padding:48px 0;">
    <section style="width:min(100%,540px);background:white;border:1px solid var(--line);padding:36px;border-radius:4px;">
        <p class="eyebrow">Aktivasi Akun Buyer</p>
        <h1 style="font-family:var(--serif);font-size:34px;font-weight:400;color:var(--forest);margin:10px 0;">Verifikasi Alamat Email Anda.</h1>
        <p style="color:var(--muted);font-size:13px;line-height:1.7;margin-bottom:20px;">
            Kami telah mengirimkan tautan aktivasi ke <strong>{{ auth()->user()->email }}</strong>. Silakan verifikasi email Anda untuk mengaktifkan pengiriman Inquiry (RFQ) dan manajemen pesanan.
        </p>

        @if(session('success'))
            <div class="alert-banner alert-success">{{ session('success') }}</div>
        @endif

        @if($localVerifyUrl)
            <div style="background:#f3f7f2;border:1px solid #c8e6c9;padding:16px;border-radius:4px;margin-bottom:20px;">
                <strong style="font-size:12px;color:var(--forest);display:block;margin-bottom:6px;">Mode Pengembangan Lokal (Laragon):</strong>
                <p style="font-size:12px;color:var(--muted);margin:0 0 12px;">Email dikirim ke log lokal. Anda dapat langsung mengklik tombol di bawah untuk menyelesaikan verifikasi email:</p>
                <a href="{{ $localVerifyUrl }}" class="button button-primary" style="width:100%;">Verifikasi Email Sekarang ✓</a>
            </div>
        @endif

        <div style="display:flex;gap:12px;flex-wrap:wrap;">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="button button-quiet">Kirim Ulang Tautan Verifikasi</button>
            </form>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="button button-quiet">Keluar</button>
=======
<main class="container-shell min-h-[65vh] grid place-items-center py-12">
    <section class="card w-full max-w-[540px] p-8 mb-0">
        <p class="eyebrow">{{ __('auth.verify_eyebrow') }}</p>
        <h1 class="mt-2 text-[28px] font-bold text-ink">{{ __('auth.verify_title') }}</h1>
        <p class="mt-2 mb-5 text-[14px] text-muted leading-[1.65]">
            {{ __('auth.verify_desc', ['email' => auth()->user()->email]) }}
        </p>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($localVerifyUrl)
            <div class="p-4 rounded-[8px] bg-primary-100 border border-border mb-5">
                <strong class="text-[13px] text-primary-900 block mb-1">{{ __('auth.verify_local_title') }}</strong>
                <p class="text-[13px] text-muted mb-3">{{ __('auth.verify_local_desc') }}</p>
                <a href="{{ $localVerifyUrl }}" class="btn btn-primary w-full">{{ __('auth.verify_now_btn') }}</a>
            </div>
        @endif

        <div class="flex flex-wrap gap-3">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="btn btn-secondary">{{ __('auth.resend_verify_btn') }}</button>
            </form>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-secondary">{{ __('common.logout') }}</button>
>>>>>>> e97a005 (update penampilan)
            </form>
        </div>
    </section>
</main>
@endsection
