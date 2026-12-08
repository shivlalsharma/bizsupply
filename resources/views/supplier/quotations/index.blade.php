@extends('layouts.dashboard')

@section('title', 'Sent Quotations – Supplier – BizSupply')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-[#0b1f3a]">Sent Quotations</h1>
        <p class="text-sm text-slate-500 mt-1">Track buyer responses and quote-to-order conversions.</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3.5">Quote #</th>
                    <th class="px-5 py-3.5">Buyer</th>
                    <th class="px-5 py-3.5">Product</th>
                    <th class="px-5 py-3.5">Total Value</th>
                    <th class="px-5 py-3.5">Valid Until</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($quotations as $quote)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3.5 font-bold text-[#0b1f3a]">{{ $quote->quotation_number }}</td>
                        <td class="px-5 py-3.5">{{ $quote->buyerCompany?->name ?? $quote->buyer?->name }}</td>
                        <td class="px-5 py-3.5">{{ $quote->inquiry?->product?->name }}</td>
                        <td class="px-5 py-3.5 font-bold">₹{{ number_format($quote->total_amount, 2) }}</td>
                        <td class="px-5 py-3.5">{{ $quote->valid_until->format('d M Y') }}</td>
                        <td class="px-5 py-3.5"><x-status-badge :status="$quote->status" /></td>
                        <td class="px-5 py-3.5 text-right">
                            <x-button :href="route('supplier.quotations.show', $quote)" size="xs" variant="secondary">View</x-button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-5 py-10 text-center text-slate-500">No quotations sent yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$quotations" />
</div>
@endsection
