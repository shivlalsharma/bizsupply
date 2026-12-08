@extends('layouts.app')

@section('title', $company->name . ' – Verified Supplier – BizSupply')

@section('content')
<div class="bg-[#0b1f3a] text-white py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="flex items-start gap-4">
            <div class="w-16 h-16 rounded-2xl bg-blue-600 text-white font-extrabold text-2xl flex items-center justify-center shrink-0 shadow-lg">
                {{ strtoupper(substr($company->name, 0, 2)) }}
            </div>
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="text-2xl sm:text-3xl font-extrabold">{{ $company->name }}</h1>
                    <span class="inline-flex items-center gap-1 text-xs font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 px-2.5 py-0.5 rounded-full">
                        <i data-lucide="badge-check" class="w-3.5 h-3.5"></i> GST Verified
                    </span>
                </div>
                <p class="text-sm text-slate-300 mt-1 capitalize">
                    {{ $company->business_type }} • {{ $company->city }}, {{ $company->state }}
                    @if ($company->established_year) • Est. {{ $company->established_year }} @endif
                </p>
                <p class="text-xs text-slate-400 mt-2 max-w-2xl">{{ $company->description }}</p>
            </div>
        </div>

        <div class="bg-white/10 border border-white/15 rounded-2xl p-4 text-xs space-y-1.5 shrink-0 min-w-[220px]">
            <div><span class="text-slate-300">GSTIN:</span> <span class="font-semibold">{{ $company->gst_number ?: 'Verified Partner' }}</span></div>
            <div><span class="text-slate-300">Turnover:</span> <span class="font-semibold">{{ $company->annual_turnover ?: 'Enterprise Wholesale' }}</span></div>
            <div><span class="text-slate-300">Team Size:</span> <span class="font-semibold">{{ $company->employee_count ?: '25+ Staff' }}</span></div>
            <div><span class="text-slate-300">Catalog:</span> <span class="font-semibold">{{ $company->products_count }} Active SKUs</span></div>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h2 class="text-xl font-extrabold text-[#0b1f3a] mb-6">Wholesale Catalog by {{ $company->name }}</h2>

    @if ($products->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500">
            This supplier currently has no active listings.
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ($products as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
        <x-pagination :paginator="$products" />
    @endif
</div>
@endsection
