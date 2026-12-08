<?php

namespace App\Providers;

use App\Models\Company;
use App\Models\Inquiry;
use App\Models\Order;
use App\Models\Product;
use App\Models\Quotation;
use App\Models\User;
use App\Policies\CompanyPolicy;
use App\Policies\InquiryPolicy;
use App\Policies\OrderPolicy;
use App\Policies\ProductPolicy;
use App\Policies\QuotationPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(Product::class, ProductPolicy::class);
        Gate::policy(Inquiry::class, InquiryPolicy::class);
        Gate::policy(Quotation::class, QuotationPolicy::class);
        Gate::policy(Order::class, OrderPolicy::class);
        Gate::policy(Company::class, CompanyPolicy::class);

        Gate::define('access-admin', fn (User $user) => $user->isAdmin());
        Gate::define('access-supplier', fn (User $user) => $user->isSupplier());
        Gate::define('access-buyer', fn (User $user) => $user->isBuyer());

        RateLimiter::for('auth', function (Request $request) {
            return Limit::perMinute(10)->by($request->ip() . '|' . strtolower((string) $request->input('email')));
        });

        RateLimiter::for('ajax-mutations', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
    }
}
