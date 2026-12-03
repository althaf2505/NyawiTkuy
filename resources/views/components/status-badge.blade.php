@props(['status'])

@php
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
</span>
