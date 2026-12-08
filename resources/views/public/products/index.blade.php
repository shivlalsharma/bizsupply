@extends('layouts.app')

@section('title', 'Wholesale Stationery Catalog – BizSupply')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0b1f3a]">Wholesale Stationery Catalog</h1>
            <p class="text-sm text-slate-500 mt-1">Showing <span id="catalog-total" class="font-bold text-[#0b1f3a]">{{ $products->total() }}</span> verified wholesale products</p>
        </div>
        <div class="flex items-center gap-3">
            <label for="filter-sort" class="text-xs font-semibold text-slate-500 uppercase">Sort by</label>
            <select id="filter-sort" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium focus:border-blue-600 focus:outline-none">
                <option value="latest" {{ request('sort') === 'latest' ? 'selected' : '' }}>Featured &amp; Latest</option>
                <option value="popular" {{ request('sort') === 'popular' ? 'selected' : '' }}>Most Popular</option>
                <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                <option value="moq_asc" {{ request('sort') === 'moq_asc' ? 'selected' : '' }}>Lowest MOQ</option>
            </select>
        </div>
    </div>

    <div class="grid lg:grid-cols-12 gap-6 items-start">
        <!-- Sidebar Filters -->
        <aside class="lg:col-span-3 bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-5">
            <div>
                <label for="filter-search" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Live Search</label>
                <div class="relative">
                    <input
                        id="filter-search"
                        type="text"
                        value="{{ request('q') }}"
                        placeholder="Keyword, SKU, brand..."
                        class="w-full rounded-xl border border-slate-300 pl-9 pr-3 py-2 text-sm focus:border-blue-600 focus:outline-none"
                    />
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-2.5"></i>
                </div>
            </div>

            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Category</p>
                <div class="space-y-1.5 max-h-60 overflow-y-auto pr-1">
                    <label class="flex items-center justify-between text-sm cursor-pointer py-1">
                        <span class="inline-flex items-center gap-2">
                            <input type="radio" name="filter-category" value="" class="text-blue-600" {{ !request('category') ? 'checked' : '' }}>
                            <span>All Categories</span>
                        </span>
                    </label>
                    @foreach ($categories as $category)
                        <label class="flex items-center justify-between text-sm cursor-pointer py-1">
                            <span class="inline-flex items-center gap-2 truncate">
                                <input type="radio" name="filter-category" value="{{ $category->slug }}" class="text-blue-600" {{ request('category') === $category->slug ? 'checked' : '' }}>
                                <span class="truncate">{{ $category->name }}</span>
                            </span>
                            <span class="text-xs text-slate-400">{{ $category->products_count }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Price Range (₹ / Unit)</p>
                <div class="grid grid-cols-2 gap-2">
                    <input id="filter-min-price" type="number" min="0" value="{{ request('min_price') }}" placeholder="Min ₹" class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                    <input id="filter-max-price" type="number" min="0" value="{{ request('max_price') }}" placeholder="Max ₹" class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                </div>
            </div>

            <div>
                <label for="filter-max-moq" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Max MOQ</label>
                <input id="filter-max-moq" type="number" min="1" value="{{ request('max_moq') }}" placeholder="e.g. 100" class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
            </div>

            <div class="flex gap-2 pt-2">
                <button id="apply-filters-btn" type="button" class="flex-1 px-4 py-2 rounded-xl bg-[#0b1f3a] hover:bg-[#112d54] text-white text-sm font-semibold cursor-pointer transition">
                    Apply
                </button>
                <button id="reset-filters-btn" type="button" class="px-3 py-2 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 text-sm font-semibold cursor-pointer">
                    Reset
                </button>
            </div>
        </aside>

        <!-- Dynamic AJAX Results Grid -->
        <div class="lg:col-span-9 relative">
            <div id="catalog-loading" class="hidden absolute inset-0 bg-white/70 backdrop-blur-[1px] z-10 rounded-2xl flex items-center justify-center">
                <div class="flex items-center gap-2.5 bg-[#0b1f3a] text-white px-4 py-2.5 rounded-xl text-sm font-semibold shadow-lg">
                    <span class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                    Updating Catalog...
                </div>
            </div>

            <div id="catalog-grid-container">
                @include('public.products._grid', ['products' => $products, 'wishlistProductIds' => $wishlistProductIds])
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const searchEl = document.getElementById('filter-search');
    const sortEl = document.getElementById('filter-sort');
    const minPriceEl = document.getElementById('filter-min-price');
    const maxPriceEl = document.getElementById('filter-max-price');
    const maxMoqEl = document.getElementById('filter-max-moq');
    const applyBtn = document.getElementById('apply-filters-btn');
    const resetBtn = document.getElementById('reset-filters-btn');
    const gridContainer = document.getElementById('catalog-grid-container');
    const loadingEl = document.getElementById('catalog-loading');
    const totalEl = document.getElementById('catalog-total');

    let debounceTimer = null;

    const getParams = (page = 1) => {
        const params = new URLSearchParams();
        if (searchEl.value.trim()) params.set('q', searchEl.value.trim());
        const checkedCat = document.querySelector('input[name="filter-category"]:checked');
        if (checkedCat && checkedCat.value) params.set('category', checkedCat.value);
        if (minPriceEl.value) params.set('min_price', minPriceEl.value);
        if (maxPriceEl.value) params.set('max_price', maxPriceEl.value);
        if (maxMoqEl.value) params.set('max_moq', maxMoqEl.value);
        if (sortEl.value && sortEl.value !== 'latest') params.set('sort', sortEl.value);
        if (page > 1) params.set('page', page);
        return params;
    };

    const fetchCatalog = async (page = 1) => {
        const params = getParams(page);
        loadingEl.classList.remove('hidden');
        try {
            const res = await window.bizAjax(`{{ route('products.filter') }}?${params.toString()}`);
            gridContainer.innerHTML = res.data.html;
            totalEl.textContent = res.data.total;
            const newUrl = params.toString() ? `{{ route('products.index') }}?${params.toString()}` : `{{ route('products.index') }}`;
            window.history.replaceState({}, '', newUrl);
            window.refreshIcons();
        } catch (err) {
            window.showToast(err.message || 'Failed to load products.', 'error');
        } finally {
            loadingEl.classList.add('hidden');
        }
    };

    searchEl.addEventListener('input', () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => fetchCatalog(1), 320);
    });

    document.querySelectorAll('input[name="filter-category"]').forEach((radio) => {
        radio.addEventListener('change', () => fetchCatalog(1));
    });

    sortEl.addEventListener('change', () => fetchCatalog(1));
    applyBtn.addEventListener('click', () => fetchCatalog(1));

    resetBtn.addEventListener('click', () => {
        searchEl.value = '';
        minPriceEl.value = '';
        maxPriceEl.value = '';
        maxMoqEl.value = '';
        sortEl.value = 'latest';
        const allRadio = document.querySelector('input[name="filter-category"][value=""]');
        if (allRadio) allRadio.checked = true;
        fetchCatalog(1);
    });

    // Dynamic AJAX Pagination
    gridContainer.addEventListener('click', (e) => {
        const pageLink = e.target.closest('#catalog-pagination a[href]');
        if (!pageLink) return;
        e.preventDefault();
        const url = new URL(pageLink.href);
        const page = parseInt(url.searchParams.get('page') || '1', 10);
        fetchCatalog(page);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
});
</script>
@endpush
