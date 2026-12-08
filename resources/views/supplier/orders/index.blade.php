@extends('layouts.dashboard')

@section('title', 'Supplier Orders – BizSupply')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0b1f3a]">Wholesale Orders Fulfillment</h1>
            <p class="text-sm text-slate-500 mt-1">Confirm, pack, ship, and track bulk buyer orders.</p>
        </div>
        <form method="GET" class="flex gap-2">
            <select name="status" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                <option value="">All Statuses</option>
                @foreach (\App\Models\Order::STATUSES as $st)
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
                    <th class="px-5 py-3.5">Buyer</th>
                    <th class="px-5 py-3.5">Items</th>
                    <th class="px-5 py-3.5">Total</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5">Update Status (AJAX)</th>
                    <th class="px-5 py-3.5 text-right">Details</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($orders as $order)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3.5 font-bold text-[#0b1f3a]">{{ $order->order_number }}</td>
                        <td class="px-5 py-3.5">{{ $order->buyerCompany?->name ?? $order->buyer?->name }}</td>
                        <td class="px-5 py-3.5">{{ $order->items->count() }} SKU(s)</td>
                        <td class="px-5 py-3.5 font-bold">₹{{ number_format($order->total_amount, 2) }}</td>
                        <td class="px-5 py-3.5"><x-status-badge :status="$order->status" data-order-badge="{{ $order->id }}" /></td>
                        <td class="px-5 py-3.5">
                            <form action="{{ route('supplier.orders.status', $order) }}" method="POST" data-ajax-form data-reload-on-success="true" class="flex items-center gap-1.5">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="rounded-lg border border-slate-300 px-2 py-1 text-xs">
                                    @foreach (\App\Models\Order::STATUSES as $st)
                                        <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-blue-600 text-white text-xs font-semibold cursor-pointer">Save</button>
                            </form>
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <x-button :href="route('supplier.orders.show', $order)" size="xs" variant="secondary">View</x-button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-5 py-10 text-center text-slate-500">No orders received yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$orders" />
</div>
@endsection
