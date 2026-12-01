@extends('layouts.public')

@section('content')
<style>
    .contact-wrap{display:grid;grid-template-columns:.9fr 1.1fr;gap:60px;padding:75px 0}
    .contact-form{display:grid;gap:15px;padding:30px;border:1px solid var(--line);background:white;border-radius:4px}
    .contact-form label{display:grid;gap:6px;color:var(--forest);font-size:12px;font-weight:750}
    .contact-form input,.contact-form textarea{width:100%;padding:11px 12px;border:1px solid var(--line);border-radius:4px;outline:0;color:var(--ink)}
    .contact-form textarea{min-height:120px;resize:vertical}
    .notice{padding:16px;border-left:3px solid var(--brass);background:#f1ede3;color:var(--muted);font-size:12px;line-height:1.7;margin-top:20px}
    @media(max-width:780px){.contact-wrap{grid-template-columns:1fr;gap:35px;padding:50px 0}}
</style>
<main class="container contact-wrap">
    <div>
        <p class="eyebrow">Contact PalmTrade</p>
        <h1 class="section-title">Hubungi Tim Operasional &amp; Verifikasi Marketplace.</h1>
        <p class="section-copy">Ajukan pertanyaan terkait onboarding eksportir, verifikasi legalitas perusahaan, atau kemitraan perdagangan komoditas sawit B2B.</p>
        <div class="notice">
            <strong>Alamat Trade Desk:</strong><br>
            Menara Palma Lt. 12, Jl. HR Rasuna Said, Jakarta Selatan, Indonesia<br>
            Email: trade@palmtrade.id · Telp: +62 21 5098 4410
        </div>
    </div>
    <div>
        @if(session('success'))
            <div class="alert-banner alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert-banner alert-danger">{{ $errors->first() }}</div>
        @endif
        <form class="contact-form" method="POST" action="{{ route('contact.store') }}">
            @csrf
            <label>Nama Lengkap *<input name="name" value="{{ old('name') }}" required placeholder="Nama Anda"></label>
            <label>Email Bisnis *<input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@perusahaan.com"></label>
            <label>Nama Perusahaan<input name="company_name" value="{{ old('company_name') }}" placeholder="PT / Ltd / Corp"></label>
            <label>Negara<input name="country" value="{{ old('country') }}" placeholder="Indonesia, Singapore, India..."></label>
            <label>Subjek<input name="subject" value="{{ old('subject') }}" placeholder="Pertanyaan Onboarding / RFQ / Kemitraan"></label>
            <label>Pesan *<textarea name="message" required placeholder="Tuliskan pertanyaan atau kebutuhan Anda...">{{ old('message') }}</textarea></label>
            <button class="button button-primary" type="submit">Kirim Pesan</button>
        </form>
    </div>
</main>
@endsection
