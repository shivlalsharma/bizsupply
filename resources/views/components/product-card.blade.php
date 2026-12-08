@props(['product', 'inWishlist' => false])

<div class="group bg-white rounded-2xl border border-slate-200/90 shadow-xs hover:shadow-lg hover:border-blue-200 transition-all duration-200 flex flex-col overflow-hidden">
    <div class="relative aspect-[4/3] bg-slate-100 overflow-hidden">
        <a href="{{ route('products.show', $product->slug) }}" class="block w-full h-full">
            <img
                src="{{ $product->primary_image_url }}"
                alt="{{ $product->name }}"
                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                loading="lazy"
            />
        </a>

        @if ($product->is_featured)
            <span class="absolute top-3 left-3 bg-[#0b1f3a] text-white text-[11px] font-semibold px-2.5 py-1 rounded-full shadow-xs">
                Featured
            </span>
        @endif

        @if (!auth()->check() || auth()->user()->isBuyer())
            <button
                type="button"
                data-toggle-wishlist
                data-product-id="{{ $product->id }}"
                title="Save to Wishlist"
                class="absolute top-3 right-3 w-8 h-8 rounded-full border flex items-center justify-center shadow-xs transition {{ $inWishlist ? 'text-rose-600 border-rose-200 bg-rose-50' : 'text-slate-500 border-slate-200 bg-white/95 hover:text-rose-600' }}"
            >
                <i data-lucide="heart" class="w-4 h-4"></i>
            </button>
        @endif
    </div>

    <div class="p-4 flex-1 flex flex-col">
        <div class="flex items-center justify-between gap-2 text-xs text-slate-500 mb-1.5">
            <span class="font-medium text-blue-700 truncate">{{ $product->category?->name }}</span>
            <span class="shrink-0">MOQ: {{ $product->moq }} {{ $product->unit }}</span>
        </div>

        <h3 class="text-sm font-bold text-[#0b1f3a] line-clamp-2 min-h-[2.5rem] group-hover:text-blue-700 transition">
            <a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
        </h3>

        <div class="mt-2 flex items-baseline gap-2">
            <span class="text-lg font-extrabold text-[#0b1f3a]">₹{{ number_format($product->lowest_slab_price, 2) }}</span>
            @if ($product->lowest_slab_price < (float) $product->regular_price)
                <span class="text-xs text-slate-400 line-through">₹{{ number_format($product->regular_price, 2) }}</span>
            @endif
            <span class="text-xs text-slate-500">/ {{ $product->unit }}</span>
        </div>

        <p class="mt-1 text-xs text-slate-500 truncate">
            by <a href="{{ route('suppliers.show', $product->company->slug) }}" class="font-medium text-slate-700 hover:text-blue-700">{{ $product->company?->name }}</a>
            @if ($product->company?->isApproved())
                <span class="inline-flex items-center text-emerald-600 ml-1" title="Verified Supplier">
                    <i data-lucide="badge-check" class="w-3.5 h-3.5"></i>
                </span>
            @endif
        </p>

        <div class="mt-auto pt-4 flex items-center gap-2">
            @if (!auth()->check() || auth()->user()->isBuyer())
                <button
                    type="button"
                    data-add-to-cart
                    data-product-id="{{ $product->id }}"
                    data-moq="{{ $product->moq }}"
                    class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold transition cursor-pointer"
                >
                    <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
                    Add Bulk
                </button>
            @endif
            <a
                href="{{ route('products.show', $product->slug) }}"
                class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg border border-slate-300 hover:border-blue-600 hover:text-blue-700 text-slate-700 text-xs font-semibold transition text-center"
            >
                Get Quote
            </a>
        </div>
    </div>
</div>
