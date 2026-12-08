@extends('layouts.app')

@section('title', 'BizSupply – India\'s B2B Wholesale Stationery Marketplace')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-br from-[#0b1f3a] via-[#112d54] to-[#183d70] text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20 grid lg:grid-cols-12 gap-10 items-center">
        <div class="lg:col-span-7 space-y-6">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-500/20 border border-blue-400/30 text-blue-200 text-xs font-semibold">
                <i data-lucide="shield-check" class="w-4 h-4 text-blue-300"></i> Verified Indian Manufacturers &amp; Wholesalers
            </span>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
                Source Bulk Stationery Directly From Verified Suppliers
            </h1>
            <p class="text-base sm:text-lg text-slate-300 max-w-2xl leading-relaxed">
                Compare factory-direct slab pricing, request custom RFQs, negotiate bulk quotations, and manage wholesale procurement for retail shops, schools, and corporates across India.
            </p>

            <form action="{{ route('products.index') }}" method="GET" class="bg-white p-1.5 rounded-2xl shadow-xl flex flex-col sm:flex-row gap-2 max-w-2xl">
                <input
                    type="text"
                    name="q"
                    placeholder="Search A4 Copier Paper, Gel Pens, Arch Files, Packaging Tapes..."
                    class="flex-1 px-4 py-3 text-sm text-slate-900 rounded-xl focus:outline-none"
                />
                <button type="submit" class="px-6 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm inline-flex items-center justify-center gap-2 cursor-pointer transition">
                    <i data-lucide="search" class="w-4 h-4"></i> Find Bulk Deals
                </button>
            </form>

            <div class="flex flex-wrap items-center gap-6 pt-2 text-xs sm:text-sm text-slate-300">
                <div class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400"></i> GST Invoicing</div>
                <div class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400"></i> Tiered Slab Pricing</div>
                <div class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400"></i> Instant RFQ Quotes</div>
            </div>
        </div>

        <div class="lg:col-span-5 grid grid-cols-2 gap-4">
            <div class="bg-white/10 backdrop-blur-xs border border-white/15 rounded-2xl p-5">
                <i data-lucide="layers" class="w-7 h-7 text-blue-300 mb-3"></i>
                <p class="text-2xl font-extrabold">30+ SKUs</p>
                <p class="text-xs text-slate-300 mt-1">Paper, writing, filing, office &amp; packaging essentials</p>
            </div>
            <div class="bg-white/10 backdrop-blur-xs border border-white/15 rounded-2xl p-5">
                <i data-lucide="building-2" class="w-7 h-7 text-emerald-300 mb-3"></i>
                <p class="text-2xl font-extrabold">100% Verified</p>
                <p class="text-xs text-slate-300 mt-1">GST &amp; business-checked Indian suppliers</p>
            </div>
            <div class="bg-white/10 backdrop-blur-xs border border-white/15 rounded-2xl p-5">
                <i data-lucide="indian-rupee" class="w-7 h-7 text-amber-300 mb-3"></i>
                <p class="text-2xl font-extrabold">Up to 38% Off</p>
                <p class="text-xs text-slate-300 mt-1">Automatic bulk volume slab discounts</p>
            </div>
            <div class="bg-white/10 backdrop-blur-xs border border-white/15 rounded-2xl p-5">
                <i data-lucide="file-spreadsheet" class="w-7 h-7 text-sky-300 mb-3"></i>
                <p class="text-2xl font-extrabold">RFQ to Order</p>
                <p class="text-xs text-slate-300 mt-1">Compare quotes &amp; convert in one click</p>
            </div>
        </div>
    </div>
</section>

<!-- Product Categories -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-extrabold text-[#0b1f3a]">Wholesale Stationery Categories</h2>
            <p class="text-sm text-slate-500 mt-1">Explore bulk supplies organized by retail and corporate procurement needs</p>
        </div>
        <a href="{{ route('categories.index') }}" class="text-sm font-semibold text-blue-600 hover:underline inline-flex items-center gap-1">
            All Categories <i data-lucide="arrow-right" class="w-4 h-4"></i>
        </a>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-3.5">
        @foreach ($categories as $category)
            <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="group bg-white rounded-2xl border border-slate-200 p-4 text-center hover:border-blue-400 hover:shadow-md transition">
                <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-700 group-hover:bg-[#0b1f3a] group-hover:text-white flex items-center justify-center mx-auto mb-3 transition">
                    <i data-lucide="{{ $category->icon ?: 'package' }}" class="w-5 h-5"></i>
                </div>
                <p class="text-xs font-bold text-[#0b1f3a] line-clamp-2">{{ $category->name }}</p>
                <p class="text-[11px] text-slate-400 mt-1">{{ $category->products_count }} items</p>
            </a>
        @endforeach
    </div>
</section>

<!-- Featured Products -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-extrabold text-[#0b1f3a]">Featured Bulk Deals</h2>
            <p class="text-sm text-slate-500 mt-1">Top factory-direct wholesale listings with tiered pricing slabs</p>
        </div>
        <a href="{{ route('products.index') }}" class="text-sm font-semibold text-blue-600 hover:underline inline-flex items-center gap-1">
            View Catalog <i data-lucide="arrow-right" class="w-4 h-4"></i>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach ($featuredProducts as $product)
            <x-product-card :product="$product" />
        @endforeach
    </div>
</section>

<!-- Popular Products -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-extrabold text-[#0b1f3a]">Popular Among Retail Buyers</h2>
            <p class="text-sm text-slate-500 mt-1">Fast-moving office, school, and stationery supplies</p>
        </div>
        <a href="{{ route('products.index', ['sort' => 'popular']) }}" class="text-sm font-semibold text-blue-600 hover:underline inline-flex items-center gap-1">
            Explore More <i data-lucide="arrow-right" class="w-4 h-4"></i>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach ($popularProducts as $product)
            <x-product-card :product="$product" />
        @endforeach
    </div>
</section>

<!-- Verified Suppliers -->
<section class="bg-white border-y border-slate-200 py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-2xl font-extrabold text-[#0b1f3a]">Verified Stationery Suppliers</h2>
                <p class="text-sm text-slate-500 mt-1">Partner directly with audited manufacturers and pan-India wholesalers</p>
            </div>
            <a href="{{ route('suppliers.index') }}" class="text-sm font-semibold text-blue-600 hover:underline inline-flex items-center gap-1">
                Supplier Directory <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($verifiedSuppliers as $supplier)
                <a href="{{ route('suppliers.show', $supplier->slug) }}" class="group rounded-2xl border border-slate-200 p-5 hover:border-blue-300 hover:shadow-md transition bg-slate-50/40">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-xl bg-[#0b1f3a] text-white font-bold text-lg flex items-center justify-center shrink-0">
                                {{ strtoupper(substr($supplier->name, 0, 2)) }}
                            </div>
                            <div>
                                <h3 class="font-bold text-[#0b1f3a] group-hover:text-blue-700 transition">{{ $supplier->name }}</h3>
                                <p class="text-xs text-slate-500 capitalize">{{ $supplier->business_type }} • {{ $supplier->city }}, {{ $supplier->state }}</p>
                            </div>
                        </div>
                        <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded-full">
                            <i data-lucide="badge-check" class="w-3.5 h-3.5"></i> Verified
                        </span>
                    </div>
                    <p class="text-xs text-slate-600 mt-3 line-clamp-2">{{ $supplier->description }}</p>
                    <div class="mt-4 pt-3 border-t border-slate-200 flex items-center justify-between text-xs text-slate-500">
                        <span>{{ $supplier->products_count }} Listed Products</span>
                        <span class="font-semibold text-blue-600">View Catalog →</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- How It Works & Why Choose Us -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-14">
    <div>
        <div class="text-center max-w-2xl mx-auto mb-10">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0b1f3a]">How BizSupply Works</h2>
            <p class="text-sm text-slate-500 mt-2">From bulk discovery to negotiated quotations and tracked GST-compliant dispatch</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ([
                ['step' => '01', 'icon' => 'search', 'title' => 'Discover Bulk SKUs', 'desc' => 'Filter verified stationery products by category, MOQ, and tiered volume pricing.'],
                ['step' => '02', 'icon' => 'message-square-plus', 'title' => 'Send RFQ Inquiry', 'desc' => 'Specify required quantity, target price, and delivery city directly to manufacturers.'],
                ['step' => '03', 'icon' => 'columns-3', 'title' => 'Compare Quotations', 'desc' => 'Evaluate multiple supplier offers side-by-side on unit rate, GST, and delivery lead time.'],
                ['step' => '04', 'icon' => 'truck', 'title' => 'Convert & Track Orders', 'desc' => 'Convert accepted quotes into confirmed orders or place multi-vendor cart orders.'],
            ] as $item)
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center">
                            <i data-lucide="{{ $item['icon'] }}" class="w-5 h-5"></i>
                        </div>
                        <span class="text-xs font-extrabold text-slate-300">STEP {{ $item['step'] }}</span>
                    </div>
                    <h3 class="font-bold text-[#0b1f3a]">{{ $item['title'] }}</h3>
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">{{ $item['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Why Choose Us -->
    <div class="bg-[#0b1f3a] rounded-3xl p-8 sm:p-12 text-white grid lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-6 space-y-4">
            <h2 class="text-2xl sm:text-3xl font-extrabold">Built Specifically for Wholesale Stationery Trade</h2>
            <p class="text-sm text-slate-300 leading-relaxed">
                Whether you run a neighborhood stationery shop, supply educational institutions, or manage corporate office procurement, BizSupply replaces messy phone-call follow-ups with structured digital RFQs and transparent slab pricing.
            </p>
            <div class="flex flex-wrap gap-3 pt-2">
                <a href="{{ route('register', ['role' => 'buyer']) }}" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 font-bold text-sm transition">Register as Buyer</a>
                <a href="{{ route('register', ['role' => 'supplier']) }}" class="px-5 py-2.5 rounded-xl bg-white text-[#0b1f3a] hover:bg-slate-100 font-bold text-sm transition">Become a Supplier</a>
            </div>
        </div>
        <div class="lg:col-span-6 grid sm:grid-cols-2 gap-4">
            @foreach ([
                ['icon' => 'shield-check', 'title' => 'GST-Verified Partners', 'desc' => 'Admin-audited business registration and GSTIN verification.'],
                ['icon' => 'percent', 'title' => 'Dynamic Slab Rates', 'desc' => 'Automatic price recalculation as your order volume grows.'],
                ['icon' => 'clock', 'title' => 'Fast Quote Turnaround', 'desc' => 'Real-time notifications keep buyers and suppliers synced.'],
                ['icon' => 'bar-chart-2', 'title' => 'Procurement Analytics', 'desc' => 'Track inquiries, spend, and fulfillment across every order.'],
            ] as $perk)
                <div class="bg-white/10 border border-white/10 rounded-2xl p-4">
                    <i data-lucide="{{ $perk['icon'] }}" class="w-5 h-5 text-blue-300 mb-2"></i>
                    <h4 class="font-bold text-sm">{{ $perk['title'] }}</h4>
                    <p class="text-xs text-slate-300 mt-1">{{ $perk['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
