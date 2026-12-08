<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Order;
use App\Models\Product;
use App\Services\DashboardAnalyticsService;
use App\Traits\JsonResponds;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    use JsonResponds;

    public function __construct(
        private readonly DashboardAnalyticsService $analyticsService
    ) {
    }

    public function index(): View
    {
        $stats = $this->analyticsService->getAdminStats();

        $pendingSuppliers = Company::where('verification_status', Company::STATUS_PENDING)
            ->with('users')
            ->latest()
            ->limit(5)
            ->get();

        $pendingProducts = Product::where('approval_status', Product::STATUS_PENDING)
            ->with(['company', 'category', 'primaryImage'])
            ->latest()
            ->limit(5)
            ->get();

        $recentOrders = Order::with(['buyer', 'supplierCompany'])
            ->latest()
            ->limit(6)
            ->get();

        return view('admin.dashboard', compact('stats', 'pendingSuppliers', 'pendingProducts', 'recentOrders'));
    }

    public function stats(): JsonResponse
    {
        return $this->jsonSuccess('Admin dashboard statistics loaded.', $this->analyticsService->getAdminStats());
    }
}
