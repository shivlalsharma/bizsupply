<?php

namespace App\Policies;

use App\Models\Company;
use App\Models\User;

class CompanyPolicy
{
    public function update(User $user, Company $company): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->companies()->where('companies.id', $company->id)->exists();
    }

    public function approve(User $user, Company $company): bool
    {
        return $user->isAdmin();
    }
}
