@extends('layouts.dashboard')

@section('title', 'Received Inquiries – Supplier – BizSupply')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0b1f3a]">Buyer Inquiries (RFQs)</h1>
            <p class="text-sm text-slate-500 mt-1">Respond quickly with competitive bulk quotations to win wholesale orders.</p>
        </div>
        <form method="GET" class="flex gap-2">
            <select name="status" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                <option value="">All Statuses</option>
                @foreach (['open', 'quoted', 'accepted', 'rejected', 'closed'] as $st)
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
                    <th class="px-5 py-3.5">Inquiry #</th>
                    <th class="px-5 py-3.5">Buyer Company</th>
                    <th class="px-5 py-3.5">Product</th>
                    <th class="px-5 py-3.5">Qty</th>
                    <th class="px-5 py-3.5">Target Price</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($inquiries as $inq)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3.5 font-bold text-[#0b1f3a]">{{ $inq->inquiry_number }}</td>
                        <td class="px-5 py-3.5">
                            <p class="font-semibold">{{ $inq->buyerCompany?->name ?? $inq->buyer?->name }}</p>
                            <p class="text-xs text-slate-500">{{ $inq->delivery_city }}, {{ $inq->delivery_state }}</p>
                        </td>
                        <td class="px-5 py-3.5">{{ $inq->product?->name }}</td>
                        <td class="px-5 py-3.5 font-semibold">{{ number_format($inq->requested_quantity) }} {{ $inq->product?->unit }}</td>
                        <td class="px-5 py-3.5">{{ $inq->target_price ? '₹' . number_format($inq->target_price, 2) : '—' }}</td>
                        <td class="px-5 py-3.5"><x-status-badge :status="$inq->status" /></td>
                        <td class="px-5 py-3.5 text-right">
                            <x-button :href="route('supplier.inquiries.show', $inq)" size="xs" variant="primary">Respond / View</x-button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-5 py-10 text-center text-slate-500">No buyer inquiries yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$inquiries" />
</div>
@endsection
