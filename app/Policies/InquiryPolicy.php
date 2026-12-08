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

        if ($user->isBuyer() && $inquiry->buyer_id === $user->id) {
            return true;
        }

        if ($user->isSupplier()) {
            return $user->companies()->where('companies.id', $inquiry->supplier_company_id)->exists();
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isBuyer();
    }

    public function quote(User $user, Inquiry $inquiry): bool
    {
        return $user->isSupplier()
            && $user->companies()->where('companies.id', $inquiry->supplier_company_id)->exists();
    }
}
