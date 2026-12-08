<?php

namespace App\Http\Controllers\Supplier;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\CartOrderService;
use App\Traits\JsonResponds;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class OrderController extends Controller
{
    use JsonResponds;

    public function __construct(
        private readonly CartOrderService $cartOrderService
    ) {
    }

    public function index(Request $request): View
    {
        $company = $request->user()->primaryCompany();
        $query = Order::where('supplier_company_id', $company?->id ?? 0)
            ->with(['buyer', 'buyerCompany', 'items', 'payments']);

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $orders = $query->latest()->paginate(12)->withQueryString();

        return view('supplier.orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        Gate::authorize('view', $order);
        $order->load(['buyer', 'buyerCompany', 'items.product', 'payments', 'quotation']);

        return view('supplier.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order): JsonResponse|RedirectResponse
    {
        Gate::authorize('updateStatus', $order);

        $validated = $request->validate([
            'status' => ['required', Rule::in(Order::STATUSES)],
        ]);

        try {
            $updated = $this->cartOrderService->updateOrderStatus($order, $validated['status'], $request->user());

            if ($request->expectsJson()) {
                return $this->jsonSuccess('Order status updated successfully.', [
                    'status' => $updated->status,
                    'order_number' => $updated->order_number,
                ]);
            }

            return back()->with('success', 'Order status updated to ' . ucfirst($updated->status) . '.');
        } catch (RuntimeException $e) {
            if ($request->expectsJson()) {
                return $this->jsonError($e->getMessage());
            }
            return back()->withErrors(['status' => $e->getMessage()]);
        }
    }
}
