<<<<<<< HEAD
@extends('layouts.dashboard', ['title' => 'Create Inquiry', 'breadcrumb' => 'Buyer / Inquiries / Create'])
=======
@extends('layouts.dashboard', ['title' => __('rfq.create_title'), 'breadcrumb' => __('common.role_buyer').' / '.__('nav.my_inquiries').' / '.__('common.create')])
>>>>>>> e97a005 (update penampilan)

@section('content')
    <div class="page-header">
        <div>
<<<<<<< HEAD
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
=======
            <h1 class="page-title">{{ __('rfq.create_title') }}</h1>
            <p class="page-subtitle">{{ __('rfq.create_subtitle') }}</p>
        </div>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">{{ __('buyer.back_to_catalog') }}</a>
    </div>

    <div class="card max-w-[780px]">
        <div class="card-body">
            @if($selectedProduct)
                <div class="p-4 bg-primary-100 border border-border rounded-[8px] mb-5">
                    <div class="text-[11px] font-bold text-primary-900 uppercase tracking-wider">{{ __('buyer.selected_product') }}</div>
                    <strong class="text-ink text-[16px] block mt-0.5">{{ $selectedProduct->name }}</strong>
                    <div class="text-[13px] text-muted mt-1">
                        {{ __('nav.exporters') }}: <strong class="text-ink">{{ $selectedProduct->exporter->business_name }}</strong> ·
                        {{ __('product.indicative_price') }}: <strong class="font-mono-num text-ink">{{ pt_money($selectedProduct->price, $selectedProduct->currency, $selectedProduct->price_unit) }}</strong> ·
                        {{ __('product.moq') }}: <strong class="font-mono-num text-ink">{{ pt_number($selectedProduct->moq) }} {{ $selectedProduct->price_unit }}</strong>
>>>>>>> e97a005 (update penampilan)
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('buyer.inquiries.store') }}">
                @csrf
                <div class="form-group">
<<<<<<< HEAD
                    <label class="form-label">Pilih Produk &amp; Perusahaan Eksportir *</label>
                    <select class="form-select" name="product_id" required>
                        <option value="">-- Pilih Produk --</option>
                        @foreach($products as $prod)
                            <option value="{{ $prod->id }}" @selected(old('product_id', $selectedProduct?->id) == $prod->id)>
                                {{ $prod->name }} — {{ $prod->exporter->business_name }} (MOQ {{ rtrim(rtrim(number_format((float)$prod->moq, 2), '0'), '.') }} {{ $prod->price_unit }} · {{ $prod->formatted_price }})
=======
                    <label class="form-label">{{ __('buyer.select_product_exporter') }}</label>
                    <select class="form-select" name="product_id" required>
                        <option value="">-- {{ __('rfq.product') }} --</option>
                        @foreach($products as $prod)
                            <option value="{{ $prod->id }}" @selected(old('product_id', $selectedProduct?->id) == $prod->id)>
                                {{ $prod->name }} — {{ $prod->exporter->business_name }} ({{ __('product.moq') }} {{ pt_number($prod->moq) }} {{ $prod->price_unit }} · {{ pt_money($prod->price, $prod->currency) }})
>>>>>>> e97a005 (update penampilan)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid-2">
                    <div class="form-group">
<<<<<<< HEAD
                        <label class="form-label">Kuantitas Permintaan *</label>
                        <input class="form-input" type="number" step="0.01" name="quantity" value="{{ old('quantity', $selectedProduct?->moq ?? 100) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Negara Tujuan Ekspor *</label>
=======
                        <label class="form-label">{{ __('rfq.quantity') }} *</label>
                        <input class="form-input" type="number" step="0.01" name="quantity" value="{{ old('quantity', $selectedProduct?->moq ?? 100) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('rfq.destination_country') }} *</label>
>>>>>>> e97a005 (update penampilan)
                        <input class="form-input" name="destination_country" value="{{ old('destination_country', auth()->user()->country) }}" required>
                    </div>
                </div>

                <div class="form-group">
<<<<<<< HEAD
                    <label class="form-label">Pelabuhan Tujuan (Destination Port)</label>
                    <input class="form-input" name="destination_port" value="{{ old('destination_port') }}" placeholder="Contoh: Port of Rotterdam / Nhava Sheva / Qingdao">
                </div>

                <div class="form-group">
                    <label class="form-label">Pesan / Kebutuhan Spesifikasi &amp; Packaging</label>
                    <textarea class="form-textarea" name="message" placeholder="Jelaskan target pengiriman, syarat Incoterms yang diinginkan, atau kebutuhan sertifikasi khusus...">{{ old('message') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">Kirim Inquiry ke Eksportir</button>
=======
                    <label class="form-label">{{ __('rfq.destination_port') }}</label>
                    <input class="form-input" name="destination_port" value="{{ old('destination_port') }}" placeholder="Port of Rotterdam / Nhava Sheva / Qingdao">
                </div>

                <div class="form-group">
                    <label class="form-label">{{ __('rfq.message') }}</label>
                    <textarea class="form-textarea" name="message" placeholder="{{ __('buyer.rfq_message_ph') }}">{{ old('message') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">{{ __('rfq.submit') }}</button>
>>>>>>> e97a005 (update penampilan)
            </form>
        </div>
    </div>
@endsection
