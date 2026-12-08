@extends('layouts.dashboard')

@section('title', 'Inquiry ' . $inquiry->inquiry_number . ' – BizSupply')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('buyer.inquiries.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">← Back to Inquiries</a>
            <h1 class="text-2xl font-extrabold text-[#0b1f3a] mt-1">Inquiry {{ $inquiry->inquiry_number }}</h1>
        </div>
        <x-status-badge :status="$inquiry->status" />
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 grid md:grid-cols-2 gap-6">
        <div class="space-y-2 text-sm">
            <p class="text-xs font-bold uppercase text-slate-400">Requested Product</p>
            <p class="text-base font-bold text-[#0b1f3a]">{{ $inquiry->product?->name }}</p>
            <p class="text-slate-600">Supplier: <strong>{{ $inquiry->supplierCompany?->name }}</strong></p>
            <p class="text-slate-600">Quantity: <strong>{{ number_format($inquiry->requested_quantity) }} {{ $inquiry->product?->unit }}</strong></p>
            <p class="text-slate-600">Target Price: <strong>{{ $inquiry->target_price ? '₹' . number_format($inquiry->target_price, 2) . '/' . $inquiry->product?->unit : 'Open' }}</strong></p>
        </div>
        <div class="space-y-2 text-sm">
            <p class="text-xs font-bold uppercase text-slate-400">Delivery &amp; Specifications</p>
            <p class="text-slate-600">Destination: <strong>{{ $inquiry->delivery_city ?: '—' }}, {{ $inquiry->delivery_state ?: '—' }}</strong></p>
            <p class="text-slate-600 whitespace-pre-line">{{ $inquiry->requirements ?: 'No additional notes provided.' }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
        <h2 class="text-lg font-extrabold text-[#0b1f3a]">Supplier Quotations ({{ $inquiry->quotations->count() }})</h2>
        @forelse ($inquiry->quotations as $quote)
            <div class="border border-slate-200 rounded-xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="font-bold text-[#0b1f3a]">{{ $quote->quotation_number }}</span>
                        <x-status-badge :status="$quote->status" />
                    </div>
                    <p class="text-xs text-slate-500 mt-1">
                        Total: <strong class="text-[#0b1f3a]">₹{{ number_format($quote->total_amount, 2) }}</strong> •
                        Delivery: {{ $quote->delivery_days }} days •
                        Valid until {{ $quote->valid_until->format('d M Y') }}
                    </p>
                </div>
                <x-button :href="route('buyer.quotations.show', $quote)" size="sm" variant="primary">Review Quotation</x-button>
            </div>
        @empty
            <p class="text-sm text-slate-500">Waiting for {{ $inquiry->supplierCompany?->name }} to respond with a quotation.</p>
        @endforelse
    </div>
</div>
@endsection
