<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function view(User $user, Order $order): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isBuyer()) {
            return $order->buyer_id === $user->id;
        }

        if ($user->isExporter() && $user->business !== null) {
            return $order->exporter_id === $user->business->id;
        }

        return false;
    }

    public function submitPayment(User $user, Order $order): bool
    {
        return $user->isBuyer()
            && $order->buyer_id === $user->id
            && $order->canUploadPayment();
    }

    public function processAsExporter(User $user, Order $order): bool
    {
        return $user->isExporter()
            && $user->business !== null
            && $order->exporter_id === $user->business->id
            && $order->verifiedPayment()->exists();
    }

    public function verifyPayment(User $user): bool
    {
        return $user->isAdmin();
    }
}
