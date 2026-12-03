<<<<<<< HEAD
@extends('layouts.dashboard', ['title' => 'Admin Settings', 'breadcrumb' => 'Admin / Settings'])
=======
@extends('layouts.dashboard', ['title' => __('nav.settings'), 'breadcrumb' => __('common.role_admin').' / '.__('nav.settings')])
>>>>>>> e97a005 (update penampilan)

@section('content')
    <div class="page-header">
        <div>
<<<<<<< HEAD
            <h1 class="page-title">Pengaturan Akun Administrator</h1>
            <p class="page-subtitle">Kelola profil pengelola platform dan keamanan kata sandi.</p>
=======
            <h1 class="page-title">{{ __('nav.settings') }}</h1>
            <p class="page-subtitle">{{ __('admin.dashboard_subtitle') }}</p>
>>>>>>> e97a005 (update penampilan)
        </div>
    </div>

    <div class="grid-2">
        <div class="card">
<<<<<<< HEAD
            <div class="card-header"><h2 class="card-title">Profil Administrator</h2></div>
=======
            <div class="card-header"><h2 class="card-title">{{ __('common.role_admin') }}</h2></div>
>>>>>>> e97a005 (update penampilan)
            <div class="card-body">
                <form method="POST" action="{{ route('admin.profile.update') }}">
                    @csrf
                    @method('PUT')
<<<<<<< HEAD
                    <div class="form-group"><label class="form-label">Nama Lengkap *</label><input class="form-input" name="name" value="{{ old('name', $user->name) }}" required></div>
                    <div class="form-group"><label class="form-label">Email</label><input class="form-input" value="{{ $user->email }}" disabled></div>
                    <div class="form-group"><label class="form-label">Organisasi</label><input class="form-input" name="company_name" value="{{ old('company_name', $user->company_name) }}"></div>
                    <div class="grid-2">
                        <div class="form-group"><label class="form-label">Negara</label><input class="form-input" name="country" value="{{ old('country', $user->country) }}"></div>
                        <div class="form-group"><label class="form-label">Telepon</label><input class="form-input" name="phone" value="{{ old('phone', $user->phone) }}"></div>
                    </div>
                    <div class="form-group"><label class="form-label">Alamat</label><textarea class="form-textarea" name="business_address">{{ old('business_address', $user->business_address) }}</textarea></div>
                    <button type="submit" class="btn btn-primary">Simpan Profil</button>
=======
                    <div class="form-group"><label class="form-label">{{ __('auth.pic_name') }}</label><input class="form-input" name="name" value="{{ old('name', $user->name) }}" required></div>
                    <div class="form-group"><label class="form-label">{{ __('auth.email') }}</label><input class="form-input bg-surface-subtle" value="{{ $user->email }}" disabled></div>
                    <div class="form-group"><label class="form-label">{{ __('public.contact_company') }}</label><input class="form-input" name="company_name" value="{{ old('company_name', $user->company_name) }}"></div>
                    <div class="grid-2">
                        <div class="form-group"><label class="form-label">{{ __('exporter.country') }}</label><input class="form-input" name="country" value="{{ old('country', $user->country) }}"></div>
                        <div class="form-group"><label class="form-label">{{ __('exporter.business_phone') }}</label><input class="form-input" name="phone" value="{{ old('phone', $user->phone) }}"></div>
                    </div>
                    <div class="form-group"><label class="form-label">{{ __('exporter.address') }}</label><textarea class="form-textarea" name="business_address">{{ old('business_address', $user->business_address) }}</textarea></div>
                    <button type="submit" class="btn btn-primary">{{ __('common.save') }}</button>
>>>>>>> e97a005 (update penampilan)
                </form>
            </div>
        </div>

        <div class="card">
<<<<<<< HEAD
            <div class="card-header"><h2 class="card-title">Ubah Kata Sandi</h2></div>
=======
            <div class="card-header"><h2 class="card-title">{{ __('buyer.security_password') }}</h2></div>
>>>>>>> e97a005 (update penampilan)
            <div class="card-body">
                <form method="POST" action="{{ route('admin.profile.password') }}">
                    @csrf
                    @method('PUT')
<<<<<<< HEAD
                    <div class="form-group"><label class="form-label">Kata Sandi Saat Ini</label><input class="form-input" type="password" name="current_password" required></div>
                    <div class="form-group"><label class="form-label">Kata Sandi Baru</label><input class="form-input" type="password" name="password" required></div>
                    <div class="form-group"><label class="form-label">Konfirmasi Kata Sandi Baru</label><input class="form-input" type="password" name="password_confirmation" required></div>
                    <button type="submit" class="btn btn-secondary">Perbarui Kata Sandi</button>
=======
                    <div class="form-group"><label class="form-label">{{ __('buyer.current_password') }}</label><input class="form-input" type="password" name="current_password" required></div>
                    <div class="form-group"><label class="form-label">{{ __('buyer.new_password') }}</label><input class="form-input" type="password" name="password" required></div>
                    <div class="form-group"><label class="form-label">{{ __('buyer.confirm_new_password') }}</label><input class="form-input" type="password" name="password_confirmation" required></div>
                    <button type="submit" class="btn btn-secondary">{{ __('buyer.update_password_btn') }}</button>
>>>>>>> e97a005 (update penampilan)
                </form>
            </div>
        </div>
    </div>
@endsection
