@extends('layouts.dashboard', ['title' => $business->business_name, 'breadcrumb' => 'Admin / Exporters / ' . $business->business_name])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ $business->business_name }}</h1>
<<<<<<< HEAD
            <p class="page-subtitle">{{ $business->business_type }} · {{ $business->country }} · PIC: {{ $business->user->name }} ({{ $business->user->email }})</p>
=======
            <p class="page-subtitle">{{ $business->business_type }} · {{ $business->country }} · PIC: {{ $business->user->name }} ({{ $business->user->email }}) · Status Akun: {{ strtoupper($business->user->status) }}</p>
>>>>>>> 5b37df9 (Perbaikan)
        </div>
        <div style="display:flex;gap:8px;align-items:center;">
            <x-status-badge :status="$business->verification_status" />
            <a href="{{ route('admin.exporters.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
        </div>
    </div>

    <div class="grid-2">
        <div>
            <div class="card">
                <div class="card-header"><h2 class="card-title">Identitas &amp; Legalitas Perusahaan</h2></div>
                <div class="card-body">
                    <div style="display:grid;gap:10px;font-size:13px;">
                        <div><strong>Nomor Legalitas:</strong> {{ $business->legal_number ?? '-' }}</div>
                        <div><strong>Email Bisnis:</strong> {{ $business->business_email ?? '-' }}</div>
                        <div><strong>Telepon Bisnis:</strong> {{ $business->business_phone ?? '-' }}</div>
                        <div><strong>Website:</strong> {{ $business->website ?? '-' }}</div>
                        <div><strong>Alamat:</strong> {{ $business->address }}</div>
                        <div><strong>Deskripsi:</strong> {{ $business->description ?? '-' }}</div>
                    </div>
                </div>
            </div>

            <div class="card">
<<<<<<< HEAD
                <div class="card-header"><h2 class="card-title">Dokumen Legalitas Perusahaan</h2></div>
=======
                <div class="card-header">
                    <h2 class="card-title">Dokumen Legalitas Perusahaan</h2>
                    <a href="{{ route('admin.documents.index', ['scope' => 'business']) }}" class="btn btn-secondary btn-sm">Menu Dokumen</a>
                </div>
>>>>>>> 5b37df9 (Perbaikan)
                <div class="card-body">
                    @forelse($business->documents as $doc)
                        <div style="border:1px solid var(--line);border-radius:6px;padding:14px;margin-bottom:10px;">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                                <div>
                                    <strong>{{ $doc->title }}</strong>
<<<<<<< HEAD
                                    <div style="font-size:11px;color:var(--muted);">{{ $doc->document_type }}</div>
=======
                                    <div style="font-size:11px;color:var(--muted);">{{ $doc->document_type }} {{ $doc->is_public ? '· Publik' : '' }}</div>
>>>>>>> 5b37df9 (Perbaikan)
                                </div>
                                <x-status-badge :status="$doc->verification_status" />
                            </div>
                            <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
                                <a href="{{ route('admin.documents.download', $doc) }}" class="btn btn-secondary btn-sm">Unduh Berkas ↓</a>
                                @if($doc->verification_status === 'pending')
                                    <form method="POST" action="{{ route('admin.documents.verify', $doc) }}">
                                        @csrf
                                        <input type="hidden" name="action" value="approve">
                                        <input type="hidden" name="is_public" value="1">
<<<<<<< HEAD
                                        <button type="submit" class="btn btn-primary btn-sm">Setujui Dokumen</button>
=======
                                        <button type="submit" class="btn btn-primary btn-sm">Setujui</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.documents.verify', $doc) }}" style="display:flex;gap:4px;">
                                        @csrf
                                        <input type="hidden" name="action" value="reject">
                                        <input class="form-input" style="padding:4px 8px;font-size:11px;width:140px;" name="rejection_reason" placeholder="Alasan tolak..." required>
                                        <button type="submit" class="btn btn-danger btn-sm">Tolak</button>
>>>>>>> 5b37df9 (Perbaikan)
                                    </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p style="font-size:13px;color:var(--muted);">Belum ada dokumen legalitas diunggah.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div>
            <div class="card">
                <div class="card-header"><h2 class="card-title">Keputusan Verifikasi Admin</h2></div>
                <div class="card-body">
                    @if($business->rejection_reason)
                        <div class="alert alert-danger" style="margin-bottom:16px;">
                            <span><strong>Alasan Penolakan/Suspensi Terakhir:</strong> {{ $business->rejection_reason }}</span>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.exporters.verify', $business) }}" style="margin-bottom:16px;">
                        @csrf
                        <input type="hidden" name="action" value="approve">
<<<<<<< HEAD
=======
                        <label style="display:flex;align-items:center;gap:8px;font-size:12px;margin-bottom:10px;color:var(--forest);font-weight:600;">
                            <input type="checkbox" name="approve_documents" value="1" checked>
                            Sekaligus setujui dokumen legalitas yang masih Pending
                        </label>
>>>>>>> 5b37df9 (Perbaikan)
                        <button type="submit" class="btn btn-primary" style="width:100%;">Setujui &amp; Aktifkan Eksportir ✓</button>
                    </form>

                    <form method="POST" action="{{ route('admin.exporters.verify', $business) }}" style="border-top:1px solid var(--line);padding-top:16px;">
                        @csrf
                        <div class="form-group">
                            <label class="form-label">Tindakan Penolakan / Suspensi</label>
                            <select class="form-select" name="action" required>
                                <option value="reject">Tolak Registrasi (Minta Perbaikan Dokumen)</option>
                                <option value="suspend">Tangguhkan Akun (Suspend)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Alasan Penolakan / Catatan (Wajib) *</label>
                            <textarea class="form-textarea" name="rejection_reason" required placeholder="Jelaskan dokumen yang kurang jelas atau ketidaksesuaian nomor legalitas..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-danger" style="width:100%;">Tolak / Tangguhkan Eksportir</button>
                    </form>
                </div>
            </div>
<<<<<<< HEAD
=======

            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Produk Perusahaan ({{ $business->products->count() }})</h2>
                    <a href="{{ route('admin.products.index', ['exporter_id' => $business->id]) }}" class="btn btn-secondary btn-sm">Lihat Semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table">
                        <thead><tr><th>Produk</th><th>Kategori</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse($business->products->take(5) as $prod)
                                <tr>
                                    <td><a href="{{ route('admin.products.show', $prod) }}" style="color:var(--green);font-weight:700;">{{ $prod->name }}</a></td>
                                    <td>{{ $prod->category?->name }}</td>
                                    <td><x-status-badge :status="$prod->verification_status" /></td>
                                </tr>
                            @empty
                                <tr><td colspan="3" style="text-align:center;color:var(--muted);">Belum ada produk diajukan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Order Terkait</h2>
                    <a href="{{ route('admin.orders.index', ['exporter_id' => $business->id]) }}" class="btn btn-secondary btn-sm">Lihat Semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table">
                        <thead><tr><th>Order</th><th>Buyer</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse($business->orders as $ord)
                                <tr>
                                    <td><a href="{{ route('admin.orders.show', $ord) }}" style="color:var(--green);font-weight:700;">{{ $ord->order_number }}</a></td>
                                    <td>{{ $ord->buyer->company_name ?? $ord->buyer->name }}</td>
                                    <td><x-status-badge :status="$ord->status" /></td>
                                </tr>
                            @empty
                                <tr><td colspan="3" style="text-align:center;color:var(--muted);">Belum ada order.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
>>>>>>> 5b37df9 (Perbaikan)
        </div>
    </div>
@endsection
