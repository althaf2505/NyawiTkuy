@props(['status'])

@php
<<<<<<< HEAD
    $normalized = strtolower((string) $status);
    $labels = [
        'pending' => 'Pending',
        'approved' => 'Approved',
        'rejected' => 'Rejected',
        'suspended' => 'Suspended',
        'inactive' => 'Inactive',
        'responded' => 'Quoted',
        'negotiating' => 'Negotiating',
        'accepted' => 'Accepted',
        'closed' => 'Closed',
        'sent' => 'Sent',
        'countered' => 'Countered',
        'superseded' => 'Superseded',
        'expired' => 'Expired',
        'pending_payment' => 'Pending Payment',
        'payment_review' => 'Payment Review',
        'processing' => 'Processing',
        'shipped' => 'Shipped',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
        'waiting_verification' => 'Waiting Verification',
        'verified' => 'Verified',
        'uploaded' => 'Uploaded',
        'customs_clearance' => 'Customs Clearance',
        'ready_to_ship' => 'Ready to Ship',
        'in_transit' => 'In Transit',
        'arrived' => 'Arrived',
    ];
    $colors = [
        'approved' => 'background:#e8f5e9;color:#1b5e20;border:1px solid #c8e6c9;',
        'accepted' => 'background:#e8f5e9;color:#1b5e20;border:1px solid #c8e6c9;',
        'verified' => 'background:#e8f5e9;color:#1b5e20;border:1px solid #c8e6c9;',
        'completed' => 'background:#e8f5e9;color:#1b5e20;border:1px solid #c8e6c9;',
        'pending' => 'background:#fff8e1;color:#8d6e00;border:1px solid #ffe082;',
        'pending_payment' => 'background:#fff3e0;color:#bf360c;border:1px solid #ffcc80;',
        'waiting_verification' => 'background:#fff3e0;color:#bf360c;border:1px solid #ffcc80;',
        'payment_review' => 'background:#fff3e0;color:#bf360c;border:1px solid #ffcc80;',
        'responded' => 'background:#e3f2fd;color:#0d47a1;border:1px solid #bbdefb;',
        'sent' => 'background:#e3f2fd;color:#0d47a1;border:1px solid #bbdefb;',
        'negotiating' => 'background:#f3e5f5;color:#6a1b9a;border:1px solid #e1bee7;',
        'countered' => 'background:#f3e5f5;color:#6a1b9a;border:1px solid #e1bee7;',
        'processing' => 'background:#e0f2f1;color:#004d40;border:1px solid #b2dfdb;',
        'customs_clearance' => 'background:#e0f2f1;color:#004d40;border:1px solid #b2dfdb;',
        'ready_to_ship' => 'background:#e0f2f1;color:#004d40;border:1px solid #b2dfdb;',
        'shipped' => 'background:#e0f7fa;color:#006064;border:1px solid #b2ebf2;',
        'in_transit' => 'background:#e0f7fa;color:#006064;border:1px solid #b2ebf2;',
        'arrived' => 'background:#e8f5e9;color:#2e7d32;border:1px solid #c8e6c9;',
        'rejected' => 'background:#ffebee;color:#b71c1c;border:1px solid #ffcdd2;',
        'suspended' => 'background:#ffebee;color:#b71c1c;border:1px solid #ffcdd2;',
        'cancelled' => 'background:#ffebee;color:#b71c1c;border:1px solid #ffcdd2;',
        'inactive' => 'background:#f5f5f5;color:#616161;border:1px solid #e0e0e0;',
        'superseded' => 'background:#f5f5f5;color:#616161;border:1px solid #e0e0e0;',
        'expired' => 'background:#f5f5f5;color:#616161;border:1px solid #e0e0e0;',
        'closed' => 'background:#f5f5f5;color:#616161;border:1px solid #e0e0e0;',
    ];
    $style = $colors[$normalized] ?? 'background:#f5f5f5;color:#424242;border:1px solid #e0e0e0;';
    $label = $labels[$normalized] ?? \Illuminate\Support\Str::headline($normalized);
@endphp

<span style="display:inline-flex;align-items:center;padding:3px 9px;border-radius:4px;font-size:11px;font-weight:700;letter-spacing:0.04em;text-transform:uppercase;white-space:nowrap;{{ $style }}">
    {{ $label }}
=======
    $normalized = strtolower(trim((string) $status));
    $classMap = [
        'approved' => 'badge-success',
        'accepted' => 'badge-success',
        'verified' => 'badge-success',
        'completed' => 'badge-success',
        'arrived' => 'badge-success',
        'active' => 'badge-success',
        'resolved' => 'badge-success',

        'pending' => 'badge-warning',
        'pending_payment' => 'badge-warning',
        'waiting_verification' => 'badge-warning',
        'payment_review' => 'badge-warning',
        'negotiating' => 'badge-warning',
        'countered' => 'badge-warning',
        'new' => 'badge-warning',

        'responded' => 'badge-info',
        'sent' => 'badge-info',
        'processing' => 'badge-info',
        'customs_clearance' => 'badge-info',
        'ready_to_ship' => 'badge-info',
        'shipped' => 'badge-info',
        'in_transit' => 'badge-info',
        'uploaded' => 'badge-info',
        'reviewed' => 'badge-info',

        'rejected' => 'badge-danger',
        'suspended' => 'badge-danger',
        'cancelled' => 'badge-danger',

        'inactive' => 'badge-neutral',
        'superseded' => 'badge-neutral',
        'expired' => 'badge-neutral',
        'closed' => 'badge-neutral',
    ];
    $badgeClass = $classMap[$normalized] ?? 'badge-neutral';
@endphp

<span class="badge {{ $badgeClass }}">
    {{ pt_status($normalized) }}
>>>>>>> e97a005 (update penampilan)
</span>
