@extends('layouts.dashboard')

@section('title', 'Received Quotations – BizSupply')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0b1f3a]">Received Quotations</h1>
            <p class="text-sm text-slate-500 mt-1">Review supplier pricing, accept offers, or convert directly into bulk orders.</p>
        </div>
        <x-button :href="route('buyer.quotations.compare')" variant="navy" size="sm">
            <i data-lucide="columns-3" class="w-4 h-4"></i> Compare Side-by-Side
        </x-button>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3.5">Quote #</th>
                    <th class="px-5 py-3.5">Product</th>
                    <th class="px-5 py-3.5">Supplier</th>
                    <th class="px-5 py-3.5">Total Amount</th>
                    <th class="px-5 py-3.5">Delivery</th>
                    <th class="px-5 py-3.5">Valid Until</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($quotations as $quote)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3.5 font-bold text-[#0b1f3a]">{{ $quote->quotation_number }}</td>
                        <td class="px-5 py-3.5">{{ $quote->inquiry?->product?->name }}</td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $quote->supplierCompany?->name }}</td>
                        <td class="px-5 py-3.5 font-bold text-[#0b1f3a]">₹{{ number_format($quote->total_amount, 2) }}</td>
                        <td class="px-5 py-3.5">{{ $quote->delivery_days }} days</td>
                        <td class="px-5 py-3.5">{{ $quote->valid_until->format('d M Y') }}</td>
                        <td class="px-5 py-3.5"><x-status-badge :status="$quote->status" /></td>
                        <td class="px-5 py-3.5 text-right">
                            <x-button :href="route('buyer.quotations.show', $quote)" size="xs" variant="primary">Open Quote</x-button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-5 py-10 text-center text-slate-500">No quotations received yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$quotations" />
</div>
@endsection
