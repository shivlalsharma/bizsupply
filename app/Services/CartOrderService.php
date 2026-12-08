<?php

namespace App\Services;

use App\Models\Address;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class CartOrderService
{
    public function __construct(
        private readonly NotificationService $notificationService
    ) {
    }

    public function getOrCreateCart(User $user): Cart
    {
        return Cart::firstOrCreate(['user_id' => $user->id]);
    }

    public function addToCart(User $user, Product $product, int $quantity): CartItem
    {
        if ($product->approval_status !== Product::STATUS_APPROVED || ! $product->is_active) {
            throw new RuntimeException('This product is not available for purchase.');
        }

        $cart = $this->getOrCreateCart($user);
        $existing = CartItem::where('cart_id', $cart->id)->where('product_id', $product->id)->first();
        $newQuantity = $existing ? ($existing->quantity + $quantity) : $quantity;

        if ($newQuantity < $product->moq) {
            throw new RuntimeException("Minimum order quantity for {$product->name} is {$product->moq} {$product->unit}.");
        }

        if ($newQuantity > $product->stock_quantity) {
            throw new RuntimeException("Only {$product->stock_quantity} {$product->unit} available in stock.");
        }

        if ($existing) {
            $existing->update(['quantity' => $newQuantity]);
            return $existing->fresh('product.bulkPrices');
        }

        return CartItem::create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => $newQuantity,
        ])->load('product.bulkPrices');
    }

    public function updateCartItem(User $user, CartItem $item, int $quantity): CartItem
    {
        if ($item->cart->user_id !== $user->id) {
            throw new RuntimeException('Unauthorized cart item access.');
        }

        $product = $item->product;
        if ($quantity < $product->moq) {
            throw new RuntimeException("Minimum order quantity is {$product->moq} {$product->unit}.");
        }

        if ($quantity > $product->stock_quantity) {
            throw new RuntimeException("Only {$product->stock_quantity} {$product->unit} available in stock.");
        }

        $item->update(['quantity' => $quantity]);
        return $item->fresh('product.bulkPrices');
    }

    public function removeCartItem(User $user, CartItem $item): void
    {
        if ($item->cart->user_id !== $user->id) {
            throw new RuntimeException('Unauthorized cart item access.');
        }
        $item->delete();
    }

    public function summarizeCart(Cart $cart): array
    {
        $cart->loadMissing('items.product.bulkPrices', 'items.product.primaryImage', 'items.product.company');

        $subtotal = 0.0;
        $gstTotal = 0.0;
        $totalUnits = 0;

        $items = $cart->items->map(function (CartItem $item) use (&$subtotal, &$gstTotal, &$totalUnits) {
            $product = $item->product;
            $unitPrice = $product->getPriceForQuantity($item->quantity);
            $lineSubtotal = round($unitPrice * $item->quantity, 2);
            $lineGst = round(($lineSubtotal * (float) $product->gst_rate) / 100, 2);

            $subtotal += $lineSubtotal;
            $gstTotal += $lineGst;
            $totalUnits += $item->quantity;

            return [
                'id' => $item->id,
                'product_id' => $product->id,
                'product_name' => $product->name,
                'slug' => $product->slug,
                'sku' => $product->sku,
                'unit' => $product->unit,
                'moq' => $product->moq,
                'stock_quantity' => $product->stock_quantity,
                'company_name' => $product->company?->name,
                'image_url' => $product->primary_image_url,
                'quantity' => $item->quantity,
                'unit_price' => $unitPrice,
                'regular_price' => (float) $product->regular_price,
                'gst_rate' => (float) $product->gst_rate,
                'line_subtotal' => $lineSubtotal,
                'line_gst' => $lineGst,
                'line_total' => round($lineSubtotal + $lineGst, 2),
            ];
        });

        return [
            'items' => $items->values()->all(),
            'item_count' => $cart->items->count(),
            'total_units' => $totalUnits,
            'subtotal' => round($subtotal, 2),
            'gst_amount' => round($gstTotal, 2),
            'grand_total' => round($subtotal + $gstTotal, 2),
        ];
    }

    /**
     * Place bulk orders from buyer's cart inside a database transaction, grouped by supplier company.
     *
     * @return Collection<int, Order>
     */
    public function checkoutCart(User $buyer, array $data): Collection
    {
        $cart = $this->getOrCreateCart($buyer);
        $cart->load('items.product.bulkPrices', 'items.product.company');

        if ($cart->items->isEmpty()) {
            throw new RuntimeException('Your cart is empty.');
        }

        $address = $this->resolveOrCreateShippingAddress($buyer, $data);
        $buyerCompany = $buyer->primaryCompany();

        $orders = DB::transaction(function () use ($buyer, $buyerCompany, $cart, $address, $data) {
            $grouped = $cart->items->groupBy(fn (CartItem $item) => $item->product->company_id);
            $createdOrders = collect();

            foreach ($grouped as $supplierCompanyId => $items) {
                $subtotal = 0.0;
                $gstTotal = 0.0;
                $preparedItems = [];

                foreach ($items as $cartItem) {
                    $product = Product::with('bulkPrices')->lockForUpdate()->findOrFail($cartItem->product_id);

                    if ($product->approval_status !== Product::STATUS_APPROVED || ! $product->is_active) {
                        throw new RuntimeException("{$product->name} is no longer available.");
                    }

                    if ($cartItem->quantity < $product->moq) {
                        throw new RuntimeException("Minimum order quantity for {$product->name} is {$product->moq}.");
                    }

                    if ($product->stock_quantity < $cartItem->quantity) {
                        throw new RuntimeException("Insufficient stock for {$product->name}. Available: {$product->stock_quantity}.");
                    }

                    $unitPrice = $product->getPriceForQuantity($cartItem->quantity);
                    $lineSubtotal = round($unitPrice * $cartItem->quantity, 2);
                    $gstRate = (float) $product->gst_rate;
                    $lineGst = round(($lineSubtotal * $gstRate) / 100, 2);

                    $subtotal += $lineSubtotal;
                    $gstTotal += $lineGst;

                    $product->decrement('stock_quantity', $cartItem->quantity);

                    $preparedItems[] = [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'sku' => $product->sku,
                        'unit' => $product->unit,
                        'quantity' => $cartItem->quantity,
                        'unit_price' => $unitPrice,
                        'gst_rate' => $gstRate,
                        'gst_amount' => $lineGst,
                        'line_total' => $lineSubtotal,
                    ];
                }

                $shippingAmount = $subtotal >= 25000 ? 0.0 : 250.0;
                $totalAmount = round($subtotal + $gstTotal + $shippingAmount, 2);

                $order = Order::create([
                    'order_number' => 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
                    'buyer_id' => $buyer->id,
                    'buyer_company_id' => $buyerCompany?->id,
                    'supplier_company_id' => $supplierCompanyId,
                    'shipping_address_id' => $address->id,
                    'shipping_snapshot' => $address->only([
                        'contact_name', 'contact_phone', 'address_line_1', 'address_line_2', 'city', 'state', 'postal_code', 'country',
                    ]),
                    'subtotal' => round($subtotal, 2),
                    'gst_amount' => round($gstTotal, 2),
                    'shipping_amount' => $shippingAmount,
                    'total_amount' => $totalAmount,
                    'status' => Order::STATUS_PENDING,
                    'payment_status' => 'unpaid',
                    'notes' => $data['notes'] ?? null,
                ]);

                foreach ($preparedItems as $orderItemData) {
                    $order->items()->create($orderItemData);
                }

                Payment::create([
                    'order_id' => $order->id,
                    'transaction_reference' => 'PAY-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
                    'payment_method' => $data['payment_method'] ?? 'bank_transfer',
                    'amount' => $totalAmount,
                    'status' => 'pending',
                    'recorded_by' => $buyer->id,
                ]);

                $createdOrders->push($order);
            }

            $cart->items()->delete();

            return $createdOrders;
        });

        foreach ($orders as $order) {
            $order->loadMissing('supplierCompany');
            if ($order->supplierCompany) {
                $this->notificationService->notifyCompanyUsers(
                    $order->supplierCompany,
                    'New Bulk Order Received',
                    "Order {$order->order_number} worth ₹" . number_format($order->total_amount, 2) . " has been placed.",
                    'order',
                    route('supplier.orders.show', $order)
                );
            }
        }

        return $orders;
    }

    public function updateOrderStatus(Order $order, string $newStatus, User $actor): Order
    {
        if (! in_array($newStatus, Order::STATUSES, true)) {
            throw new RuntimeException('Invalid order status.');
        }

        DB::transaction(function () use ($order, $newStatus) {
            $lockedOrder = Order::with('items')->lockForUpdate()->findOrFail($order->id);
            $previousStatus = $lockedOrder->status;

            if ($previousStatus === Order::STATUS_CANCELLED) {
                throw new RuntimeException('Cancelled orders cannot change status.');
            }

            $updates = ['status' => $newStatus];
            if ($newStatus === Order::STATUS_CONFIRMED && ! $lockedOrder->confirmed_at) {
                $updates['confirmed_at'] = now();
            }
            if ($newStatus === Order::STATUS_SHIPPED && ! $lockedOrder->shipped_at) {
                $updates['shipped_at'] = now();
            }
            if ($newStatus === Order::STATUS_DELIVERED && ! $lockedOrder->delivered_at) {
                $updates['delivered_at'] = now();
            }
            if ($newStatus === Order::STATUS_CANCELLED) {
                $updates['cancelled_at'] = now();
                foreach ($lockedOrder->items as $item) {
                    Product::where('id', $item->product_id)->increment('stock_quantity', $item->quantity);
                }
            }

            $lockedOrder->update($updates);
        });

        $order->refresh();
        $order->loadMissing('buyer');
        if ($order->buyer && $actor->id !== $order->buyer_id) {
            $this->notificationService->notifyUser(
                $order->buyer,
                'Order Status Updated',
                "Your order {$order->order_number} is now " . ucfirst($newStatus) . '.',
                'order',
                route('buyer.orders.show', $order)
            );
        }

        return $order;
    }

    private function resolveOrCreateShippingAddress(User $buyer, array $data): Address
    {
        if (! empty($data['shipping_address_id'])) {
            $companyIds = $buyer->companies()->pluck('companies.id');
            $existing = Address::where('id', $data['shipping_address_id'])
                ->where(fn ($q) => $q->where('user_id', $buyer->id)->orWhereIn('company_id', $companyIds))
                ->first();

            if ($existing) {
                return $existing;
            }
        }

        return Address::create([
            'user_id' => $buyer->id,
            'company_id' => $buyer->primaryCompany()?->id,
            'type' => 'shipping',
            'label' => 'Checkout Shipping Address',
            'contact_name' => $data['contact_name'],
            'contact_phone' => $data['contact_phone'],
            'address_line_1' => $data['address_line_1'],
            'address_line_2' => $data['address_line_2'] ?? null,
            'city' => $data['city'],
            'state' => $data['state'],
            'postal_code' => $data['postal_code'],
            'country' => 'India',
            'is_default' => false,
        ]);
    }
}
