<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReviewRequest;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Services\CartOrderService;
use App\Traits\JsonResponds;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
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
        $query = Order::where('buyer_id', $request->user()->id)
            ->with(['supplierCompany', 'items', 'payments']);

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $orders = $query->latest()->paginate(12)->withQueryString();

        return view('buyer.orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        Gate::authorize('view', $order);
        $order->load(['supplierCompany', 'items.product.primaryImage', 'payments', 'quotation']);

        return view('buyer.orders.show', compact('order'));
    }

    public function cancel(Request $request, Order $order): JsonResponse|RedirectResponse
    {
        Gate::authorize('cancel', $order);

        try {
            $updated = $this->cartOrderService->updateOrderStatus($order, Order::STATUS_CANCELLED, $request->user());

            if ($request->expectsJson()) {
                return $this->jsonSuccess("Order {$updated->order_number} cancelled.", ['status' => $updated->status]);
            }

            return back()->with('success', "Order {$updated->order_number} has been cancelled.");
        } catch (RuntimeException $e) {
            if ($request->expectsJson()) {
                return $this->jsonError($e->getMessage());
            }
            return back()->withErrors(['order' => $e->getMessage()]);
        }
    }

    public function submitReview(ReviewRequest $request, Product $product): JsonResponse|RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        $deliveredOrder = Order::where('buyer_id', $user->id)
            ->whereHas('items', fn ($q) => $q->where('product_id', $product->id))
            ->latest()
            ->first();

        $review = Review::updateOrCreate(
            ['product_id' => $product->id, 'user_id' => $user->id],
            [
                'order_id' => $deliveredOrder?->id,
                'rating' => $data['rating'],
                'title' => $data['title'] ?? null,
                'comment' => $data['comment'],
                'is_approved' => true,
            ]
        );

        if ($request->expectsJson()) {
            return $this->jsonSuccess('Review submitted successfully.', [
                'review' => $review->load('user'),
            ], 201);
        }

        return back()->with('success', 'Thank you for your product review!');
    }
}
