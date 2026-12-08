@extends('layouts.dashboard')

@section('title', 'Quotation ' . $quotation->quotation_number . ' – BizSupply')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <a href="{{ route('buyer.quotations.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">← Back to Quotations</a>
            <h1 class="text-2xl font-extrabold text-[#0b1f3a] mt-1">Quotation {{ $quotation->quotation_number }}</h1>
            <p class="text-xs text-slate-500">From {{ $quotation->supplierCompany?->name }} • Inquiry {{ $quotation->inquiry?->inquiry_number }}</p>
        </div>
        <x-status-badge :status="$quotation->status" />
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-5">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">Product</th>
                        <th class="px-4 py-3">SKU</th>
                        <th class="px-4 py-3">Qty</th>
                        <th class="px-4 py-3">Offered Unit Price</th>
                        <th class="px-4 py-3">GST %</th>
                        <th class="px-4 py-3 text-right">Line Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($quotation->items as $item)
                        <tr>
                            <td class="px-4 py-3 font-bold text-[#0b1f3a]">{{ $item->product_name }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $item->sku }}</td>
                            <td class="px-4 py-3 font-semibold">{{ number_format($item->quantity) }} {{ $item->unit }}</td>
                            <td class="px-4 py-3">₹{{ number_format($item->offered_unit_price, 2) }}</td>
                            <td class="px-4 py-3">{{ $item->gst_rate }}%</td>
                            <td class="px-4 py-3 text-right font-bold">₹{{ number_format($item->line_total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="grid md:grid-cols-2 gap-6 pt-4 border-t border-slate-200">
            <div class="text-sm space-y-2">
                <p><span class="text-slate-500">Delivery Lead Time:</span> <strong>{{ $quotation->delivery_days }} days</strong></p>
                <p><span class="text-slate-500">Valid Until:</span> <strong>{{ $quotation->valid_until->format('d M Y') }}</strong></p>
                @if ($quotation->terms_conditions)
                    <div>
                        <p class="text-xs font-bold uppercase text-slate-400 mt-3">Terms &amp; Conditions</p>
                        <p class="text-slate-600 text-xs whitespace-pre-line mt-1">{{ $quotation->terms_conditions }}</p>
                    </div>
                @endif
            </div>

            <div class="bg-slate-50 rounded-xl p-4 space-y-2 text-sm">
                <div class="flex justify-between"><span class="text-slate-500">Subtotal</span><span>₹{{ number_format($quotation->subtotal, 2) }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">GST</span><span>₹{{ number_format($quotation->gst_amount, 2) }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Shipping</span><span>₹{{ number_format($quotation->shipping_charge, 2) }}</span></div>
                <div class="flex justify-between text-base font-extrabold text-[#0b1f3a] pt-2 border-t border-slate-200">
                    <span>Total Quotation Value</span>
                    <span>₹{{ number_format($quotation->total_amount, 2) }}</span>
                </div>
            </div>
        </div>

        @if ($quotation->order)
            <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 flex items-center justify-between">
                <p class="text-sm font-semibold text-emerald-900">Converted to Order {{ $quotation->order->order_number }}</p>
                <x-button :href="route('buyer.orders.show', $quotation->order)" size="sm" variant="success">View Order</x-button>
            </div>
        @elseif (in_array($quotation->status, ['sent', 'accepted'], true))
            <div class="flex flex-wrap items-center justify-between gap-4 pt-4 border-t border-slate-200">
                <div class="flex gap-2">
                    @if ($quotation->status === 'sent')
                        <form action="{{ route('buyer.quotations.respond', $quotation) }}" method="POST" data-ajax-form data-reload-on-success="true">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="decision" value="accept">
                            <x-button type="submit" variant="success">Accept Quotation</x-button>
                        </form>
                        <form action="{{ route('buyer.quotations.respond', $quotation) }}" method="POST" data-ajax-form data-reload-on-success="true">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="decision" value="reject">
                            <x-button type="submit" variant="danger">Reject</x-button>
                        </form>
                    @endif
                </div>

                <form action="{{ route('buyer.quotations.convert', $quotation) }}" method="POST" data-ajax-form class="flex flex-wrap items-center gap-2">
                    @csrf
                    @if ($addresses->isNotEmpty())
                        <select name="shipping_address_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            @foreach ($addresses as $addr)
                                <option value="{{ $addr->id }}">{{ $addr->label ?: $addr->city }} ({{ $addr->postal_code }})</option>
                            @endforeach
                        </select>
                    @endif
                    <x-button type="submit" variant="navy">Convert to Bulk Order</x-button>
                </form>
            </div>
        @endif
    </div>
</div>
@endsection
