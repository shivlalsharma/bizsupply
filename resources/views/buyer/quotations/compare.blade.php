@extends('layouts.dashboard')

@section('title', 'Compare Quotations – BizSupply')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0b1f3a]">Compare Supplier Quotations</h1>
            <p class="text-sm text-slate-500 mt-1">Side-by-side comparison of offered unit prices, GST, shipping, and delivery lead times.</p>
        </div>
        <x-button :href="route('buyer.quotations.index')" variant="secondary" size="sm">All Quotations</x-button>
    </div>

    @if ($quotations->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500">
            No quotations available to compare yet. Send an inquiry on any product first.
        </div>
    @else
        @php
            $lowestTotal = $quotations->min('total_amount');
        @endphp
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5">
            @foreach ($quotations as $quote)
                @php $firstItem = $quote->items->first(); @endphp
                <div class="bg-white rounded-2xl border-2 {{ (float) $quote->total_amount === (float) $lowestTotal ? 'border-emerald-500 shadow-md' : 'border-slate-200' }} p-5 flex flex-col space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-500">{{ $quote->quotation_number }}</span>
                        @if ((float) $quote->total_amount === (float) $lowestTotal)
                            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800">Best Price</span>
                        @endif
                    </div>

                    <div>
                        <h2 class="font-bold text-[#0b1f3a]">{{ $quote->supplierCompany?->name }}</h2>
                        <p class="text-xs text-slate-500 mt-0.5 line-clamp-2">{{ $quote->inquiry?->product?->name }}</p>
                    </div>

                    <div class="bg-slate-50 rounded-xl p-3 space-y-2 text-xs">
                        <div class="flex justify-between">
                            <span class="text-slate-500">Unit Rate</span>
                            <span class="font-bold text-[#0b1f3a]">₹{{ $firstItem ? number_format($firstItem->offered_unit_price, 2) : '—' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Quantity</span>
                            <span class="font-semibold">{{ $firstItem?->quantity }} {{ $firstItem?->unit }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">GST</span>
                            <span>₹{{ number_format($quote->gst_amount, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Shipping</span>
                            <span>₹{{ number_format($quote->shipping_charge, 2) }}</span>
                        </div>
                        <div class="flex justify-between pt-2 border-t border-slate-200 text-sm font-extrabold text-[#0b1f3a]">
                            <span>Total</span>
                            <span>₹{{ number_format($quote->total_amount, 2) }}</span>
                        </div>
                    </div>

                    <div class="text-xs space-y-1 text-slate-600 flex-1">
                        <p>Lead Time: <strong>{{ $quote->delivery_days }} days</strong></p>
                        <p>Valid Until: <strong>{{ $quote->valid_until->format('d M Y') }}</strong></p>
                        <div class="pt-1"><x-status-badge :status="$quote->status" /></div>
                    </div>

                    <x-button :href="route('buyer.quotations.show', $quote)" variant="navy" size="sm" class="w-full">
                        Inspect &amp; Act
                    </x-button>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
