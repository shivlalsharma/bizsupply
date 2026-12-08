@extends('layouts.dashboard')

@section('title', 'All Quotations – Admin – BizSupply')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-[#0b1f3a]">Quotations Monitor</h1>
        <p class="text-sm text-slate-500 mt-1">Track supplier quotes, validity dates, and order conversion rates.</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3.5">Quote #</th>
                    <th class="px-5 py-3.5">Supplier</th>
                    <th class="px-5 py-3.5">Buyer</th>
                    <th class="px-5 py-3.5">Product</th>
                    <th class="px-5 py-3.5">Total Value</th>
                    <th class="px-5 py-3.5">Valid Until</th>
                    <th class="px-5 py-3.5">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($quotations as $quote)
                    <tr>
                        <td class="px-5 py-3.5 font-bold text-[#0b1f3a]">{{ $quote->quotation_number }}</td>
                        <td class="px-5 py-3.5">{{ $quote->supplierCompany?->name }}</td>
                        <td class="px-5 py-3.5">{{ $quote->buyer?->name }}</td>
                        <td class="px-5 py-3.5">{{ $quote->inquiry?->product?->name }}</td>
                        <td class="px-5 py-3.5 font-bold">₹{{ number_format($quote->total_amount, 2) }}</td>
                        <td class="px-5 py-3.5">{{ $quote->valid_until->format('d M Y') }}</td>
                        <td class="px-5 py-3.5"><x-status-badge :status="$quote->status" /></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-5 py-10 text-center text-slate-500">No quotations found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$quotations" />
</div>
@endsection
