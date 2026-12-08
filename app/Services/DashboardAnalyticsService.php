<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Inquiry;
use App\Models\Order;
use App\Models\Product;
use App\Models\Quotation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardAnalyticsService
{
    public function getBuyerStats(User $buyer): array
    {
        $totalInquiries = Inquiry::where('buyer_id', $buyer->id)->count();
        $receivedQuotations = Quotation::where('buyer_id', $buyer->id)->count();
        $pendingQuotations = Quotation::where('buyer_id', $buyer->id)
            ->where('status', Quotation::STATUS_SENT)
            ->count();
        $totalOrders = Order::where('buyer_id', $buyer->id)->count();
        $totalSpend = (float) Order::where('buyer_id', $buyer->id)
            ->where('status', '!=', Order::STATUS_CANCELLED)
            ->sum('total_amount');
        $wishlistCount = $buyer->wishlist?->items()->count() ?? 0;
        $unreadNotifications = $buyer->unreadNotifications()->count();

        return [
            'total_inquiries' => $totalInquiries,
            'received_quotations' => $receivedQuotations,
            'pending_quotations' => $pendingQuotations,
            'total_orders' => $totalOrders,
            'total_spend' => round($totalSpend, 2),
            'wishlist_count' => $wishlistCount,
            'unread_notifications' => $unreadNotifications,
        ];
    }

    public function getSupplierStats(User $supplier): array
    {
        $company = $supplier->primaryCompany();
        if (! $company) {
            return [
                'total_products' => 0,
                'approved_products' => 0,
                'total_inquiries' => 0,
                'pending_quotations' => 0,
                'total_orders' => 0,
                'total_revenue' => 0,
                'monthly_sales' => ['labels' => [], 'values' => []],
            ];
        }

        $totalProducts = Product::where('company_id', $company->id)->count();
        $approvedProducts = Product::where('company_id', $company->id)
            ->where('approval_status', Product::STATUS_APPROVED)
            ->count();
        $totalInquiries = Inquiry::where('supplier_company_id', $company->id)->count();
        $pendingQuotations = Inquiry::where('supplier_company_id', $company->id)
            ->where('status', Inquiry::STATUS_OPEN)
            ->count();
        $totalOrders = Order::where('supplier_company_id', $company->id)->count();
        $totalRevenue = (float) Order::where('supplier_company_id', $company->id)
            ->where('status', '!=', Order::STATUS_CANCELLED)
            ->sum('total_amount');

        return [
            'total_products' => $totalProducts,
            'approved_products' => $approvedProducts,
            'total_inquiries' => $totalInquiries,
            'pending_quotations' => $pendingQuotations,
            'total_orders' => $totalOrders,
            'total_revenue' => round($totalRevenue, 2),
            'unread_notifications' => $supplier->unreadNotifications()->count(),
            'monthly_sales' => $this->buildMonthlySeries(
                Order::where('supplier_company_id', $company->id)
                    ->where('status', '!=', Order::STATUS_CANCELLED),
                'total_amount',
                'sum'
            ),
        ];
    }

    public function getAdminStats(): array
    {
        return [
            'total_users' => User::count(),
            'total_buyers' => User::where('role', User::ROLE_BUYER)->count(),
            'total_suppliers' => User::where('role', User::ROLE_SUPPLIER)->count(),
            'total_products' => Product::count(),
            'total_orders' => Order::count(),
            'total_revenue' => round((float) Order::where('status', '!=', Order::STATUS_CANCELLED)->sum('total_amount'), 2),
            'pending_supplier_approvals' => Company::where('verification_status', Company::STATUS_PENDING)->count(),
            'pending_product_approvals' => Product::where('approval_status', Product::STATUS_PENDING)->count(),
            'monthly_registrations' => $this->buildMonthlySeries(User::query(), 'id', 'count'),
            'monthly_orders' => $this->buildMonthlySeries(
                Order::where('status', '!=', Order::STATUS_CANCELLED),
                'total_amount',
                'sum'
            ),
            'order_status_breakdown' => Order::select('status', DB::raw('COUNT(*) as count'))
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray(),
        ];
    }

    private function buildMonthlySeries($query, string $column, string $aggregate): array
    {
        $labels = [];
        $values = [];

        for ($i = 5; $i >= 0; $i--) {
            $monthStart = Carbon::now()->subMonths($i)->startOfMonth();
            $monthEnd = Carbon::now()->subMonths($i)->endOfMonth();
            $labels[] = $monthStart->format('M Y');

            $cloned = (clone $query)->whereBetween('created_at', [$monthStart, $monthEnd]);
            $values[] = $aggregate === 'sum'
                ? round((float) $cloned->sum($column), 2)
                : (int) $cloned->count();
        }

        return [
            'labels' => $labels,
            'values' => $values,
        ];
    }
}
