@extends('layouts.dashboard', ['title' => 'Bank Account Settings', 'breadcrumb' => 'Admin / Bank Accounts'])

@section('content')
    <div class="page-header">
        <div>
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
                </form>
            </div>
        </div>

        <div class="card">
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
                                <div>
                                    <label class="form-label">Bank</label>
                                    <input class="form-input" name="bank_name" value="{{ $bank->bank_name }}" required>
                                </div>
                                <div>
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
            </div>
        </div>
    </div>
@endsection
