@extends('layouts.dashboard')

@section('title', 'My Inquiries – BizSupply')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0b1f3a]">My Bulk Inquiries (RFQs)</h1>
            <p class="text-sm text-slate-500 mt-1">Monitor supplier responses and compare quotations.</p>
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
                    <th class="px-5 py-3.5">Product</th>
                    <th class="px-5 py-3.5">Supplier</th>
                    <th class="px-5 py-3.5">Qty</th>
                    <th class="px-5 py-3.5">Target Price</th>
                    <th class="px-5 py-3.5">Quotes</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($inquiries as $inquiry)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3.5 font-bold text-[#0b1f3a]">{{ $inquiry->inquiry_number }}</td>
                        <td class="px-5 py-3.5 font-medium text-slate-800">{{ $inquiry->product?->name }}</td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $inquiry->supplierCompany?->name }}</td>
                        <td class="px-5 py-3.5 font-semibold">{{ number_format($inquiry->requested_quantity) }} {{ $inquiry->product?->unit }}</td>
                        <td class="px-5 py-3.5">{{ $inquiry->target_price ? '₹' . number_format($inquiry->target_price, 2) : '—' }}</td>
                        <td class="px-5 py-3.5">{{ $inquiry->quotations->count() }}</td>
                        <td class="px-5 py-3.5"><x-status-badge :status="$inquiry->status" /></td>
                        <td class="px-5 py-3.5 text-right">
                            <x-button :href="route('buyer.inquiries.show', $inquiry)" size="xs" variant="secondary">View</x-button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-5 py-10 text-center text-slate-500">No inquiries submitted yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$inquiries" />
</div>
@endsection
