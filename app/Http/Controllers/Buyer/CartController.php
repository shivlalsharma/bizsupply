<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Models\Address;
use App\Models\CartItem;
use App\Models\Product;
use App\Services\CartOrderService;
use App\Traits\JsonResponds;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

class CartController extends Controller
{
    use JsonResponds;

    public function __construct(
        private readonly CartOrderService $cartOrderService
    ) {
    }

    public function index(Request $request): View
    {
        $user = $request->user();
        $cart = $this->cartOrderService->getOrCreateCart($user);
        $summary = $this->cartOrderService->summarizeCart($cart);

        $companyIds = $user->companies()->pluck('companies.id');
        $addresses = Address::where('user_id', $user->id)
            ->orWhereIn('company_id', $companyIds)
            ->orderByDesc('is_default')
            ->get();

        return view('buyer.cart.index', compact('summary', 'addresses'));
    }

    public function add(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:10000000'],
        ]);

        try {
            $product = Product::findOrFail($validated['product_id']);
            $item = $this->cartOrderService->addToCart($request->user(), $product, (int) $validated['quantity']);
            $summary = $this->cartOrderService->summarizeCart($item->cart);

            return $this->jsonSuccess("{$product->name} added to cart.", $summary);
        } catch (RuntimeException $e) {
            return $this->jsonError($e->getMessage());
        }
    }

    public function update(Request $request, CartItem $item): JsonResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:10000000'],
        ]);

        try {
            $updated = $this->cartOrderService->updateCartItem($request->user(), $item, (int) $validated['quantity']);
            $summary = $this->cartOrderService->summarizeCart($updated->cart);

            return $this->jsonSuccess('Cart quantity updated.', $summary);
        } catch (RuntimeException $e) {
            return $this->jsonError($e->getMessage());
        }
    }

    public function destroy(Request $request, CartItem $item): JsonResponse
    {
        try {
            $cart = $item->cart;
            $this->cartOrderService->removeCartItem($request->user(), $item);
            $summary = $this->cartOrderService->summarizeCart($cart);

            return $this->jsonSuccess('Item removed from cart.', $summary);
        } catch (RuntimeException $e) {
            return $this->jsonError($e->getMessage(), null, 403);
        }
    }

    public function checkout(CheckoutRequest $request): JsonResponse|RedirectResponse
    {
        try {
            $orders = $this->cartOrderService->checkoutCart($request->user(), $request->validated());
            $orderNumbers = $orders->pluck('order_number')->implode(', ');

            if ($request->expectsJson()) {
                return $this->jsonSuccess("Order(s) {$orderNumbers} placed successfully.", [
                    'orders' => $orders,
                    'redirect' => route('buyer.orders.index'),
                ], 201);
            }

            return redirect()->route('buyer.orders.index')
                ->with('success', "Bulk order(s) placed successfully: {$orderNumbers}");
        } catch (RuntimeException $e) {
            if ($request->expectsJson()) {
                return $this->jsonError($e->getMessage());
            }
            return back()->withErrors(['checkout' => $e->getMessage()])->withInput();
        }
    }
}
