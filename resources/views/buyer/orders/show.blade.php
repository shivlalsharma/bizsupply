@extends('layouts.dashboard')

@section('title', 'Order ' . $order->order_number . ' – BizSupply')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <a href="{{ route('buyer.orders.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">← Back to Orders</a>
            <h1 class="text-2xl font-extrabold text-[#0b1f3a] mt-1">Order {{ $order->order_number }}</h1>
            <p class="text-xs text-slate-500">Supplier: {{ $order->supplierCompany?->name }} • Placed {{ $order->created_at->format('d M Y, h:i A') }}</p>
        </div>
        <div class="flex items-center gap-2">
            <x-status-badge :status="$order->payment_status" />
            <x-status-badge :status="$order->status" />
        </div>
    </div>

    <!-- Order Tracking Progress -->
    @if ($order->status !== 'cancelled')
        @php
            $steps = ['pending', 'confirmed', 'processing', 'packed', 'shipped', 'delivered'];
            $currentIdx = array_search($order->status, $steps, true);
        @endphp
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-4">Fulfillment Progress</h2>
            <div class="grid grid-cols-3 sm:grid-cols-6 gap-2 text-center">
                @foreach ($steps as $idx => $step)
                    @php $done = $currentIdx !== false && $idx <= $currentIdx; @endphp
                    <div class="p-2.5 rounded-xl border {{ $done ? 'bg-blue-50 border-blue-300 text-[#0b1f3a]' : 'bg-slate-50 border-slate-200 text-slate-400' }}">
                        <p class="text-[11px] font-bold uppercase">{{ $step }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 font-bold text-[#0b1f3a]">Order Items</div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3">Product</th>
                        <th class="px-5 py-3">SKU</th>
                        <th class="px-5 py-3">Qty</th>
                        <th class="px-5 py-3">Unit Price</th>
                        <th class="px-5 py-3">GST</th>
                        <th class="px-5 py-3 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($order->items as $item)
                        <tr>
                            <td class="px-5 py-3 font-bold text-[#0b1f3a]">{{ $item->product_name }}</td>
                            <td class="px-5 py-3 text-slate-500">{{ $item->sku }}</td>
                            <td class="px-5 py-3">{{ number_format($item->quantity) }} {{ $item->unit }}</td>
                            <td class="px-5 py-3">₹{{ number_format($item->unit_price, 2) }}</td>
                            <td class="px-5 py-3">₹{{ number_format($item->gst_amount, 2) }} ({{ $item->gst_rate }}%)</td>
                            <td class="px-5 py-3 text-right font-bold">₹{{ number_format($item->line_total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="grid md:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 text-sm space-y-2">
            <h3 class="font-bold text-[#0b1f3a] mb-2">Shipping Details</h3>
            @if ($order->shipping_snapshot)
                <p class="font-semibold">{{ $order->shipping_snapshot['contact_name'] ?? '' }} • {{ $order->shipping_snapshot['contact_phone'] ?? '' }}</p>
                <p class="text-slate-600">
                    {{ $order->shipping_snapshot['address_line_1'] ?? '' }}
                    {{ $order->shipping_snapshot['address_line_2'] ?? '' }},
                    {{ $order->shipping_snapshot['city'] ?? '' }},
                    {{ $order->shipping_snapshot['state'] ?? '' }} - {{ $order->shipping_snapshot['postal_code'] ?? '' }}
                </p>
            @else
                <p class="text-slate-500">Standard B2B shipping arrangement</p>
            @endif

            @if ($order->notes)
                <p class="text-xs text-slate-500 pt-2">Notes: {{ $order->notes }}</p>
            @endif
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-2 text-sm">
            <div class="flex justify-between"><span class="text-slate-500">Subtotal</span><span>₹{{ number_format($order->subtotal, 2) }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Total GST</span><span>₹{{ number_format($order->gst_amount, 2) }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Shipping</span><span>₹{{ number_format($order->shipping_amount, 2) }}</span></div>
            <div class="flex justify-between text-lg font-extrabold text-[#0b1f3a] pt-2 border-t border-slate-200">
                <span>Grand Total</span>
                <span>₹{{ number_format($order->total_amount, 2) }}</span>
            </div>

            @if (in_array($order->status, ['pending', 'confirmed'], true))
                <form action="{{ route('buyer.orders.cancel', $order) }}" method="POST" data-ajax-form data-reload-on-success="true" class="pt-3">
                    @csrf
                    @method('PATCH')
                    <x-button type="submit" variant="danger" size="sm">Cancel Order</x-button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
