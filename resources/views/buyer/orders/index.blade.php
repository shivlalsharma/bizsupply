@extends('layouts.dashboard')

@section('title', 'My Bulk Orders – BizSupply')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0b1f3a]">My Wholesale Orders</h1>
            <p class="text-sm text-slate-500 mt-1">Track shipment milestones, invoices, and payment statuses.</p>
        </div>
        <form method="GET" class="flex gap-2">
            <select name="status" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                <option value="">All Statuses</option>
                @foreach (['pending', 'confirmed', 'processing', 'packed', 'shipped', 'delivered', 'cancelled'] as $st)
                    <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                @endforeach
            </select>
            <x-button type="submit" variant="navy" size="sm">Filter</x-button>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3.5">Order #</th>
                    <th class="px-5 py-3.5">Supplier</th>
                    <th class="px-5 py-3.5">Items</th>
                    <th class="px-5 py-3.5">Total</th>
                    <th class="px-5 py-3.5">Payment</th>
                    <th class="px-5 py-3.5">Order Status</th>
                    <th class="px-5 py-3.5">Placed On</th>
                    <th class="px-5 py-3.5 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($orders as $order)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3.5 font-bold text-[#0b1f3a]">{{ $order->order_number }}</td>
                        <td class="px-5 py-3.5">{{ $order->supplierCompany?->name }}</td>
                        <td class="px-5 py-3.5">{{ $order->items->count() }} SKU(s)</td>
                        <td class="px-5 py-3.5 font-bold text-[#0b1f3a]">₹{{ number_format($order->total_amount, 2) }}</td>
                        <td class="px-5 py-3.5"><x-status-badge :status="$order->payment_status" /></td>
                        <td class="px-5 py-3.5"><x-status-badge :status="$order->status" /></td>
                        <td class="px-5 py-3.5 text-slate-500">{{ $order->created_at->format('d M Y') }}</td>
                        <td class="px-5 py-3.5 text-right">
                            <x-button :href="route('buyer.orders.show', $order)" size="xs" variant="primary">Track Order</x-button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-5 py-10 text-center text-slate-500">No bulk orders placed yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$orders" />
</div>
@endsection
