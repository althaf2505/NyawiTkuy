@extends('layouts.dashboard', ['title' => 'Create Inquiry', 'breadcrumb' => 'Buyer / Inquiries / Create'])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Ajukan Request for Quotation (RFQ)</h1>
            <p class="page-subtitle">Inquiry dikirim langsung kepada perusahaan eksportir pemilik produk yang Anda pilih.</p>
        </div>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">← Kembali ke Katalog</a>
    </div>

    <div class="card" style="max-width:780px;">
        <div class="card-body">
            @if($selectedProduct)
                <div style="padding:14px;background:#f4f7f2;border:1px solid var(--line);border-radius:6px;margin-bottom:18px;">
                    <div style="font-size:11px;font-weight:800;color:var(--brass);text-transform:uppercase;">Produk &amp; Eksportir Dipilih</div>
                    <strong style="color:var(--forest);font-size:15px;">{{ $selectedProduct->name }}</strong>
                    <div style="font-size:12px;color:var(--muted);margin-top:4px;">
                        Eksportir: <strong>{{ $selectedProduct->exporter->business_name }}</strong> ·
                        Harga Indikatif: <strong>{{ $selectedProduct->formatted_price }}/{{ $selectedProduct->price_unit }}</strong> ·
                        MOQ: <strong>{{ rtrim(rtrim(number_format((float)$selectedProduct->moq, 2), '0'), '.') }} {{ $selectedProduct->price_unit }}</strong>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('buyer.inquiries.store') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label">Pilih Produk &amp; Perusahaan Eksportir *</label>
                    <select class="form-select" name="product_id" required>
                        <option value="">-- Pilih Produk --</option>
                        @foreach($products as $prod)
                            <option value="{{ $prod->id }}" @selected(old('product_id', $selectedProduct?->id) == $prod->id)>
                                {{ $prod->name }} — {{ $prod->exporter->business_name }} (MOQ {{ rtrim(rtrim(number_format((float)$prod->moq, 2), '0'), '.') }} {{ $prod->price_unit }} · {{ $prod->formatted_price }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label">Kuantitas Permintaan *</label>
                        <input class="form-input" type="number" step="0.01" name="quantity" value="{{ old('quantity', $selectedProduct?->moq ?? 100) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Negara Tujuan Ekspor *</label>
                        <input class="form-input" name="destination_country" value="{{ old('destination_country', auth()->user()->country) }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Pelabuhan Tujuan (Destination Port)</label>
                    <input class="form-input" name="destination_port" value="{{ old('destination_port') }}" placeholder="Contoh: Port of Rotterdam / Nhava Sheva / Qingdao">
                </div>

                <div class="form-group">
                    <label class="form-label">Pesan / Kebutuhan Spesifikasi &amp; Packaging</label>
                    <textarea class="form-textarea" name="message" placeholder="Jelaskan target pengiriman, syarat Incoterms yang diinginkan, atau kebutuhan sertifikasi khusus...">{{ old('message') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">Kirim Inquiry ke Eksportir</button>
            </form>
        </div>
    </div>
@endsection
