@extends('layouts.dashboard')

@section('title', 'Bulk Shopping Cart – BizSupply')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-[#0b1f3a]">Bulk Procurement Cart</h1>
        <p class="text-sm text-slate-500 mt-1">Prices automatically recalculate based on supplier bulk quantity slabs.</p>
    </div>

    @if (empty($summary['items']))
        <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center space-y-4">
            <i data-lucide="shopping-cart" class="w-12 h-12 text-slate-300 mx-auto"></i>
            <h2 class="text-lg font-bold text-[#0b1f3a]">Your wholesale cart is empty</h2>
            <p class="text-sm text-slate-500">Explore verified stationery catalogs and add bulk items to place your order.</p>
            <x-button :href="route('products.index')" variant="primary">Browse Products</x-button>
        </div>
    @else
        <div class="grid lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 shadow-xs divide-y divide-slate-200" id="cart-items-list">
                @foreach ($summary['items'] as $item)
                    <div class="p-5 flex flex-col sm:flex-row sm:items-center gap-4" data-cart-row="{{ $item['id'] }}">
                        <img src="{{ $item['image_url'] }}" alt="{{ $item['product_name'] }}" class="w-20 h-20 rounded-xl object-cover border border-slate-200 shrink-0">
                        <div class="flex-1 min-w-0">
                            <a href="{{ route('products.show', $item['slug']) }}" class="font-bold text-[#0b1f3a] hover:text-blue-600 line-clamp-1">{{ $item['product_name'] }}</a>
                            <p class="text-xs text-slate-500">{{ $item['company_name'] }} • SKU: {{ $item['sku'] }} • MOQ: {{ $item['moq'] }} {{ $item['unit'] }}</p>
                            <p class="text-xs font-semibold text-blue-700 mt-1">
                                Unit Rate: ₹<span data-item-unit-price>{{ number_format($item['unit_price'], 2) }}</span> / {{ $item['unit'] }} (GST {{ $item['gst_rate'] }}%)
                            </p>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="flex items-center gap-1.5">
                                <input
                                    type="number"
                                    min="{{ $item['moq'] }}"
                                    max="{{ $item['stock_quantity'] }}"
                                    value="{{ $item['quantity'] }}"
                                    data-cart-qty-input="{{ $item['id'] }}"
                                    class="w-24 rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm font-bold text-[#0b1f3a]"
                                />
                                <button
                                    type="button"
                                    data-update-cart="{{ $item['id'] }}"
                                    class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-blue-600 hover:text-white text-xs font-semibold cursor-pointer transition"
                                >
                                    Update
                                </button>
                            </div>

                            <div class="text-right min-w-[100px]">
                                <p class="font-extrabold text-[#0b1f3a]">₹<span data-item-line-total>{{ number_format($item['line_total'], 2) }}</span></p>
                            </div>

                            <button
                                type="button"
                                data-remove-cart="{{ $item['id'] }}"
                                class="p-2 rounded-lg text-rose-600 hover:bg-rose-50 cursor-pointer"
                                title="Remove item"
                            >
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Order Summary & Checkout -->
            <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-5">
                <h2 class="text-lg font-extrabold text-[#0b1f3a]">Checkout Summary</h2>

                <div class="space-y-2 text-sm border-b border-slate-200 pb-4">
                    <div class="flex justify-between text-slate-600">
                        <span>Total Units</span>
                        <span id="cart-total-units" class="font-semibold">{{ number_format($summary['total_units']) }}</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Subtotal (Excl. GST)</span>
                        <span class="font-semibold">₹<span id="cart-subtotal">{{ number_format($summary['subtotal'], 2) }}</span></span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Total GST</span>
                        <span class="font-semibold">₹<span id="cart-gst">{{ number_format($summary['gst_amount'], 2) }}</span></span>
                    </div>
                    <div class="flex justify-between text-base font-extrabold text-[#0b1f3a] pt-2 border-t border-slate-100">
                        <span>Estimated Payable</span>
                        <span>₹<span id="cart-grand-total">{{ number_format($summary['grand_total'], 2) }}</span></span>
                    </div>
                </div>

                <form action="{{ route('buyer.checkout') }}" method="POST" data-ajax-form class="space-y-4">
                    @csrf
                    @if ($addresses->isNotEmpty())
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Shipping Address</label>
                            <select name="shipping_address_id" id="checkout-address-select" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                @foreach ($addresses as $addr)
                                    <option value="{{ $addr->id }}" {{ $addr->is_default ? 'selected' : '' }}>
                                        {{ $addr->label ?: ucfirst($addr->type) }} – {{ $addr->city }}, {{ $addr->state }}
                                    </option>
                                @endforeach
                                <option value="">+ Enter a different shipping address</option>
                            </select>
                        </div>
                    @endif

                    <div id="new-address-fields" class="{{ $addresses->isNotEmpty() ? 'hidden' : '' }} space-y-2.5 bg-slate-50 p-3 rounded-xl border border-slate-200">
                        <x-input label="Contact Name" name="contact_name" :value="auth()->user()->name" />
                        <x-input label="Contact Phone" name="contact_phone" :value="auth()->user()->phone" />
                        <x-input label="Address Line 1" name="address_line_1" />
                        <div class="grid grid-cols-3 gap-2">
                            <x-input label="City" name="city" />
                            <x-input label="State" name="state" />
                            <x-input label="PIN" name="postal_code" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Payment Method</label>
                        <select name="payment_method" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                            <option value="neft_rtgs">NEFT / RTGS Bank Transfer</option>
                            <option value="upi">Business UPI</option>
                            <option value="bank_transfer">IMPS / Direct Transfer</option>
                            <option value="credit_terms">Net-30 Trade Credit</option>
                            <option value="cheque">Company Cheque</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Order Notes</label>
                        <textarea name="notes" rows="2" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" placeholder="GST invoice instructions or delivery window..."></textarea>
                    </div>

                    <x-button type="submit" variant="navy" class="w-full py-3">
                        Place Bulk Order
                    </x-button>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const addrSelect = document.getElementById('checkout-address-select');
    const newAddrFields = document.getElementById('new-address-fields');
    if (addrSelect && newAddrFields) {
        addrSelect.addEventListener('change', () => {
            newAddrFields.classList.toggle('hidden', addrSelect.value !== '');
        });
    }

    const syncSummary = (summary) => {
        if (!summary) return;
        document.getElementById('cart-total-units').textContent = Number(summary.total_units).toLocaleString('en-IN');
        document.getElementById('cart-subtotal').textContent = Number(summary.subtotal).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        document.getElementById('cart-gst').textContent = Number(summary.gst_amount).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        document.getElementById('cart-grand-total').textContent = Number(summary.grand_total).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

        const navBadge = document.getElementById('nav-cart-count');
        if (navBadge) {
            navBadge.textContent = summary.item_count;
            navBadge.classList.toggle('hidden', summary.item_count === 0);
        }

        summary.items.forEach((item) => {
            const row = document.querySelector(`[data-cart-row="${item.id}"]`);
            if (row) {
                row.querySelector('[data-item-unit-price]').textContent = Number(item.unit_price).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                row.querySelector('[data-item-line-total]').textContent = Number(item.line_total).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            }
        });
    };

    document.addEventListener('click', async (e) => {
        const updateBtn = e.target.closest('[data-update-cart]');
        if (updateBtn) {
            const id = updateBtn.dataset.updateCart;
            const qty = parseInt(document.querySelector(`[data-cart-qty-input="${id}"]`).value || '1', 10);
            try {
                const res = await window.bizAjax(`/buyer/cart/items/${id}`, {
                    method: 'PATCH',
                    body: JSON.stringify({ quantity: qty }),
                });
                syncSummary(res.data);
                window.showToast(res.message, 'success');
            } catch (err) {
                window.showToast(err.message, 'error');
            }
            return;
        }

        const removeBtn = e.target.closest('[data-remove-cart]');
        if (removeBtn) {
            const id = removeBtn.dataset.removeCart;
            try {
                const res = await window.bizAjax(`/buyer/cart/items/${id}`, { method: 'DELETE' });
                document.querySelector(`[data-cart-row="${id}"]`)?.remove();
                syncSummary(res.data);
                window.showToast(res.message, 'success');
                if (res.data.item_count === 0) {
                    window.location.reload();
                }
            } catch (err) {
                window.showToast(err.message, 'error');
            }
        }
    });
});
</script>
@endpush
