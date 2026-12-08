@extends('layouts.dashboard')

@section('title', 'Quotation ' . $quotation->quotation_number . ' – Supplier – BizSupply')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('supplier.quotations.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">← Back to Quotations</a>
            <h1 class="text-2xl font-extrabold text-[#0b1f3a] mt-1">Quotation {{ $quotation->quotation_number }}</h1>
        </div>
        <x-status-badge :status="$quotation->status" />
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4 text-sm">
        <div class="flex justify-between">
            <div>
                <p class="text-xs uppercase font-bold text-slate-400">Buyer</p>
                <p class="font-bold text-[#0b1f3a]">{{ $quotation->buyerCompany?->name ?? $quotation->buyer?->name }}</p>
            </div>
            <div class="text-right">
                <p class="text-xs uppercase font-bold text-slate-400">Valid Until</p>
                <p class="font-semibold">{{ $quotation->valid_until->format('d M Y') }}</p>
            </div>
        </div>

        <table class="w-full text-left border-t border-slate-200">
            <thead class="text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="py-2.5">Product</th>
                    <th class="py-2.5">Qty</th>
                    <th class="py-2.5">Offered Rate</th>
                    <th class="py-2.5 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($quotation->items as $item)
                    <tr>
                        <td class="py-3 font-semibold">{{ $item->product_name }}</td>
                        <td class="py-3">{{ number_format($item->quantity) }} {{ $item->unit }}</td>
                        <td class="py-3">₹{{ number_format($item->offered_unit_price, 2) }}</td>
                        <td class="py-3 text-right font-bold">₹{{ number_format($item->line_total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="border-t border-slate-200 pt-3 text-right space-y-1">
            <p>GST: ₹{{ number_format($quotation->gst_amount, 2) }} • Shipping: ₹{{ number_format($quotation->shipping_charge, 2) }}</p>
            <p class="text-lg font-extrabold text-[#0b1f3a]">Total: ₹{{ number_format($quotation->total_amount, 2) }}</p>
        </div>

        @if ($quotation->order)
            <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 flex items-center justify-between">
                <span class="font-semibold text-emerald-900">Converted to Order {{ $quotation->order->order_number }}</span>
                <x-button :href="route('supplier.orders.show', $quotation->order)" size="sm" variant="success">Manage Order</x-button>
            </div>
        @endif
    </div>
</div>
@endsection
