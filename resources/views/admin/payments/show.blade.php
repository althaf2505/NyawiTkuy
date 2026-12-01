@extends('layouts.dashboard', ['title' => $payment->payment_number, 'breadcrumb' => 'Admin / Payments / ' . $payment->payment_number])

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Verifikasi Pembayaran {{ $payment->payment_number }}</h1>
            <p class="page-subtitle">Order {{ $payment->order->order_number }} · Buyer: {{ $payment->buyer->company_name ?? $payment->buyer->name }}</p>
        </div>
        <div style="display:flex;gap:8px;align-items:center;">
            <x-status-badge :status="$payment->payment_status" />
            <a href="{{ route('admin.payments.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
        </div>
    </div>

    <div class="grid-2">
        <div class="card">
            <div class="card-header"><h2 class="card-title">Rincian Transfer &amp; Tagihan</h2></div>
            <div class="card-body">
                <div style="display:grid;gap:10px;font-size:13px;">
                    <div><strong>Total Tagihan Order:</strong> {{ $payment->order->currency }} {{ number_format((float)$payment->order->total_price, 2) }}</div>
                    <div><strong>Nominal Ditransfer:</strong> <strong style="color:var(--forest);font-size:15px;">{{ $payment->currency }} {{ number_format((float)$payment->amount, 2) }}</strong></div>
                    <div><strong>Metode:</strong> {{ $payment->payment_method }}</div>
                    <div><strong>Rekening Tujuan:</strong> {{ $payment->bankAccount ? $payment->bankAccount->bank_name . ' — ' . $payment->bankAccount->account_number : '-' }}</div>
                    <div><strong>Bank Pengirim:</strong> {{ $payment->bank_name }} (a.n. {{ $payment->account_name }})</div>
                    <div><strong>No. Referensi / SWIFT:</strong> {{ $payment->reference_number ?? '-' }}</div>
                    <div><strong>Tanggal Transfer:</strong> {{ $payment->payment_date->format('d M Y') }}</div>
                    <div><strong>Catatan Buyer:</strong> {{ $payment->notes ?? '-' }}</div>
                </div>
                <div style="margin-top:18px;">
                    <a href="{{ route('admin.payments.proof', $payment) }}" class="btn btn-secondary">Unduh / Lihat Bukti Transfer ↓</a>
                </div>
            </div>
        </div>

        <div class="card" style="align-self:start;">
            <div class="card-header"><h2 class="card-title">Keputusan Verifikasi Admin</h2></div>
            <div class="card-body">
                @if(in_array($payment->payment_status, ['pending', 'waiting_verification'], true))
                    <form method="POST" action="{{ route('admin.payments.verify', $payment) }}" style="margin-bottom:18px;">
                        @csrf
                        <input type="hidden" name="action" value="verify">
                        <button type="submit" class="btn btn-primary" style="width:100%;">Setujui &amp; Verifikasi Pembayaran ✓</button>
                    </form>

                    <form method="POST" action="{{ route('admin.payments.verify', $payment) }}" style="border-top:1px solid var(--line);padding-top:16px;">
                        @csrf
                        <input type="hidden" name="action" value="reject">
                        <div class="form-group">
                            <label class="form-label">Alasan Penolakan (Wajib jika ditolak) *</label>
                            <textarea class="form-textarea" name="rejection_reason" required placeholder="Contoh: Nominal transfer tidak sesuai invoice atau bukti transfer buram..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-danger" style="width:100%;">Tolak Pembayaran</button>
                    </form>
                @else
                    <p style="font-size:13px;color:var(--muted);">
                        Pembayaran ini telah diproses dengan status <strong>{{ $payment->payment_status }}</strong>
                        @if($payment->verified_at) pada {{ $payment->verified_at->format('d M Y H:i') }} oleh {{ $payment->verifier?->name }} @endif.
                    </p>
                    @if($payment->rejection_reason)
                        <div class="alert alert-danger" style="margin-top:12px;"><span>Alasan: {{ $payment->rejection_reason }}</span></div>
                    @endif
                @endif
            </div>
        </div>
    </div>
@endsection
