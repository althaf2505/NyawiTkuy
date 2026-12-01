@extends('layouts.dashboard', ['title' => 'Company & Product Documents', 'breadcrumb' => 'Exporter / Documents'])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Dokumen Legalitas &amp; Sertifikasi Produk</h1>
            <p class="page-subtitle">Unggah dokumen legalitas perusahaan (NIB, SIUP, NPWP) maupun dokumen mutu produk (COA, RSPO, MSDS) untuk verifikasi Admin.</p>
        </div>
    </div>

    <div class="grid-2" style="grid-template-columns:1fr 1.6fr;">
        <div class="card">
            <div class="card-header"><h2 class="card-title">Unggah Dokumen Baru</h2></div>
            <div class="card-body">
                <form method="POST" action="{{ route('exporter.documents.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Kategori Terkait *</label>
                        <select class="form-select" name="scope" id="docScope" onchange="document.getElementById('productSelectWrap').style.display = this.value === 'product' ? 'block' : 'none'">
                            <option value="business">Dokumen Perusahaan ({{ $business->business_name }})</option>
                            <option value="product">Dokumen Produk Tertentu</option>
                        </select>
                    </div>
                    <div class="form-group" id="productSelectWrap" style="display:none;">
                        <label class="form-label">Pilih Produk</label>
                        <select class="form-select" name="product_id">
                            <option value="">-- Pilih Produk --</option>
                            @foreach($products as $prod)
                                <option value="{{ $prod->id }}">{{ $prod->name }} ({{ $prod->sku }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jenis Dokumen *</label>
                        <select class="form-select" name="document_type" required>
                            <option value="NIB">NIB (Nomor Induk Berusaha)</option>
                            <option value="SIUP">SIUP / Izin Usaha</option>
                            <option value="NPWP">NPWP</option>
                            <option value="Export License">Izin Ekspor / ET-CPO</option>
                            <option value="COA">Certificate of Analysis (COA)</option>
                            <option value="RSPO">Sertifikat RSPO / ISPO</option>
                            <option value="MSDS">MSDS / Technical Data Sheet</option>
                            <option value="Halal">Sertifikat Halal</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Judul Dokumen *</label>
                        <input class="form-input" name="title" required placeholder="Contoh: Sertifikat RSPO 2026">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Catatan (Opsional)</label>
                        <textarea class="form-textarea" name="notes" style="min-height:68px;"></textarea>
                    </div>
                    <div class="form-group">
                        <label style="display:flex;align-items:center;gap:8px;font-size:12px;color:var(--forest);font-weight:700;">
                            <input type="checkbox" name="is_public" value="1">
                            Tampilkan di halaman publik setelah disetujui Admin
                        </label>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Berkas (PDF, JPG, PNG · Maks 5MB) *</label>
                        <input class="form-input" type="file" name="document_file" accept=".pdf,.jpg,.jpeg,.png" required>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%;">Unggah Dokumen</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h2 class="card-title">Daftar Dokumen Perusahaan &amp; Produk</h2></div>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Judul</th><th>Tipe &amp; Terkait</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @forelse($documents as $doc)
                            <tr>
                                <td>
                                    <strong>{{ $doc->title }}</strong>
                                    @if($doc->is_public)<div style="font-size:11px;color:var(--green);">Publik (jika disetujui)</div>@endif
                                    @if($doc->rejection_reason)<div style="font-size:11px;color:#c62828;">Alasan: {{ $doc->rejection_reason }}</div>@endif
                                </td>
                                <td>
                                    {{ $doc->document_type }}
                                    <div style="font-size:11px;color:var(--muted);">{{ $doc->product ? 'Produk: '.$doc->product->name : 'Legalitas Perusahaan' }}</div>
                                </td>
                                <td><x-status-badge :status="$doc->verification_status" /></td>
                                <td>
                                    <div style="display:flex;gap:6px;">
                                        <a href="{{ route('exporter.documents.download', $doc) }}" class="btn btn-secondary btn-sm">Unduh</a>
                                        <form method="POST" action="{{ route('exporter.documents.destroy', $doc) }}" onsubmit="return confirm('Hapus dokumen ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" style="text-align:center;color:var(--muted);">Belum ada dokumen diunggah.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($documents->hasPages())
                <div class="pagination-wrap">{{ $documents->links() }}</div>
            @endif
        </div>
    </div>
@endsection
