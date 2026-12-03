@extends('layouts.dashboard', ['title' => $product->name, 'breadcrumb' => 'Admin / Products / ' . $product->name])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ $product->name }}</h1>
<<<<<<< HEAD
            <p class="page-subtitle">Eksportir: {{ $product->exporter->business_name }} · SKU: {{ $product->sku }}</p>
=======
            <p class="page-subtitle">Eksportir: <a href="{{ route('admin.exporters.show', $product->exporter) }}" style="color:var(--green);font-weight:700;">{{ $product->exporter->business_name }}</a> · SKU: {{ $product->sku }}</p>
>>>>>>> 5b37df9 (Perbaikan)
        </div>
        <div style="display:flex;gap:8px;align-items:center;">
            <x-status-badge :status="$product->verification_status" />
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
        </div>
    </div>

    <div class="grid-2">
        <div>
            <div class="card">
                <div class="card-header"><h2 class="card-title">Detail Informasi Produk</h2></div>
                <div class="card-body">
                    <div style="display:grid;gap:10px;font-size:13px;">
<<<<<<< HEAD
                        <div><strong>Kategori:</strong> {{ $product->category?->name }}</div>
=======
                        <div><strong>Kategori:</strong> {{ $product->category?->name }} ({{ $product->category?->is_active ? 'Aktif' : 'Nonaktif' }})</div>
>>>>>>> 5b37df9 (Perbaikan)
                        <div><strong>Harga Indikatif:</strong> {{ $product->formatted_price }} / {{ $product->price_unit }}</div>
                        <div><strong>MOQ:</strong> {{ number_format((float)$product->moq, 2) }} {{ $product->price_unit }}</div>
                        <div><strong>Kapasitas Produksi:</strong> {{ $product->production_capacity ?? '-' }} {{ $product->price_unit }}</div>
                        <div><strong>Packaging:</strong> {{ $product->packaging ?? '-' }}</div>
                        <div><strong>Origin / Target Countries:</strong> {{ $product->origin_country }} → {{ $product->target_countries ?? 'Global' }}</div>
                        <div><strong>Deskripsi:</strong><br>{{ $product->description }}</div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h2 class="card-title">Dokumen Produk</h2></div>
                <div class="card-body">
                    @forelse($product->documents as $doc)
<<<<<<< HEAD
                        <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 12px;border:1px solid var(--line);border-radius:4px;margin-bottom:8px;">
                            <div>
                                <strong>{{ $doc->title }}</strong>
                                <div style="font-size:11px;color:var(--muted);">{{ $doc->document_type }}</div>
                            </div>
                            <div style="display:flex;gap:6px;align-items:center;">
                                <x-status-badge :status="$doc->verification_status" />
                                <a href="{{ route('admin.documents.download', $doc) }}" class="btn btn-secondary btn-sm">Unduh</a>
=======
                        <div style="border:1px solid var(--line);border-radius:4px;padding:12px;margin-bottom:8px;">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                                <div>
                                    <strong>{{ $doc->title }}</strong>
                                    <div style="font-size:11px;color:var(--muted);">{{ $doc->document_type }}</div>
                                </div>
                                <x-status-badge :status="$doc->verification_status" />
                            </div>
                            <div style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;">
                                <a href="{{ route('admin.documents.download', $doc) }}" class="btn btn-secondary btn-sm">Unduh</a>
                                @if($doc->verification_status === 'pending')
                                    <form method="POST" action="{{ route('admin.documents.verify', $doc) }}">
                                        @csrf
                                        <input type="hidden" name="action" value="approve">
                                        <input type="hidden" name="is_public" value="1">
                                        <button type="submit" class="btn btn-primary btn-sm">Setujui</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.documents.verify', $doc) }}" style="display:flex;gap:4px;">
                                        @csrf
                                        <input type="hidden" name="action" value="reject">
                                        <input class="form-input" style="padding:4px 8px;font-size:11px;width:140px;" name="rejection_reason" placeholder="Alasan tolak..." required>
                                        <button type="submit" class="btn btn-danger btn-sm">Tolak</button>
                                    </form>
                                @endif
>>>>>>> 5b37df9 (Perbaikan)
                            </div>
                        </div>
                    @empty
                        <p style="font-size:13px;color:var(--muted);">Tidak ada dokumen khusus yang dilampirkan pada produk ini.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="card" style="align-self:start;">
            <div class="card-header"><h2 class="card-title">Keputusan Moderasi Produk</h2></div>
            <div class="card-body">
                @if($product->rejection_reason)
                    <div class="alert alert-danger" style="margin-bottom:16px;">
                        <span><strong>Alasan Penolakan:</strong> {{ $product->rejection_reason }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.products.moderate', $product) }}" style="margin-bottom:16px;">
                    @csrf
                    <input type="hidden" name="action" value="approve">
<<<<<<< HEAD
                    <button type="submit" class="btn btn-primary" style="width:100%;">Setujui &amp; Tayangkan di Katalog ✓</button>
                </form>

                <form method="POST" action="{{ route('admin.products.moderate', $product) }}" style="border-top:1px solid var(--line);padding-top:16px;">
=======
                    <label style="display:flex;align-items:center;gap:8px;font-size:12px;margin-bottom:10px;color:var(--forest);font-weight:600;">
                        <input type="checkbox" name="approve_documents" value="1" checked>
                        Sekaligus setujui dokumen produk yang masih Pending
                    </label>
                    <button type="submit" class="btn btn-primary" style="width:100%;">Setujui &amp; Tayangkan di Katalog ✓</button>
                </form>

                <form method="POST" action="{{ route('admin.products.moderate', $product) }}" style="border-top:1px solid var(--line);padding-top:16px;margin-bottom:16px;">
>>>>>>> 5b37df9 (Perbaikan)
                    @csrf
                    <input type="hidden" name="action" value="reject">
                    <div class="form-group">
                        <label class="form-label">Alasan Penolakan (Wajib jika ditolak) *</label>
                        <textarea class="form-textarea" name="rejection_reason" required placeholder="Jelaskan alasan penolakan produk..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-danger" style="width:100%;">Tolak Produk</button>
                </form>
<<<<<<< HEAD
=======

                <form method="POST" action="{{ route('admin.products.destroy', $product) }}" style="border-top:1px solid var(--line);padding-top:16px;" onsubmit="return confirm('Hapus produk ini secara permanen dari katalog?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-secondary" style="width:100%;color:#b71c1c;border-color:#ffcdd2;">Hapus Produk dari Platform</button>
                </form>
>>>>>>> 5b37df9 (Perbaikan)
            </div>
        </div>
    </div>
@endsection
