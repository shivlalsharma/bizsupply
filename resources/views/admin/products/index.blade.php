@extends('layouts.dashboard')

@section('title', 'Product Approvals – Admin – BizSupply')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0b1f3a]">Product Listings &amp; Approval Queue</h1>
            <p class="text-sm text-slate-500 mt-1">Review supplier listings, approve products, and toggle featured placements.</p>
        </div>
        <form method="GET" class="flex flex-wrap gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search product or SKU..." class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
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
                    <th class="px-5 py-3.5">Product</th>
                    <th class="px-5 py-3.5">Supplier</th>
                    <th class="px-5 py-3.5">Category</th>
                    <th class="px-5 py-3.5">Price / MOQ</th>
                    <th class="px-5 py-3.5">Featured</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Approval Action (AJAX)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($products as $product)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3.5">
                            <p class="font-bold text-[#0b1f3a]">{{ $product->name }}</p>
                            <p class="text-xs text-slate-500 font-mono">{{ $product->sku }}</p>
                        </td>
                        <td class="px-5 py-3.5">{{ $product->company?->name }}</td>
                        <td class="px-5 py-3.5">{{ $product->category?->name }}</td>
                        <td class="px-5 py-3.5">₹{{ number_format($product->regular_price, 2) }} <span class="text-xs text-slate-400">(MOQ {{ $product->moq }})</span></td>
                        <td class="px-5 py-3.5">
                            <form action="{{ route('admin.products.featured', $product) }}" method="POST" data-ajax-form data-reload-on-success="true">
                                @csrf @method('PATCH')
                                <button type="submit" class="px-2.5 py-1 rounded-lg text-xs font-semibold cursor-pointer {{ $product->is_featured ? 'bg-blue-100 text-blue-800' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $product->is_featured ? 'Featured' : 'Standard' }}
                                </button>
                            </form>
                        </td>
                        <td class="px-5 py-3.5"><x-status-badge :status="$product->approval_status" /></td>
                        <td class="px-5 py-3.5 text-right">
                            <div class="inline-flex gap-1.5">
                                <form action="{{ route('admin.products.approval', $product) }}" method="POST" data-ajax-form data-reload-on-success="true">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="approved">
                                    <x-button type="submit" size="xs" variant="success">Approve</x-button>
                                </form>
                                <form action="{{ route('admin.products.approval', $product) }}" method="POST" data-ajax-form data-reload-on-success="true">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="rejected">
                                    <x-button type="submit" size="xs" variant="danger">Reject</x-button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-5 py-10 text-center text-slate-500">No products found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$products" />
</div>
@endsection
