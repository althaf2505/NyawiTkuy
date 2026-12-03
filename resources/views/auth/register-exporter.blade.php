@extends('layouts.public')

@section('content')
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
                    <option value="Palm Oil Exporter" @selected(old('business_type') === 'Palm Oil Exporter')>Palm Oil Exporter</option>
                    <option value="Producer & Exporter" @selected(old('business_type') === 'Producer & Exporter')>Producer &amp; Exporter</option>
                    <option value="Refinery & Exporter" @selected(old('business_type') === 'Refinery & Exporter')>Refinery &amp; Exporter</option>
                    <option value="Trading Company" @selected(old('business_type') === 'Trading Company')>Trading Company</option>
                </select>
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
                    <option value="NIB">NIB (Nomor Induk Berusaha)</option>
                    <option value="SIUP">SIUP / Izin Usaha</option>
                    <option value="NPWP">NPWP Perusahaan</option>
                    <option value="Export License">Izin Ekspor / ET-CPO</option>
                    <option value="RSPO/ISPO">Sertifikat RSPO / ISPO</option>
                </select>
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
        </p>
    </section>
</main>
@endsection
