<?php

namespace App\Policies;

use App\Models\Quotation;
use App\Models\User;

class QuotationPolicy
{
    public function view(User $user, Quotation $quotation): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isBuyer() && $quotation->buyer_id === $user->id) {
            return true;
        }

        if ($user->isSupplier()) {
            return $user->companies()->where('companies.id', $quotation->supplier_company_id)->exists();
        }

        return false;
    }

    public function respond(User $user, Quotation $quotation): bool
    {
        return $user->isBuyer() && $quotation->buyer_id === $user->id;
    }
}
