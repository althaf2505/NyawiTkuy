<?php

namespace App\Policies;

use App\Models\Inquiry;
use App\Models\User;

class InquiryPolicy
{
    public function view(User $user, Inquiry $inquiry): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isBuyer()) {
            return $inquiry->buyer_id === $user->id;
        }

        if ($user->isExporter() && $user->business !== null) {
            return $inquiry->exporter_id === $user->business->id;
        }

        return false;
    }

    public function negotiateAsExporter(User $user, Inquiry $inquiry): bool
    {
        return $user->isExporter()
            && $user->business !== null
            && $user->business->isApproved()
            && $inquiry->exporter_id === $user->business->id;
    }

    public function negotiateAsBuyer(User $user, Inquiry $inquiry): bool
    {
        return $user->isBuyer() && $inquiry->buyer_id === $user->id;
    }
}
