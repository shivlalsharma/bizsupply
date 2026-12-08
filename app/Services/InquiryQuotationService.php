<?php

namespace App\Services;

use App\Models\Address;
use App\Models\Inquiry;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Quotation;
use App\Models\QuotationItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class InquiryQuotationService
{
    public function __construct(
        private readonly NotificationService $notificationService
    ) {
    }

    public function createInquiry(User $buyer, Product $product, array $data): Inquiry
    {
        if ($product->approval_status !== Product::STATUS_APPROVED || ! $product->is_active) {
            throw new RuntimeException('This product is currently unavailable for inquiries.');
        }

        $buyerCompany = $buyer->primaryCompany();

        $inquiry = DB::transaction(function () use ($buyer, $buyerCompany, $product, $data) {
            return Inquiry::create([
                'inquiry_number' => $this->generateUniqueNumber('INQ'),
                'buyer_id' => $buyer->id,
                'buyer_company_id' => $buyerCompany?->id,
                'supplier_company_id' => $product->company_id,
                'product_id' => $product->id,
                'requested_quantity' => (int) $data['requested_quantity'],
                'target_price' => $data['target_price'] ?? null,
                'delivery_city' => $data['delivery_city'] ?? null,
                'delivery_state' => $data['delivery_state'] ?? null,
                'requirements' => $data['requirements'] ?? null,
                'status' => Inquiry::STATUS_OPEN,
            ]);
        });

        $product->loadMissing('company');
        if ($product->company) {
            $this->notificationService->notifyCompanyUsers(
                $product->company,
                'New Buyer Inquiry Received',
                "{$buyer->name} requested a quote for {$inquiry->requested_quantity} {$product->unit} of {$product->name}.",
                'inquiry',
                route('supplier.inquiries.index')
            );
        }

        return $inquiry;
    }

    public function submitQuotation(User $supplier, Inquiry $inquiry, array $data): Quotation
    {
        if (in_array($inquiry->status, [Inquiry::STATUS_CLOSED, Inquiry::STATUS_ACCEPTED], true)) {
            throw new RuntimeException('Cannot submit a quotation for a closed or accepted inquiry.');
        }

        $supplierCompany = $supplier->primaryCompany();
        if (! $supplierCompany || $supplierCompany->id !== $inquiry->supplier_company_id) {
            throw new RuntimeException('Unauthorized supplier company for this inquiry.');
        }

        $product = $inquiry->product;
        $quantity = (int) ($data['available_quantity'] ?? $inquiry->requested_quantity);
        $unitPrice = round((float) $data['offered_unit_price'], 2);
        $shipping = round((float) ($data['shipping_charge'] ?? 0), 2);
        $gstRate = (float) $product->gst_rate;

        $subtotal = round($unitPrice * $quantity, 2);
        $gstAmount = round(($subtotal * $gstRate) / 100, 2);
        $totalAmount = round($subtotal + $gstAmount + $shipping, 2);

        $quotation = DB::transaction(function () use (
            $supplier,
            $supplierCompany,
            $inquiry,
            $product,
            $quantity,
            $unitPrice,
            $gstRate,
            $subtotal,
            $gstAmount,
            $shipping,
            $totalAmount,
            $data
        ) {
            $quotation = Quotation::create([
                'quotation_number' => $this->generateUniqueNumber('QTN'),
                'inquiry_id' => $inquiry->id,
                'supplier_id' => $supplier->id,
                'supplier_company_id' => $supplierCompany->id,
                'buyer_id' => $inquiry->buyer_id,
                'buyer_company_id' => $inquiry->buyer_company_id,
                'subtotal' => $subtotal,
                'gst_amount' => $gstAmount,
                'shipping_charge' => $shipping,
                'total_amount' => $totalAmount,
                'delivery_days' => (int) $data['delivery_days'],
                'valid_until' => $data['valid_until'],
                'terms_conditions' => $data['terms_conditions'] ?? null,
                'notes' => $data['notes'] ?? null,
                'status' => Quotation::STATUS_SENT,
            ]);

            QuotationItem::create([
                'quotation_id' => $quotation->id,
                'product_id' => $product->id,
                'product_name' => $product->name,
                'sku' => $product->sku,
                'unit' => $product->unit,
                'quantity' => $quantity,
                'offered_unit_price' => $unitPrice,
                'gst_rate' => $gstRate,
                'line_total' => $subtotal,
            ]);

            $inquiry->update(['status' => Inquiry::STATUS_QUOTED]);

            return $quotation;
        });

        $inquiry->loadMissing('buyer');
        if ($inquiry->buyer) {
            $this->notificationService->notifyUser(
                $inquiry->buyer,
                'New Quotation Received',
                "{$supplierCompany->name} sent quotation {$quotation->quotation_number} for ₹" . number_format($quotation->total_amount, 2),
                'quotation',
                route('buyer.quotations.index')
            );
        }

        return $quotation;
    }

    public function respondToQuotation(User $buyer, Quotation $quotation, string $decision): Quotation
    {
        if (! in_array($decision, ['accept', 'reject'], true)) {
            throw new RuntimeException('Invalid quotation decision.');
        }

        if ($quotation->status !== Quotation::STATUS_SENT) {
            throw new RuntimeException('This quotation has already been responded to.');
        }

        if ($quotation->valid_until->isPast()) {
            $quotation->update(['status' => Quotation::STATUS_EXPIRED]);
            throw new RuntimeException('This quotation has expired.');
        }

        DB::transaction(function () use ($quotation, $decision) {
            $newStatus = $decision === 'accept' ? Quotation::STATUS_ACCEPTED : Quotation::STATUS_REJECTED;
            $quotation->update([
                'status' => $newStatus,
                'responded_at' => now(),
            ]);

            if ($decision === 'accept') {
                $quotation->inquiry()->update(['status' => Inquiry::STATUS_ACCEPTED]);
            }
        });

        $quotation->loadMissing('supplierCompany');
        if ($quotation->supplierCompany) {
            $actionWord = $decision === 'accept' ? 'accepted' : 'rejected';
            $this->notificationService->notifyCompanyUsers(
                $quotation->supplierCompany,
                'Quotation ' . ucfirst($actionWord),
                "{$buyer->name} {$actionWord} quotation {$quotation->quotation_number}.",
                'quotation',
                route('supplier.quotations.index')
            );
        }

        return $quotation->fresh();
    }

    public function convertQuotationToOrder(User $buyer, Quotation $quotation, ?int $addressId = null, ?string $notes = null): Order
    {
        if (! in_array($quotation->status, [Quotation::STATUS_SENT, Quotation::STATUS_ACCEPTED], true)) {
            throw new RuntimeException('Only active or accepted quotations can be converted to an order.');
        }

        if ($quotation->valid_until->isPast()) {
            $quotation->update(['status' => Quotation::STATUS_EXPIRED]);
            throw new RuntimeException('Quotation has expired and cannot be converted.');
        }

        $address = $this->resolveShippingAddress($buyer, $addressId);

        $order = DB::transaction(function () use ($buyer, $quotation, $address, $notes) {
            $lockedQuotation = Quotation::with('items')->lockForUpdate()->findOrFail($quotation->id);

            if ($lockedQuotation->status === Quotation::STATUS_CONVERTED) {
                throw new RuntimeException('Quotation has already been converted into an order.');
            }

            foreach ($lockedQuotation->items as $item) {
                $product = Product::lockForUpdate()->findOrFail($item->product_id);
                if ($product->stock_quantity < $item->quantity) {
                    throw new RuntimeException("Insufficient stock for {$product->name}. Available: {$product->stock_quantity}");
                }
                $product->decrement('stock_quantity', $item->quantity);
            }

            $order = Order::create([
                'order_number' => $this->generateUniqueNumber('ORD'),
                'buyer_id' => $buyer->id,
                'buyer_company_id' => $lockedQuotation->buyer_company_id,
                'supplier_company_id' => $lockedQuotation->supplier_company_id,
                'quotation_id' => $lockedQuotation->id,
                'shipping_address_id' => $address?->id,
                'shipping_snapshot' => $address ? $address->only([
                    'contact_name', 'contact_phone', 'address_line_1', 'address_line_2', 'city', 'state', 'postal_code', 'country',
                ]) : null,
                'subtotal' => $lockedQuotation->subtotal,
                'gst_amount' => $lockedQuotation->gst_amount,
                'shipping_amount' => $lockedQuotation->shipping_charge,
                'total_amount' => $lockedQuotation->total_amount,
                'status' => Order::STATUS_CONFIRMED,
                'payment_status' => 'unpaid',
                'notes' => $notes ?? $lockedQuotation->notes,
                'confirmed_at' => now(),
            ]);

            foreach ($lockedQuotation->items as $item) {
                $gstAmt = round(($item->line_total * $item->gst_rate) / 100, 2);
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'product_name' => $item->product_name,
                    'sku' => $item->sku,
                    'unit' => $item->unit,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->offered_unit_price,
                    'gst_rate' => $item->gst_rate,
                    'gst_amount' => $gstAmt,
                    'line_total' => $item->line_total,
                ]);
            }

            $lockedQuotation->update([
                'status' => Quotation::STATUS_CONVERTED,
                'responded_at' => $lockedQuotation->responded_at ?? now(),
            ]);
            $lockedQuotation->inquiry()->update(['status' => Inquiry::STATUS_ACCEPTED]);

            return $order;
        });

        $order->loadMissing('supplierCompany');
        if ($order->supplierCompany) {
            $this->notificationService->notifyCompanyUsers(
                $order->supplierCompany,
                'Quotation Converted to Order',
                "Quotation {$quotation->quotation_number} was converted to Order {$order->order_number}.",
                'order',
                route('supplier.orders.show', $order)
            );
        }

        return $order;
    }

    private function resolveShippingAddress(User $buyer, ?int $addressId): ?Address
    {
        if ($addressId) {
            $address = Address::where('id', $addressId)
                ->where(function ($q) use ($buyer) {
                    $companyIds = $buyer->companies()->pluck('companies.id');
                    $q->where('user_id', $buyer->id)->orWhereIn('company_id', $companyIds);
                })
                ->first();
            if ($address) {
                return $address;
            }
        }

        return $buyer->addresses()->orderByDesc('is_default')->first()
            ?? $buyer->primaryCompany()?->addresses()->orderByDesc('is_default')->first();
    }

    private function generateUniqueNumber(string $prefix): string
    {
        return $prefix . '-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
    }
}
