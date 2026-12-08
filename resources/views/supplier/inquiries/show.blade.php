@extends('layouts.dashboard')

@section('title', 'Respond to Inquiry ' . $inquiry->inquiry_number . ' – BizSupply')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('supplier.inquiries.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">← Back to Inquiries</a>
            <h1 class="text-2xl font-extrabold text-[#0b1f3a] mt-1">Inquiry {{ $inquiry->inquiry_number }}</h1>
        </div>
        <x-status-badge :status="$inquiry->status" />
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 grid md:grid-cols-2 gap-6 text-sm">
        <div class="space-y-2">
            <p class="text-xs font-bold uppercase text-slate-400">Product &amp; Volume</p>
            <p class="text-base font-bold text-[#0b1f3a]">{{ $inquiry->product?->name }}</p>
            <p>Requested Quantity: <strong>{{ number_format($inquiry->requested_quantity) }} {{ $inquiry->product?->unit }}</strong></p>
            <p>Buyer Target Price: <strong>{{ $inquiry->target_price ? '₹' . number_format($inquiry->target_price, 2) : 'Not specified' }}</strong></p>
            <p>Regular Price: <strong>₹{{ number_format($inquiry->product?->regular_price ?? 0, 2) }}</strong> (GST {{ $inquiry->product?->gst_rate }}%)</p>
        </div>
        <div class="space-y-2">
            <p class="text-xs font-bold uppercase text-slate-400">Buyer Details</p>
            <p class="font-bold text-[#0b1f3a]">{{ $inquiry->buyerCompany?->name ?? $inquiry->buyer?->name }}</p>
            <p>Contact: {{ $inquiry->buyer?->name }} ({{ $inquiry->buyer?->phone }})</p>
            <p>Delivery Location: {{ $inquiry->delivery_city ?: '—' }}, {{ $inquiry->delivery_state ?: '—' }}</p>
            <p class="text-slate-600 whitespace-pre-line pt-1">{{ $inquiry->requirements ?: 'No additional remarks.' }}</p>
        </div>
    </div>

    @if (!in_array($inquiry->status, ['closed', 'accepted'], true))
        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <h2 class="text-lg font-extrabold text-[#0b1f3a]">Send Quotation Response</h2>
            <form action="{{ route('supplier.inquiries.quotations.store', $inquiry) }}" method="POST" data-ajax-form class="grid sm:grid-cols-2 gap-4">
                @csrf
                <x-input label="Offered Unit Price (₹ Excl. GST)" name="offered_unit_price" type="number" step="0.01" :value="$inquiry->target_price ?: $inquiry->product?->lowest_slab_price" required />
                <x-input label="Available Quantity ({{ $inquiry->product?->unit }})" name="available_quantity" type="number" :value="$inquiry->requested_quantity" required />
                <x-input label="Delivery Time (Days)" name="delivery_days" type="number" :value="$inquiry->product?->lead_time_days ?? 5" required />
                <x-input label="Shipping Charge (₹)" name="shipping_charge" type="number" step="0.01" value="0" />
                <x-input label="Quotation Valid Until" name="valid_until" type="date" :value="now()->addDays(14)->format('Y-m-d')" required />
                <div></div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Terms &amp; Conditions</label>
                    <textarea name="terms_conditions" rows="3" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">50% advance via NEFT/RTGS, balance before dispatch. GST invoice provided.</textarea>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Additional Notes (Optional)</label>
                    <textarea name="notes" rows="2" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm"></textarea>
                </div>
                <div class="sm:col-span-2 flex justify-end">
                    <x-button type="submit" variant="navy">Submit Quotation</x-button>
                </div>
            </form>
        </div>
    @endif

    @if ($inquiry->quotations->isNotEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-3">
            <h2 class="text-base font-bold text-[#0b1f3a]">Previous Quotations Sent</h2>
            @foreach ($inquiry->quotations as $quote)
                <div class="border border-slate-200 rounded-xl p-4 flex items-center justify-between">
                    <div>
                        <p class="font-bold text-[#0b1f3a]">{{ $quote->quotation_number }} – ₹{{ number_format($quote->total_amount, 2) }}</p>
                        <p class="text-xs text-slate-500">Valid until {{ $quote->valid_until->format('d M Y') }} • {{ $quote->delivery_days }} days delivery</p>
                    </div>
                    <x-status-badge :status="$quote->status" />
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
