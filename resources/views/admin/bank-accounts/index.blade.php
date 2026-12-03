<<<<<<< HEAD
@extends('layouts.dashboard', ['title' => 'Bank Account Settings', 'breadcrumb' => 'Admin / Bank Accounts'])
=======
@extends('layouts.dashboard', ['title' => __('nav.bank_accounts'), 'breadcrumb' => __('common.role_admin').' / '.__('nav.bank_accounts')])
>>>>>>> e97a005 (update penampilan)

@section('content')
    <div class="page-header">
        <div>
<<<<<<< HEAD
            <h1 class="page-title">Pengaturan Rekening Tujuan Pembayaran</h1>
<<<<<<< HEAD
            <p class="page-subtitle">Kelola rekening bank resmi PalmTrade yang ditampilkan kepada Buyer saat melakukan pembayaran transfer manual.</p>
        </div>
    </div>

    <div class="grid-2" style="grid-template-columns:1fr 1.5fr;">
        <div class="card">
=======
            <p class="page-subtitle">Perubahan rekening aktif langsung disinkronkan ke halaman Order dan Invoice Buyer.</p>
        </div>
    </div>

    <div class="grid-2" style="grid-template-columns:1fr 1.6fr;">
        <div class="card" style="align-self:start;">
>>>>>>> 5b37df9 (Perbaikan)
            <div class="card-header"><h2 class="card-title">Tambah Rekening Bank</h2></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.bank-accounts.store') }}">
                    @csrf
                    <div class="form-group"><label class="form-label">Nama Bank *</label><input class="form-input" name="bank_name" required placeholder="Bank Mandiri (Persero) Tbk"></div>
                    <div class="form-group"><label class="form-label">Nomor Rekening *</label><input class="form-input" name="account_number" required placeholder="123-00-9988776-5"></div>
                    <div class="form-group"><label class="form-label">Atas Nama *</label><input class="form-input" name="account_holder" required placeholder="PT PalmTrade Escrow Indonesia"></div>
                    <div class="grid-2">
                        <div class="form-group"><label class="form-label">SWIFT Code</label><input class="form-input" name="swift_code" placeholder="BMRIIDJA"></div>
                        <div class="form-group"><label class="form-label">Mata Uang *</label><input class="form-input" name="currency" value="USD" maxlength="3" required></div>
                    </div>
                    <div class="form-group"><label class="form-label">Cabang</label><input class="form-input" name="branch" placeholder="Jakarta Sudirman"></div>
                    <div class="form-group"><label class="form-label">Instruksi Transfer</label><textarea class="form-textarea" name="instructions" style="min-height:66px;"></textarea></div>
                    <div class="form-group"><label style="display:flex;gap:8px;align-items:center;font-size:12px;font-weight:700;"><input type="checkbox" name="is_active" value="1" checked> Aktifkan Rekening</label></div>
                    <button type="submit" class="btn btn-primary" style="width:100%;">Simpan Rekening Bank</button>
=======
            <h1 class="page-title">{{ __('nav.bank_accounts') }}</h1>
            <p class="page-subtitle">{{ __('buyer.official_banks') }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[1fr_1.6fr] gap-5">
        <div class="card h-fit">
            <div class="card-header"><h2 class="card-title">{{ __('common.create') }}</h2></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.bank-accounts.store') }}">
                    @csrf
                    <div class="form-group"><label class="form-label">{{ __('payment.sender_bank') }} *</label><input class="form-input" name="bank_name" required placeholder="Bank Mandiri (Persero) Tbk"></div>
                    <div class="form-group"><label class="form-label">{{ __('admin.account_number') }} *</label><input class="form-input font-mono-num" name="account_number" required placeholder="123-00-9988776-5"></div>
                    <div class="form-group"><label class="form-label">{{ __('payment.sender_name') }} *</label><input class="form-input" name="account_holder" required placeholder="PT PalmTrade Escrow Indonesia"></div>
                    <div class="grid-2">
                        <div class="form-group"><label class="form-label">SWIFT</label><input class="form-input font-mono-num" name="swift_code" placeholder="BMRIIDJA"></div>
                        <div class="form-group"><label class="form-label">Currency *</label><input class="form-input font-mono-num" name="currency" value="USD" maxlength="3" required></div>
                    </div>
                    <div class="form-group"><label class="form-label">{{ __('admin.branch') }}</label><input class="form-input" name="branch" placeholder="Jakarta Sudirman"></div>
                    <div class="form-group"><label class="form-label">{{ __('common.notes') }}</label><textarea class="form-textarea" name="instructions"></textarea></div>
                    <div class="form-group"><label class="flex gap-2 items-center text-[13px] font-semibold cursor-pointer"><input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 accent-primary-700"> {{ pt_status('active') }}</label></div>
                    <button type="submit" class="btn btn-primary w-full">{{ __('common.save') }}</button>
>>>>>>> e97a005 (update penampilan)
                </form>
            </div>
        </div>

        <div class="card">
<<<<<<< HEAD
<<<<<<< HEAD
            <div class="card-header"><h2 class="card-title">Daftar Rekening Resmi</h2></div>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Bank &amp; SWIFT</th><th>Nomor Rekening</th><th>Mata Uang</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @foreach($bankAccounts as $bank)
                            <tr>
                                <td><strong>{{ $bank->bank_name }}</strong><div style="font-size:11px;color:var(--muted);">{{ $bank->swift_code ?? '-' }} · {{ $bank->branch }}</div></td>
                                <td><strong>{{ $bank->account_number }}</strong><div style="font-size:11px;color:var(--muted);">a.n. {{ $bank->account_holder }}</div></td>
                                <td>{{ $bank->currency }}</td>
                                <td><x-status-badge :status="$bank->is_active ? 'approved' : 'inactive'" /></td>
                                <td>
                                    <form method="POST" action="{{ route('admin.bank-accounts.destroy', $bank) }}" onsubmit="return confirm('Hapus/nonaktifkan rekening ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
=======
            <div class="card-header"><h2 class="card-title">Daftar &amp; Pengeditan Rekening Resmi</h2></div>
            <div class="card-body">
                @forelse($bankAccounts as $bank)
                    <div style="border:1px solid var(--line);border-radius:6px;padding:14px;margin-bottom:12px;">
                        <form method="POST" action="{{ route('admin.bank-accounts.update', $bank) }}">
                            @csrf
                            @method('PUT')
                            <div class="grid-3" style="gap:10px;margin-bottom:10px;">
=======
            <div class="card-header"><h2 class="card-title">{{ __('nav.bank_accounts') }}</h2></div>
            <div class="card-body space-y-3">
                @forelse($bankAccounts as $bank)
                    <div class="border border-border rounded-[8px] p-4">
                        <form method="POST" action="{{ route('admin.bank-accounts.update', $bank) }}">
                            @csrf
                            @method('PUT')
                            <div class="grid-3 gap-2.5 mb-3">
>>>>>>> e97a005 (update penampilan)
                                <div>
                                    <label class="form-label">Bank</label>
                                    <input class="form-input" name="bank_name" value="{{ $bank->bank_name }}" required>
                                </div>
                                <div>
<<<<<<< HEAD
                                    <label class="form-label">No. Rekening</label>
                                    <input class="form-input" name="account_number" value="{{ $bank->account_number }}" required>
                                </div>
                                <div>
                                    <label class="form-label">Atas Nama</label>
                                    <input class="form-input" name="account_holder" value="{{ $bank->account_holder }}" required>
                                </div>
                            </div>
                            <div class="grid-3" style="gap:10px;margin-bottom:10px;">
                                <div>
                                    <label class="form-label">SWIFT</label>
                                    <input class="form-input" name="swift_code" value="{{ $bank->swift_code }}">
                                </div>
                                <div>
                                    <label class="form-label">Cabang</label>
                                    <input class="form-input" name="branch" value="{{ $bank->branch }}">
                                </div>
                                <div>
                                    <label class="form-label">Mata Uang</label>
                                    <input class="form-input" name="currency" value="{{ $bank->currency }}" maxlength="3" required>
                                </div>
                            </div>
                            <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;">
                                <label style="display:flex;gap:6px;align-items:center;font-size:12px;font-weight:700;color:var(--forest);">
                                    <input type="checkbox" name="is_active" value="1" @checked($bank->is_active)>
                                    Aktif untuk Buyer
                                    <x-status-badge :status="$bank->is_active ? 'approved' : 'inactive'" />
                                </label>
                                <div style="display:flex;gap:8px;">
                                    <button type="submit" class="btn btn-secondary btn-sm">Simpan Perubahan</button>
                                </div>
                            </div>
                        </form>
                        <form method="POST" action="{{ route('admin.bank-accounts.destroy', $bank) }}" style="margin-top:8px;" onsubmit="return confirm('Hapus/nonaktifkan rekening ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus / Nonaktifkan</button>
                        </form>
                    </div>
                @empty
                    <p style="color:var(--muted);">Belum ada rekening bank terdaftar.</p>
                @endforelse
>>>>>>> 5b37df9 (Perbaikan)
=======
                                    <label class="form-label">{{ __('admin.account_number') }}</label>
                                    <input class="form-input font-mono-num" name="account_number" value="{{ $bank->account_number }}" required>
                                </div>
                                <div>
                                    <label class="form-label">{{ __('payment.sender_name') }}</label>
                                    <input class="form-input" name="account_holder" value="{{ $bank->account_holder }}" required>
                                </div>
                            </div>
                            <div class="grid-3 gap-2.5 mb-3">
                                <div>
                                    <label class="form-label">SWIFT</label>
                                    <input class="form-input font-mono-num" name="swift_code" value="{{ $bank->swift_code }}">
                                </div>
                                <div>
                                    <label class="form-label">{{ __('admin.branch') }}</label>
                                    <input class="form-input" name="branch" value="{{ $bank->branch }}">
                                </div>
                                <div>
                                    <label class="form-label">Currency</label>
                                    <input class="form-input font-mono-num" name="currency" value="{{ $bank->currency }}" maxlength="3" required>
                                </div>
                            </div>
                            <div class="flex justify-between items-center gap-3 flex-wrap">
                                <label class="flex gap-2 items-center text-[13px] font-semibold text-ink cursor-pointer">
                                    <input type="checkbox" name="is_active" value="1" @checked($bank->is_active) class="w-4 h-4 accent-primary-700">
                                    <span>{{ pt_status('active') }}</span>
                                    <x-status-badge :status="$bank->is_active ? 'approved' : 'inactive'" />
                                </label>
                                <button type="submit" class="btn btn-secondary btn-sm">{{ __('common.save') }}</button>
                            </div>
                        </form>
                        <form method="POST" action="{{ route('admin.bank-accounts.destroy', $bank) }}" class="mt-2.5" onsubmit="return confirm('{{ __('common.confirm_delete') }}')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">{{ __('common.delete') }}</button>
                        </form>
                    </div>
                @empty
                    <p class="text-muted">{{ __('common.no_records') }}</p>
                @endforelse
>>>>>>> e97a005 (update penampilan)
            </div>
        </div>
    </div>
@endsection
