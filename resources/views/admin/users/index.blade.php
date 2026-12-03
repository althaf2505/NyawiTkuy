@extends('layouts.dashboard', ['title' => 'User Management', 'breadcrumb' => 'Admin / Users'])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Manajemen Pengguna</h1>
<<<<<<< HEAD
            <p class="page-subtitle">Kelola seluruh akun Buyer, Exporter, dan Administrator platform.</p>
=======
            <p class="page-subtitle">Perubahan status pada akun Eksportir otomatis disinkronkan dengan Verifikasi Perusahaan dan Katalog Publik.</p>
>>>>>>> 5b37df9 (Perbaikan)
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;width:100%;">
                <input class="form-input" style="max-width:250px;" type="search" name="q" value="{{ $search }}" placeholder="Cari nama, email, perusahaan...">
                <select class="form-select" style="max-width:160px;" name="role">
                    <option value="">Semua Role</option>
                    <option value="exporter" @selected($role === 'exporter')>Exporter</option>
                    <option value="buyer" @selected($role === 'buyer')>Buyer</option>
                    <option value="admin" @selected($role === 'admin')>Admin</option>
                </select>
                <select class="form-select" style="max-width:160px;" name="status">
                    <option value="">Semua Status</option>
                    @foreach(['pending', 'approved', 'rejected', 'suspended'] as $st)
                        <option value="{{ $st }}" @selected($status === $st)>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table">
<<<<<<< HEAD
                <thead><tr><th>Nama &amp; Email</th><th>Role</th><th>Perusahaan / Negara</th><th>Status</th><th>Ubah Status</th></tr></thead>
=======
                <thead><tr><th>Nama &amp; Email</th><th>Role</th><th>Perusahaan &amp; Relasi</th><th>Status</th><th>Ubah Status</th></tr></thead>
>>>>>>> 5b37df9 (Perbaikan)
                <tbody>
                    @foreach($users as $u)
                        <tr>
                            <td><strong>{{ $u->name }}</strong><div style="font-size:11px;color:var(--muted);">{{ $u->email }}</div></td>
                            <td><span style="text-transform:uppercase;font-size:11px;font-weight:700;color:var(--forest);">{{ $u->role }}</span></td>
<<<<<<< HEAD
                            <td>{{ $u->business?->business_name ?? $u->company_name ?? '-' }}<div style="font-size:11px;color:var(--muted);">{{ $u->country }}</div></td>
=======
                            <td>
                                <strong>{{ $u->business?->business_name ?? $u->company_name ?? '-' }}</strong>
                                <div style="font-size:11px;color:var(--muted);">
                                    {{ $u->country }}
                                    @if($u->isExporter() && $u->business)
                                        · <a href="{{ route('admin.exporters.show', $u->business) }}" style="color:var(--green);font-weight:700;">Verifikasi Perusahaan ({{ $u->business->verification_status }})</a>
                                        · <a href="{{ route('admin.orders.index', ['exporter_id' => $u->business->id]) }}" style="color:var(--green);">{{ $u->business->orders_count }} Order</a>
                                    @elseif($u->isBuyer())
                                        · {{ $u->inquiries_count }} Inquiry · <a href="{{ route('admin.orders.index', ['buyer_id' => $u->id]) }}" style="color:var(--green);font-weight:700;">{{ $u->orders_count }} Order</a>
                                    @endif
                                </div>
                            </td>
>>>>>>> 5b37df9 (Perbaikan)
                            <td><x-status-badge :status="$u->status" /></td>
                            <td>
                                @if(! $u->isAdmin())
                                    <form method="POST" action="{{ route('admin.users.status', $u) }}" style="display:flex;gap:6px;">
                                        @csrf
                                        @method('PATCH')
                                        <select class="form-select" name="status" style="padding:4px 8px;font-size:12px;width:auto;">
                                            @foreach(['approved', 'pending', 'rejected', 'suspended'] as $st)
                                                <option value="{{ $st }}" @selected($u->status === $st)>{{ ucfirst($st) }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn btn-secondary btn-sm">Simpan</button>
                                    </form>
                                @else
                                    <span style="font-size:11px;color:var(--muted);">Protected</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div class="pagination-wrap">{{ $users->links() }}</div>
        @endif
    </div>
@endsection
