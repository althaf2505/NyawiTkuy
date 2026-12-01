@extends('layouts.dashboard', ['title' => $business->business_name, 'breadcrumb' => 'Admin / Exporters / ' . $business->business_name])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ $business->business_name }}</h1>
            <p class="page-subtitle">{{ $business->business_type }} · {{ $business->country }} · PIC: {{ $business->user->name }} ({{ $business->user->email }})</p>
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
                <div class="card-header"><h2 class="card-title">Dokumen Legalitas Perusahaan</h2></div>
                <div class="card-body">
                    @forelse($business->documents as $doc)
                        <div style="border:1px solid var(--line);border-radius:6px;padding:14px;margin-bottom:10px;">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                                <div>
                                    <strong>{{ $doc->title }}</strong>
                                    <div style="font-size:11px;color:var(--muted);">{{ $doc->document_type }}</div>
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
                                        <button type="submit" class="btn btn-primary btn-sm">Setujui Dokumen</button>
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
        </div>
    </div>
@endsection
