@extends('layouts.dashboard')

@section('title', 'Supplier Approvals – Admin – BizSupply')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0b1f3a]">Supplier Accounts &amp; Verification</h1>
            <p class="text-sm text-slate-500 mt-1">Verify GSTIN details and approve or reject supplier applications.</p>
        </div>
        <form method="GET" class="flex flex-wrap gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search company or GST..." class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
            <select name="status" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                <option value="">All Statuses</option>
                @foreach (['pending', 'approved', 'rejected'] as $st)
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
                    <th class="px-5 py-3.5">Company</th>
                    <th class="px-5 py-3.5">Type / Location</th>
                    <th class="px-5 py-3.5">GSTIN</th>
                    <th class="px-5 py-3.5">Products</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Verification Action (AJAX)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($suppliers as $company)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3.5">
                            <p class="font-bold text-[#0b1f3a]">{{ $company->name }}</p>
                            <p class="text-xs text-slate-500">{{ $company->email }}</p>
                        </td>
                        <td class="px-5 py-3.5 capitalize">{{ $company->business_type }} • {{ $company->city }}, {{ $company->state }}</td>
                        <td class="px-5 py-3.5 font-mono text-xs">{{ $company->gst_number ?: '—' }}</td>
                        <td class="px-5 py-3.5">{{ $company->products_count }}</td>
                        <td class="px-5 py-3.5"><x-status-badge :status="$company->verification_status" /></td>
                        <td class="px-5 py-3.5 text-right">
                            <div class="inline-flex gap-1.5">
                                <form action="{{ route('admin.suppliers.verification', $company) }}" method="POST" data-ajax-form data-reload-on-success="true">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="approved">
                                    <x-button type="submit" size="xs" variant="success">Approve</x-button>
                                </form>
                                <form action="{{ route('admin.suppliers.verification', $company) }}" method="POST" data-ajax-form data-reload-on-success="true">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="rejected">
                                    <x-button type="submit" size="xs" variant="danger">Reject</x-button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-10 text-center text-slate-500">No supplier accounts found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$suppliers" />
</div>
@endsection
