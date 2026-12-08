<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Product $product): bool
    {
        if ($product->approval_status === Product::STATUS_APPROVED && $product->is_active && $product->company?->isApproved()) {
            return true;
        }

        if (! $user) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        return $user->isSupplier() && $user->companies()->where('companies.id', $product->company_id)->exists();
    }

    public function create(User $user): bool
    {
        return $user->isSupplier() && $user->primaryCompany() !== null;
    }

    public function update(User $user, Product $product): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isSupplier() && $user->companies()->where('companies.id', $product->company_id)->exists();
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
