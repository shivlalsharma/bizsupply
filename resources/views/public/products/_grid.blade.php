@if ($products->isEmpty())
    <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center">
        <i data-lucide="package-search" class="w-12 h-12 text-slate-300 mx-auto mb-3"></i>
        <h3 class="text-base font-bold text-[#0b1f3a]">No Wholesale Products Found</h3>
        <p class="text-sm text-slate-500 mt-1">Try adjusting your search keywords, category, or price range filters.</p>
    </div>
@else
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
        @foreach ($products as $product)
            <x-product-card :product="$product" :in-wishlist="in_array($product->id, $wishlistProductIds ?? [], true)" />
        @endforeach
    </div>

    <div id="catalog-pagination" class="mt-6">
        <x-pagination :paginator="$products" />
    </div>
@endif
