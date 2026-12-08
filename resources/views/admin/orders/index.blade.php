@extends('layouts.dashboard')

@section('title', 'Manage Orders – Admin – BizSupply')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0b1f3a]">Marketplace Orders</h1>
            <p class="text-sm text-slate-500 mt-1">Oversee order fulfillment across all buyers and suppliers.</p>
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
                    <th class="px-5 py-3.5">Supplier</th>
                    <th class="px-5 py-3.5">Total</th>
                    <th class="px-5 py-3.5">Payment</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Update Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($orders as $order)
                    <tr>
                        <td class="px-5 py-3.5 font-bold text-[#0b1f3a]">{{ $order->order_number }}</td>
                        <td class="px-5 py-3.5">{{ $order->buyerCompany?->name ?? $order->buyer?->name }}</td>
                        <td class="px-5 py-3.5">{{ $order->supplierCompany?->name }}</td>
                        <td class="px-5 py-3.5 font-bold">₹{{ number_format($order->total_amount, 2) }}</td>
                        <td class="px-5 py-3.5"><x-status-badge :status="$order->payment_status" /></td>
                        <td class="px-5 py-3.5"><x-status-badge :status="$order->status" /></td>
                        <td class="px-5 py-3.5 text-right">
                            <form action="{{ route('admin.orders.status', $order) }}" method="POST" data-ajax-form data-reload-on-success="true" class="inline-flex items-center gap-1.5">
                                @csrf @method('PATCH')
                                <select name="status" class="rounded-lg border border-slate-300 px-2 py-1 text-xs">
                                    @foreach (\App\Models\Order::STATUSES as $st)
                                        <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-[#0b1f3a] text-white text-xs font-semibold cursor-pointer">Save</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-5 py-10 text-center text-slate-500">No orders found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$orders" />
</div>
@endsection
