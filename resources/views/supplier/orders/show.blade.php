@extends('layouts.dashboard')

@section('title', 'Order ' . $order->order_number . ' – Supplier – BizSupply')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <a href="{{ route('supplier.orders.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">← Back to Orders</a>
            <h1 class="text-2xl font-extrabold text-[#0b1f3a] mt-1">Order {{ $order->order_number }}</h1>
            <p class="text-xs text-slate-500">Buyer: {{ $order->buyerCompany?->name ?? $order->buyer?->name }} • {{ $order->created_at->format('d M Y') }}</p>
        </div>

        <form action="{{ route('supplier.orders.status', $order) }}" method="POST" data-ajax-form data-reload-on-success="true" class="flex items-center gap-2">
            @csrf
            @method('PATCH')
            <select name="status" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-semibold">
                @foreach (\App\Models\Order::STATUSES as $st)
                    <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                @endforeach
            </select>
            <x-button type="submit" variant="navy" size="sm">Update Status</x-button>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 font-bold text-[#0b1f3a]">Line Items</div>
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3">Product</th>
                    <th class="px-5 py-3">Qty</th>
                    <th class="px-5 py-3">Unit Rate</th>
                    <th class="px-5 py-3">GST</th>
                    <th class="px-5 py-3 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($order->items as $item)
                    <tr>
                        <td class="px-5 py-3 font-bold">{{ $item->product_name }} <span class="text-xs text-slate-400">({{ $item->sku }})</span></td>
                        <td class="px-5 py-3">{{ number_format($item->quantity) }} {{ $item->unit }}</td>
                        <td class="px-5 py-3">₹{{ number_format($item->unit_price, 2) }}</td>
                        <td class="px-5 py-3">₹{{ number_format($item->gst_amount, 2) }}</td>
                        <td class="px-5 py-3 text-right font-bold">₹{{ number_format($item->line_total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="grid md:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 text-sm space-y-2">
            <h2 class="font-bold text-[#0b1f3a]">Dispatch Destination</h2>
            @if ($order->shipping_snapshot)
                <p class="font-semibold">{{ $order->shipping_snapshot['contact_name'] ?? '' }} • {{ $order->shipping_snapshot['contact_phone'] ?? '' }}</p>
                <p class="text-slate-600">{{ $order->shipping_snapshot['address_line_1'] ?? '' }}, {{ $order->shipping_snapshot['city'] ?? '' }}, {{ $order->shipping_snapshot['state'] ?? '' }} - {{ $order->shipping_snapshot['postal_code'] ?? '' }}</p>
            @else
                <p class="text-slate-500">Buyer standard company address</p>
            @endif
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-6 text-sm space-y-1.5">
            <div class="flex justify-between"><span>Subtotal</span><span>₹{{ number_format($order->subtotal, 2) }}</span></div>
            <div class="flex justify-between"><span>GST</span><span>₹{{ number_format($order->gst_amount, 2) }}</span></div>
            <div class="flex justify-between"><span>Shipping</span><span>₹{{ number_format($order->shipping_amount, 2) }}</span></div>
            <div class="flex justify-between text-lg font-extrabold text-[#0b1f3a] pt-2 border-t border-slate-200">
                <span>Order Total</span>
                <span>₹{{ number_format($order->total_amount, 2) }}</span>
            </div>
        </div>
    </div>
</div>
@endsection
