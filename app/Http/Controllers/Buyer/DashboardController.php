<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Quotation;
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
        $stats = $this->analyticsService->getBuyerStats($user);

        $recentOrders = Order::where('buyer_id', $user->id)
            ->with(['supplierCompany', 'items'])
            ->latest()
            ->limit(5)
            ->get();

        $recentQuotations = Quotation::where('buyer_id', $user->id)
            ->with(['supplierCompany', 'inquiry.product'])
            ->latest()
            ->limit(5)
            ->get();

        $wishlistItems = $user->wishlist
            ? $user->wishlist->items()->with('product.primaryImage', 'product.company', 'product.bulkPrices')->latest()->limit(4)->get()
            : collect();

        $notifications = $user->notifications()->latest()->limit(5)->get();

        return view('buyer.dashboard', compact(
            'stats',
            'recentOrders',
            'recentQuotations',
            'wishlistItems',
            'notifications'
        ));
    }

    public function stats(Request $request): JsonResponse
    {
        $stats = $this->analyticsService->getBuyerStats($request->user());
        return $this->jsonSuccess('Buyer dashboard statistics loaded.', $stats);
    }
}
