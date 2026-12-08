<?php

namespace App\Http\Controllers\Supplier;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Order;
use App\Services\DashboardAnalyticsService;
use App\Traits\JsonResponds;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    use JsonResponds;

    public function __construct(
        private readonly DashboardAnalyticsService $analyticsService
    ) {
    }

    public function index(Request $request): View
    {
        $user = $request->user();
        $company = $user->primaryCompany();
        $stats = $this->analyticsService->getSupplierStats($user);

        $recentInquiries = $company
            ? Inquiry::where('supplier_company_id', $company->id)
                ->with(['product', 'buyer', 'buyerCompany'])
                ->latest()
                ->limit(6)
                ->get()
            : collect();

        $recentOrders = $company
            ? Order::where('supplier_company_id', $company->id)
                ->with(['buyer', 'buyerCompany'])
                ->latest()
                ->limit(6)
                ->get()
            : collect();

        return view('supplier.dashboard', compact('company', 'stats', 'recentInquiries', 'recentOrders'));
    }

    public function stats(Request $request): JsonResponse
    {
        $stats = $this->analyticsService->getSupplierStats($request->user());
        return $this->jsonSuccess('Supplier dashboard statistics loaded.', $stats);
    }
}
