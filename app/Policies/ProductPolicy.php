<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isExporter();
    }

    public function view(User $user, Product $product): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isExporter()
            && $user->business !== null
            && $product->exporter_id === $user->business->id;
    }

    public function create(User $user): bool
    {
        return $user->isExporter() && $user->business !== null;
    }

    public function update(User $user, Product $product): bool
    {
        return $user->isExporter()
            && $user->business !== null
            && $product->exporter_id === $user->business->id;
    }

    public function delete(User $user, Product $product): bool
    {
        return $this->update($user, $product);
    }

    public function approve(User $user, Product $product): bool
    {
        return $user->isAdmin();
    }
}
