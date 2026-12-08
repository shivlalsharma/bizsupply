@extends('layouts.app')

@section('title', $product->name . ' – BizSupply')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-10">
    <!-- Breadcrumb -->
    <nav class="text-xs text-slate-500 flex items-center gap-2">
        <a href="{{ route('home') }}" class="hover:text-blue-600">Home</a>
        <span>/</span>
        <a href="{{ route('products.index', ['category' => $product->category?->slug]) }}" class="hover:text-blue-600">{{ $product->category?->name }}</a>
        <span>/</span>
        <span class="text-slate-800 font-semibold truncate">{{ $product->name }}</span>
    </nav>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 lg:p-8 grid lg:grid-cols-12 gap-8">
        <!-- Product Gallery -->
        <div class="lg:col-span-5 space-y-3">
            <div class="aspect-[4/3] rounded-2xl bg-slate-100 overflow-hidden border border-slate-200">
                <img id="main-product-image" src="{{ $product->primary_image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
            </div>
            @if ($product->images->count() > 1)
                <div class="grid grid-cols-5 gap-2">
                    @foreach ($product->images as $img)
                        <button type="button" onclick="document.getElementById('main-product-image').src='{{ $img->url }}'" class="aspect-square rounded-xl overflow-hidden border border-slate-200 hover:border-blue-600 cursor-pointer">
                            <img src="{{ $img->url }}" alt="{{ $img->alt_text }}" class="w-full h-full object-cover">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Product Summary & Bulk Calculator -->
        <div class="lg:col-span-7 space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <span class="text-xs font-bold uppercase tracking-wider px-2.5 py-1 rounded-full bg-blue-50 text-blue-700">{{ $product->category?->name }}</span>
                <span class="text-xs text-slate-500">SKU: <span class="font-semibold text-slate-700">{{ $product->sku }}</span> • HSN: {{ $product->hsn_code ?: '4820' }}</span>
            </div>

            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0b1f3a]">{{ $product->name }}</h1>
                @if ($product->brand)
                    <p class="text-xs text-slate-500 mt-1">Brand: <span class="font-semibold text-slate-700">{{ $product->brand }}</span></p>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-4 text-xs text-slate-600">
                <div class="inline-flex items-center gap-1 text-amber-500 font-bold">
                    <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                    <span>{{ $product->average_rating ?: 'New' }}</span>
                    <span class="text-slate-400 font-normal">({{ $product->approvedReviews->count() }} reviews)</span>
                </div>
                <span>•</span>
                <span>MOQ: <strong class="text-[#0b1f3a]">{{ $product->moq }} {{ $product->unit }}</strong></span>
                <span>•</span>
                <span>Stock: <strong class="{{ $product->stock_quantity > 0 ? 'text-emerald-700' : 'text-rose-600' }}">{{ number_format($product->stock_quantity) }} {{ $product->unit }}</strong></span>
                <span>•</span>
                <span>Dispatch: <strong>{{ $product->lead_time_days }} days</strong></span>
            </div>

            <!-- Bulk Pricing Slabs -->
            <div class="bg-slate-50 rounded-2xl border border-slate-200 p-4">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">Wholesale Bulk Pricing Slabs (Excl. {{ $product->gst_rate }}% GST)</p>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div class="bg-white rounded-xl border border-slate-200 p-3">
                        <p class="text-[11px] text-slate-500">Standard Rate</p>
                        <p class="text-lg font-extrabold text-slate-700">₹{{ number_format($product->regular_price, 2) }}</p>
                        <p class="text-[11px] text-slate-400">per {{ $product->unit }}</p>
                    </div>
                    @foreach ($product->bulkPrices as $slab)
                        <div class="bg-white rounded-xl border border-blue-200 p-3">
                            <p class="text-[11px] font-semibold text-blue-700">
                                {{ $slab->min_qty }}{{ $slab->max_qty ? ' – ' . $slab->max_qty : '+' }} {{ $product->unit }}
                            </p>
                            <p class="text-lg font-extrabold text-[#0b1f3a]">₹{{ number_format($slab->unit_price, 2) }}</p>
                            <p class="text-[11px] text-emerald-600 font-medium">
                                Save {{ max(0, round((1 - $slab->unit_price / $product->regular_price) * 100)) }}%
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Live Quantity & Price Calculator -->
            <div class="bg-blue-50/70 rounded-2xl border border-blue-200 p-4 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <label for="calc-qty" class="block text-xs font-bold text-[#0b1f3a] uppercase">Order Quantity ({{ $product->unit }})</label>
                        <input
                            id="calc-qty"
                            type="number"
                            min="{{ $product->moq }}"
                            max="{{ max($product->moq, $product->stock_quantity) }}"
                            value="{{ $product->moq }}"
                            class="mt-1 w-36 rounded-xl border border-blue-300 bg-white px-3.5 py-2 text-base font-bold text-[#0b1f3a] focus:outline-none focus:border-blue-600"
                        />
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-slate-500">Applicable Unit Rate: <span id="calc-unit-price" class="font-bold text-[#0b1f3a]">₹{{ number_format($initialPricing['unit_price'], 2) }}</span></p>
                        <p class="text-2xl font-extrabold text-[#0b1f3a]" id="calc-total">₹{{ number_format($initialPricing['total'], 2) }}</p>
                        <p class="text-[11px] text-slate-500">Incl. {{ $product->gst_rate }}% GST (₹<span id="calc-gst">{{ number_format($initialPricing['gst_amount'], 2) }}</span>)</p>
                    </div>
                </div>
                <p id="calc-savings" class="text-xs font-semibold text-emerald-700 {{ $initialPricing['savings'] > 0 ? '' : 'hidden' }}">
                    Bulk slab discount saves you ₹<span>{{ number_format($initialPricing['savings'], 2) }}</span> on this quantity!
                </p>
            </div>

            <!-- Primary Actions -->
            <div class="flex flex-wrap gap-3">
                @if (!auth()->check() || auth()->user()->isBuyer())
                    <button
                        type="button"
                        data-add-to-cart
                        data-product-id="{{ $product->id }}"
                        data-qty-input="#calc-qty"
                        class="flex-1 min-w-[170px] px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm inline-flex items-center justify-center gap-2 cursor-pointer transition shadow-sm"
                    >
                        <i data-lucide="shopping-cart" class="w-4 h-4"></i> Add Bulk to Cart
                    </button>

                    <button
                        type="button"
                        onclick="@auth document.getElementById('send-inquiry-modal').classList.remove('hidden') @else window.location.href='{{ route('login') }}' @endauth"
                        class="flex-1 min-w-[170px] px-5 py-3 rounded-xl bg-[#0b1f3a] hover:bg-[#112d54] text-white font-bold text-sm inline-flex items-center justify-center gap-2 cursor-pointer transition shadow-sm"
                    >
                        <i data-lucide="message-square-plus" class="w-4 h-4"></i> Send Inquiry / Request Quote
                    </button>

                    <button
                        type="button"
                        data-toggle-wishlist
                        data-product-id="{{ $product->id }}"
                        class="px-4 py-3 rounded-xl border border-slate-300 hover:border-rose-300 {{ in_array($product->id, $wishlistProductIds, true) ? 'text-rose-600 bg-rose-50 border-rose-200' : 'text-slate-600' }} font-semibold text-sm inline-flex items-center gap-1.5 cursor-pointer"
                    >
                        <i data-lucide="heart" class="w-4 h-4"></i> Save
                    </button>
                @endif
            </div>

            <!-- Supplier Card -->
            <div class="border-t border-slate-200 pt-4 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#0b1f3a] text-white font-bold text-sm flex items-center justify-center">
                        {{ strtoupper(substr($product->company->name, 0, 2)) }}
                    </div>
                    <div>
                        <a href="{{ route('suppliers.show', $product->company->slug) }}" class="font-bold text-sm text-[#0b1f3a] hover:text-blue-700">
                            {{ $product->company->name }}
                        </a>
                        <p class="text-xs text-slate-500 capitalize">{{ $product->company->business_type }} • {{ $product->company->city }}, {{ $product->company->state }}</p>
                    </div>
                </div>
                <a href="{{ route('suppliers.show', $product->company->slug) }}" class="text-xs font-semibold text-blue-600 hover:underline">View Supplier →</a>
            </div>
        </div>
    </div>

    <!-- Description & Specifications -->
    <div class="grid lg:grid-cols-12 gap-8">
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="text-lg font-extrabold text-[#0b1f3a] mb-3">Product Description</h2>
            <p class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">{{ $product->description }}</p>

            @if (!empty($product->specifications))
                <h3 class="text-sm font-bold text-[#0b1f3a] uppercase tracking-wider mt-6 mb-3">Technical Specifications</h3>
                <div class="border border-slate-200 rounded-xl overflow-hidden divide-y divide-slate-200 text-sm">
                    @foreach ($product->specifications as $key => $val)
                        <div class="grid grid-cols-3 px-4 py-2.5 bg-slate-50/50">
                            <span class="font-semibold text-slate-600">{{ $key }}</span>
                            <span class="col-span-2 text-slate-800">{{ $val }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Buyer Reviews -->
        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-6 space-y-5">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-extrabold text-[#0b1f3a]">Buyer Reviews ({{ $product->approvedReviews->count() }})</h2>
                <span class="text-sm font-bold text-amber-600">{{ $product->average_rating ?: '0.0' }} / 5 ★</span>
            </div>

            @auth
                @if (auth()->user()->isBuyer())
                    <form action="{{ route('buyer.reviews.store', $product) }}" method="POST" data-ajax-form data-reload-on-success="true" class="bg-slate-50 rounded-xl p-4 border border-slate-200 space-y-3">
                        @csrf
                        <p class="text-xs font-bold uppercase tracking-wider text-[#0b1f3a]">Write a Buyer Review</p>
                        <div class="grid grid-cols-2 gap-2">
                            <select name="rating" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                                <option value="5">5 ★ – Excellent</option>
                                <option value="4">4 ★ – Very Good</option>
                                <option value="3">3 ★ – Average</option>
                                <option value="2">2 ★ – Fair</option>
                                <option value="1">1 ★ – Poor</option>
                            </select>
                            <input type="text" name="title" placeholder="Headline (optional)" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                        </div>
                        <textarea name="comment" rows="2" required placeholder="Share quality, packaging, or delivery feedback..." class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm"></textarea>
                        <x-button type="submit" size="sm" variant="primary">Submit Review</x-button>
                    </form>
                @endif
            @endauth

            <div class="space-y-4 max-h-96 overflow-y-auto pr-1">
                @forelse ($product->approvedReviews as $review)
                    <div class="border-b border-slate-100 pb-3 last:border-0">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold text-[#0b1f3a]">{{ $review->user?->name }}</span>
                            <span class="text-amber-500 font-bold">{{ str_repeat('★', $review->rating) }}</span>
                        </div>
                        @if ($review->title)
                            <p class="text-xs font-semibold text-slate-800 mt-1">{{ $review->title }}</p>
                        @endif
                        <p class="text-xs text-slate-600 mt-1">{{ $review->comment }}</p>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No buyer reviews yet for this product.</p>
                @endforelse
            </div>
        </div>
    </div>

    @if ($relatedProducts->isNotEmpty())
        <div>
            <h2 class="text-xl font-extrabold text-[#0b1f3a] mb-5">Similar Wholesale Products</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($relatedProducts as $rel)
                    <x-product-card :product="$rel" :in-wishlist="in_array($rel->id, $wishlistProductIds, true)" />
                @endforeach
            </div>
        </div>
    @endif
</div>

@auth
    @if (auth()->user()->isBuyer())
        <x-modal id="send-inquiry-modal" title="Send Bulk Inquiry / Request Quotation">
            <form action="{{ route('buyer.inquiries.store') }}" method="POST" data-ajax-form data-close-modal="send-inquiry-modal" data-reset-on-success="true" class="space-y-4">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <div class="bg-slate-50 rounded-xl p-3 border border-slate-200 text-xs">
                    <p class="font-bold text-[#0b1f3a]">{{ $product->name }}</p>
                    <p class="text-slate-500">Supplier: {{ $product->company->name }} • MOQ: {{ $product->moq }} {{ $product->unit }}</p>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <x-input label="Required Quantity ({{ $product->unit }})" name="requested_quantity" type="number" :value="$product->moq" required />
                    <x-input label="Target Price / Unit (₹ Optional)" name="target_price" type="number" step="0.01" placeholder="e.g. {{ $product->lowest_slab_price }}" />
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <x-input label="Delivery City" name="delivery_city" :value="auth()->user()->primaryCompany()?->city" placeholder="Pune" />
                    <x-input label="Delivery State" name="delivery_state" :value="auth()->user()->primaryCompany()?->state" placeholder="Maharashtra" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Additional Requirements</label>
                    <textarea name="requirements" rows="3" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm" placeholder="Custom branding, GST invoice, delivery schedule..."></textarea>
                    <p data-field-error="requirements" class="hidden mt-1 text-xs text-rose-600"></p>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <x-button variant="secondary" onclick="document.getElementById('send-inquiry-modal').classList.add('hidden')">Cancel</x-button>
                    <x-button type="submit" variant="navy">Submit Inquiry</x-button>
                </div>
            </form>
        </x-modal>
    @endif
@endauth
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const qtyInput = document.getElementById('calc-qty');
    const unitPriceEl = document.getElementById('calc-unit-price');
    const totalEl = document.getElementById('calc-total');
    const gstEl = document.getElementById('calc-gst');
    const savingsEl = document.getElementById('calc-savings');

    if (!qtyInput) return;

    let timer = null;
    qtyInput.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(async () => {
            const qty = Math.max(1, parseInt(qtyInput.value || '1', 10));
            try {
                const res = await window.bizAjax(`{{ route('products.calculate-price', $product) }}?quantity=${qty}`);
                const d = res.data;
                unitPriceEl.textContent = '₹' + Number(d.unit_price).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                totalEl.textContent = '₹' + Number(d.total).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                gstEl.textContent = Number(d.gst_amount).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                if (d.savings > 0) {
                    savingsEl.classList.remove('hidden');
                    savingsEl.querySelector('span').textContent = Number(d.savings).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                } else {
                    savingsEl.classList.add('hidden');
                }
            } catch {
                // ignore
            }
        }, 200);
    });
});
</script>
@endpush
