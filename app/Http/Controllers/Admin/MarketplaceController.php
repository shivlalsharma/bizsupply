<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Quotation;
use App\Models\Review;
use App\Services\CartOrderService;
use App\Services\DashboardAnalyticsService;
use App\Traits\JsonResponds;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class MarketplaceController extends Controller
{
    use JsonResponds;

    public function __construct(
        private readonly CartOrderService $cartOrderService,
        private readonly DashboardAnalyticsService $analyticsService
    ) {
    }

    public function inquiries(): View
    {
        $inquiries = Inquiry::with(['buyer', 'buyerCompany', 'supplierCompany', 'product'])
            ->latest()
            ->paginate(15);

        return view('admin.inquiries.index', compact('inquiries'));
    }

    public function quotations(): View
    {
        $quotations = Quotation::with(['buyer', 'supplierCompany', 'inquiry.product'])
            ->latest()
            ->paginate(15);

        return view('admin.quotations.index', compact('quotations'));
    }

    public function orders(Request $request): View
    {
        $query = Order::with(['buyer', 'buyerCompany', 'supplierCompany', 'items', 'payments']);

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $orders = $query->latest()->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function updateOrderStatus(Request $request, Order $order): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(Order::STATUSES)],
        ]);

        try {
            $updated = $this->cartOrderService->updateOrderStatus($order, $validated['status'], $request->user());

            if ($request->expectsJson()) {
                return $this->jsonSuccess('Order status updated.', ['status' => $updated->status]);
            }

            return back()->with('success', 'Order status updated.');
        } catch (RuntimeException $e) {
            return $request->expectsJson()
                ? $this->jsonError($e->getMessage())
                : back()->withErrors(['status' => $e->getMessage()]);
        }
    }

    public function payments(): View
    {
        $payments = Payment::with(['order.buyer', 'order.supplierCompany'])
            ->latest()
            ->paginate(15);

        return view('admin.payments.index', compact('payments'));
    }

    public function updatePaymentStatus(Request $request, Payment $payment): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,completed,failed,refunded'],
        ]);

        $payment->update([
            'status' => $validated['status'],
            'paid_at' => $validated['status'] === 'completed' ? now() : $payment->paid_at,
        ]);

        if ($validated['status'] === 'completed') {
            $payment->order->update(['payment_status' => 'paid']);
        } elseif ($validated['status'] === 'refunded') {
            $payment->order->update(['payment_status' => 'refunded']);
        }

        if ($request->expectsJson()) {
            return $this->jsonSuccess('Payment status updated.', ['status' => $payment->status]);
        }

        return back()->with('success', 'Payment status updated.');
    }

    public function reviews(): View
    {
        $reviews = Review::with(['product', 'user'])
            ->latest()
            ->paginate(15);

        return view('admin.reviews.index', compact('reviews'));
    }

    public function toggleReviewApproval(Review $review): JsonResponse
    {
        $review->update(['is_approved' => ! $review->is_approved]);

        return $this->jsonSuccess('Review visibility updated.', ['is_approved' => $review->is_approved]);
    }

    public function reports(): View
    {
        $stats = $this->analyticsService->getAdminStats();

        return view('admin.reports.index', compact('stats'));
    }
}
