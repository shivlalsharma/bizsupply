@extends('layouts.app')

@section('title', 'Verified Suppliers Directory – BizSupply')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-[#0b1f3a]">Verified Stationery Suppliers</h1>
            <p class="text-sm text-slate-500 mt-1">Connect with GST-verified manufacturers, wholesalers, and distributors across India</p>
        </div>

        <form action="{{ route('suppliers.index') }}" method="GET" class="flex flex-wrap gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search company or city..." class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm">
            <select name="business_type" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm">
                <option value="">All Business Types</option>
                @foreach (['manufacturer', 'wholesaler', 'distributor'] as $type)
                    <option value="{{ $type }}" {{ request('business_type') === $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                @endforeach
            </select>
            <x-button type="submit" variant="navy">Filter</x-button>
        </form>
    </div>

    @if ($suppliers->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500">
            No suppliers matched your search filters.
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($suppliers as $supplier)
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs hover:shadow-md transition flex flex-col">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-xl bg-[#0b1f3a] text-white font-bold text-lg flex items-center justify-center shrink-0">
                                {{ strtoupper(substr($supplier->name, 0, 2)) }}
                            </div>
                            <div>
                                <h2 class="font-bold text-[#0b1f3a]">{{ $supplier->name }}</h2>
                                <p class="text-xs text-slate-500 capitalize">{{ $supplier->business_type }} • {{ $supplier->city }}, {{ $supplier->state }}</p>
                            </div>
                        </div>
                        <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-700 bg-emerald-100 px-2.5 py-0.5 rounded-full">
                            <i data-lucide="badge-check" class="w-3.5 h-3.5"></i> Verified
                        </span>
                    </div>

                    <p class="text-xs text-slate-600 mt-4 flex-1 leading-relaxed">{{ $supplier->description }}</p>

                    <div class="mt-4 pt-4 border-t border-slate-100 grid grid-cols-2 gap-2 text-xs text-slate-500">
                        <div>Est.: <span class="font-semibold text-slate-700">{{ $supplier->established_year ?: 'N/A' }}</span></div>
                        <div>GST: <span class="font-semibold text-slate-700">{{ $supplier->gst_number ?: 'Verified' }}</span></div>
                    </div>

                    <div class="mt-4 flex items-center justify-between">
                        <span class="text-xs font-semibold text-blue-700">{{ $supplier->products_count }} Products</span>
                        <x-button :href="route('suppliers.show', $supplier->slug)" size="sm" variant="primary">View Storefront</x-button>
                    </div>
                </div>
            @endforeach
        </div>
        <x-pagination :paginator="$suppliers" />
    @endif
</div>
@endsection
