@extends('layouts.dashboard')

@section('title', 'My Products – Supplier – BizSupply')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0b1f3a]">Wholesale Product Catalog</h1>
            <p class="text-sm text-slate-500 mt-1">Manage SKUs, bulk pricing slabs, inventory stock, and product images.</p>
        </div>
        <x-button :href="route('supplier.products.create')" variant="navy">
            <i data-lucide="plus" class="w-4 h-4"></i> Add Product
        </x-button>
    </div>

    <form method="GET" class="flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search product name or SKU..." class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm">
        <select name="status" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm">
            <option value="">All Approval Statuses</option>
            @foreach (['pending', 'approved', 'rejected'] as $st)
                <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
            @endforeach
        </select>
        <x-button type="submit" variant="primary" size="sm">Filter</x-button>
    </form>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3.5">Product</th>
                    <th class="px-5 py-3.5">SKU</th>
                    <th class="px-5 py-3.5">Category</th>
                    <th class="px-5 py-3.5">Price / MOQ</th>
                    <th class="px-5 py-3.5">Stock</th>
                    <th class="px-5 py-3.5">Approval</th>
                    <th class="px-5 py-3.5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($products as $product)
                    <tr class="hover:bg-slate-50/70" data-product-row="{{ $product->id }}">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                <img src="{{ $product->primary_image_url }}" alt="{{ $product->name }}" class="w-11 h-11 rounded-lg object-cover border border-slate-200">
                                <div>
                                    <p class="font-bold text-[#0b1f3a]">{{ $product->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $product->bulkPrices->count() }} bulk slab(s)</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 font-mono text-xs">{{ $product->sku }}</td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $product->category?->name }}</td>
                        <td class="px-5 py-3.5">
                            <p class="font-bold text-[#0b1f3a]">₹{{ number_format($product->regular_price, 2) }}</p>
                            <p class="text-xs text-slate-500">MOQ: {{ $product->moq }} {{ $product->unit }}</p>
                        </td>
                        <td class="px-5 py-3.5 font-semibold {{ $product->stock_quantity < 50 ? 'text-amber-600' : 'text-slate-700' }}">
                            {{ number_format($product->stock_quantity) }}
                        </td>
                        <td class="px-5 py-3.5"><x-status-badge :status="$product->approval_status" /></td>
                        <td class="px-5 py-3.5 text-right">
                            <div class="inline-flex items-center gap-2">
                                <x-button :href="route('supplier.products.edit', $product)" size="xs" variant="secondary">Edit</x-button>
                                <button
                                    type="button"
                                    data-delete-product="{{ $product->id }}"
                                    data-url="{{ route('supplier.products.destroy', $product) }}"
                                    class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-600 hover:text-white text-xs font-semibold cursor-pointer transition"
                                >
                                    Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-10 text-center text-slate-500">No products added yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$products" />
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('click', async (e) => {
    const btn = e.target.closest('[data-delete-product]');
    if (!btn) return;
    if (!confirm('Are you sure you want to delete this product?')) return;

    const id = btn.dataset.deleteProduct;
    try {
        const res = await window.bizAjax(btn.dataset.url, { method: 'DELETE' });
        document.querySelector(`[data-product-row="${id}"]`)?.remove();
        window.showToast(res.message, 'success');
    } catch (err) {
        window.showToast(err.message, 'error');
    }
});
</script>
@endpush
