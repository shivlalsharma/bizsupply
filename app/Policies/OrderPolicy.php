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

        if ($user->isBuyer() && $order->buyer_id === $user->id) {
            return true;
        }

        if ($user->isSupplier()) {
            return $user->companies()->where('companies.id', $order->supplier_company_id)->exists();
        }

        return false;
    }

    public function updateStatus(User $user, Order $order): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isSupplier()
            && $user->companies()->where('companies.id', $order->supplier_company_id)->exists();
    }

    public function cancel(User $user, Order $order): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isBuyer()
            && $order->buyer_id === $user->id
            && in_array($order->status, [Order::STATUS_PENDING, Order::STATUS_CONFIRMED], true);
    }
}
