<?php

namespace App\Policies;

use App\Models\Document;
use App\Models\User;

class DocumentPolicy
{
    public function view(User $user, Document $document): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isExporter() && $user->business !== null) {
            if ($document->business_id === $user->business->id) {
                return true;
            }

            if ($document->product && $document->product->exporter_id === $user->business->id) {
                return true;
            }
        }

        return false;
    }

    public function delete(User $user, Document $document): bool
    {
        return $user->isExporter() && $this->view($user, $document);
    }

    public function verify(User $user): bool
    {
        return $user->isAdmin();
    }
}
