@extends('layouts.dashboard', ['title' => 'User Management', 'breadcrumb' => 'Admin / Users'])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Manajemen Pengguna</h1>
            <p class="page-subtitle">Kelola seluruh akun Buyer, Exporter, dan Administrator platform.</p>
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
                <thead><tr><th>Nama &amp; Email</th><th>Role</th><th>Perusahaan / Negara</th><th>Status</th><th>Ubah Status</th></tr></thead>
                <tbody>
                    @foreach($users as $u)
                        <tr>
                            <td><strong>{{ $u->name }}</strong><div style="font-size:11px;color:var(--muted);">{{ $u->email }}</div></td>
                            <td><span style="text-transform:uppercase;font-size:11px;font-weight:700;color:var(--forest);">{{ $u->role }}</span></td>
                            <td>{{ $u->business?->business_name ?? $u->company_name ?? '-' }}<div style="font-size:11px;color:var(--muted);">{{ $u->country }}</div></td>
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
