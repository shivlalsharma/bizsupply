<?php

namespace App\Services;

use App\Models\Company;
use App\Models\User;
use App\Notifications\MarketplaceNotification;
use Illuminate\Support\Collection;

class NotificationService
{
    public function notifyUser(
        User $user,
        string $title,
        string $message,
        string $category = 'system',
        ?string $actionUrl = null,
        array $meta = []
    ): void {
        $user->notify(new MarketplaceNotification($title, $message, $category, $actionUrl, $meta));
    }

    public function notifyCompanyUsers(
        Company $company,
        string $title,
        string $message,
        string $category = 'system',
        ?string $actionUrl = null,
        array $meta = []
    ): void {
        $company->users()->each(function (User $user) use ($title, $message, $category, $actionUrl, $meta) {
            $this->notifyUser($user, $title, $message, $category, $actionUrl, $meta);
        });
    }

    public function notifyAdmins(
        string $title,
        string $message,
        string $category = 'admin',
        ?string $actionUrl = null,
        array $meta = []
    ): void {
        User::where('role', User::ROLE_ADMIN)
            ->where('is_active', true)
            ->each(function (User $admin) use ($title, $message, $category, $actionUrl, $meta) {
                $this->notifyUser($admin, $title, $message, $category, $actionUrl, $meta);
            });
    }

    public function getRecentForUser(User $user, int $limit = 15): Collection
    {
        return $user->notifications()->latest()->limit($limit)->get();
    }
}
