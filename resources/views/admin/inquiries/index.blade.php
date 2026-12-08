@extends('layouts.dashboard')

@section('title', 'All Inquiries – Admin – BizSupply')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-[#0b1f3a]">Marketplace Inquiries Monitor</h1>
        <p class="text-sm text-slate-500 mt-1">Platform-wide visibility into buyer RFQs across all stationery categories.</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3.5">Inquiry #</th>
                    <th class="px-5 py-3.5">Buyer</th>
                    <th class="px-5 py-3.5">Supplier</th>
                    <th class="px-5 py-3.5">Product</th>
                    <th class="px-5 py-3.5">Qty</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($inquiries as $inq)
                    <tr>
                        <td class="px-5 py-3.5 font-bold text-[#0b1f3a]">{{ $inq->inquiry_number }}</td>
                        <td class="px-5 py-3.5">{{ $inq->buyerCompany?->name ?? $inq->buyer?->name }}</td>
                        <td class="px-5 py-3.5">{{ $inq->supplierCompany?->name }}</td>
                        <td class="px-5 py-3.5">{{ $inq->product?->name }}</td>
                        <td class="px-5 py-3.5">{{ number_format($inq->requested_quantity) }}</td>
                        <td class="px-5 py-3.5"><x-status-badge :status="$inq->status" /></td>
                        <td class="px-5 py-3.5 text-slate-500">{{ $inq->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-5 py-10 text-center text-slate-500">No inquiries found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$inquiries" />
</div>
@endsection
