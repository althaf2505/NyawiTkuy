@extends('layouts.dashboard', ['breadcrumb' => 'Sales Representative', 'title' => 'Manajemen Sales Representative'])

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Manajemen Sales Representative</h1>
        <p class="page-subtitle">Kelola staf koordinator penjualan & monitoring transaksi komoditas ekspor.</p>
    </div>
</div>

<div class="grid-2" style="align-items:flex-start;">
    <!-- Create form -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">+ Daftarkan Sales Representative Baru</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.sales-representatives.store') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label">Nama Lengkap Koordinator *</label>
                    <input class="form-input" name="name" required value="{{ old('name') }}" placeholder="cth. Budi Santoso">
                    @error('name') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Email Perusahaan Resmi *</label>
                    <input type="email" class="form-input" name="email" required value="{{ old('email') }}" placeholder="budi.sales@palmtrade.demo">
                    @error('email') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label">Kata Sandi (Min 12 Karakter) *</label>
                        <input type="password" class="form-input" name="password" required>
                        @error('password') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Konfirmasi Kata Sandi *</label>
                        <input type="password" class="form-input" name="password_confirmation" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Nomor Telepon / WhatsApp Kerja</label>
                    <input class="form-input" name="phone" value="{{ old('phone') }}" placeholder="+62812...">
                    @error('phone') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div style="background:var(--ivory); border:1px solid var(--line); border-radius:6px; padding:12px; margin-bottom:16px; font-size:12px; color:var(--muted); line-height:1.5;">
                    Sales Representative hanya memiliki hak akses monitoring & koordinasi transaksi. Tidak memiliki wewenang verifikasi pembayaran, perubahan harga, atau penghapusan data.
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%">+ Buat Akun Sales Representative</button>
            </form>
        </div>
    </div>

    <!-- Accounts list -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">Daftar Akun Sales Representative Aktif</span>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Koordinator</th>
                        <th>Kontak</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($representatives as $representative)
                        <tr>
                            <td>
                                <strong style="color:var(--forest)">{{ $representative->name }}</strong>
                                <div style="font-size:11px; color:var(--muted)">{{ $representative->email }}</div>
                            </td>
                            <td>{{ $representative->phone ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $representative->is_active ? 'badge-accepted' : 'badge-rejected' }}">
                                    {{ $representative->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td>
                                <div style="display:flex; flex-direction:column; gap:6px;">
                                    <form method="POST" action="{{ route('admin.sales-representatives.update', $representative) }}">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="name" value="{{ $representative->name }}">
                                        <input type="hidden" name="email" value="{{ $representative->email }}">
                                        <input type="hidden" name="company_name" value="{{ $representative->company_name }}">
                                        <input type="hidden" name="country" value="{{ $representative->country }}">
                                        <input type="hidden" name="phone" value="{{ $representative->phone }}">
                                        <input type="hidden" name="is_active" value="{{ $representative->is_active ? 0 : 1 }}">
                                        <button type="submit" class="btn btn-secondary btn-sm" style="width:100%;">
                                            {{ $representative->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>

                                    <details style="font-size:12px;">
                                        <summary style="cursor:pointer; color:var(--green); font-weight:600;">Edit Detail</summary>
                                        <form method="POST" action="{{ route('admin.sales-representatives.update', $representative) }}" style="margin-top:8px; padding:10px; background:var(--ivory); border-radius:4px;">
                                            @csrf
                                            @method('PUT')
                                            <div style="margin-bottom:6px;">
                                                <input class="form-input" style="padding:6px 10px; font-size:12px;" name="name" value="{{ $representative->name }}" required placeholder="Nama">
                                            </div>
                                            <div style="margin-bottom:6px;">
                                                <input class="form-input" style="padding:6px 10px; font-size:12px;" name="email" type="email" value="{{ $representative->email }}" required placeholder="Email">
                                            </div>
                                            <div style="margin-bottom:6px;">
                                                <input class="form-input" style="padding:6px 10px; font-size:12px;" name="phone" value="{{ $representative->phone }}" placeholder="Telepon">
                                            </div>
                                            <input type="hidden" name="is_active" value="{{ $representative->is_active ? 1 : 0 }}">
                                            <button type="submit" class="btn btn-primary btn-sm" style="width:100%;">Simpan</button>
                                        </form>
                                    </details>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align:center; padding:30px; color:var(--muted);">Belum ada sales representative terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($representatives, 'links'))
            <div style="padding:16px;">{{ $representatives->links() }}</div>
        @endif
    </div>
</div>
@endsection
