@extends('layouts.dashboard')

@section('title', 'Payments – Admin – BizSupply')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-[#0b1f3a]">Payments &amp; Settlement Ledger</h1>
        <p class="text-sm text-slate-500 mt-1">Verify NEFT/RTGS, UPI, and trade credit settlements.</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3.5">Reference</th>
                    <th class="px-5 py-3.5">Order #</th>
                    <th class="px-5 py-3.5">Buyer</th>
                    <th class="px-5 py-3.5">Method</th>
                    <th class="px-5 py-3.5">Amount</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($payments as $payment)
                    <tr>
                        <td class="px-5 py-3.5 font-mono text-xs font-bold text-[#0b1f3a]">{{ $payment->transaction_reference }}</td>
                        <td class="px-5 py-3.5 font-semibold">{{ $payment->order?->order_number }}</td>
                        <td class="px-5 py-3.5">{{ $payment->order?->buyer?->name }}</td>
                        <td class="px-5 py-3.5 uppercase text-xs">{{ str_replace('_', ' ', $payment->payment_method) }}</td>
                        <td class="px-5 py-3.5 font-bold">₹{{ number_format($payment->amount, 2) }}</td>
                        <td class="px-5 py-3.5"><x-status-badge :status="$payment->status" /></td>
                        <td class="px-5 py-3.5 text-right">
                            <form action="{{ route('admin.payments.status', $payment) }}" method="POST" data-ajax-form data-reload-on-success="true" class="inline-flex gap-1.5">
                                @csrf @method('PATCH')
                                <select name="status" class="rounded-lg border border-slate-300 px-2 py-1 text-xs">
                                    @foreach (['pending', 'completed', 'failed', 'refunded'] as $st)
                                        <option value="{{ $st }}" {{ $payment->status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-blue-600 text-white text-xs font-semibold cursor-pointer">Update</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-5 py-10 text-center text-slate-500">No payments recorded.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$payments" />
</div>
@endsection
