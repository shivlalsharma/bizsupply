@extends('layouts.dashboard')

@section('title', 'Admin Control Tower – BizSupply')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-[#0b1f3a]">BizSupply Admin Control Tower</h1>
        <p class="text-sm text-slate-500 mt-1">Platform-wide governance, supplier verification, product approvals, and marketplace analytics.</p>
    </div>

    <!-- KPI Grid (Updated dynamically via AJAX) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase text-slate-500">Total Users</p>
            <p id="adm-total-users" class="text-3xl font-extrabold text-[#0b1f3a] mt-2">{{ $stats['total_users'] }}</p>
            <p class="text-xs text-slate-500 mt-1"><span id="adm-total-buyers">{{ $stats['total_buyers'] }}</span> Buyers • <span id="adm-total-suppliers">{{ $stats['total_suppliers'] }}</span> Suppliers</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase text-slate-500">Total Products</p>
            <p id="adm-total-products" class="text-3xl font-extrabold text-[#0b1f3a] mt-2">{{ $stats['total_products'] }}</p>
            <p class="text-xs text-amber-600 font-semibold mt-1"><span id="adm-pending-products">{{ $stats['pending_product_approvals'] }}</span> pending approval</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase text-slate-500">Total Orders</p>
            <p id="adm-total-orders" class="text-3xl font-extrabold text-[#0b1f3a] mt-2">{{ $stats['total_orders'] }}</p>
            <p class="text-xs text-amber-600 font-semibold mt-1"><span id="adm-pending-suppliers">{{ $stats['pending_supplier_approvals'] }}</span> suppliers awaiting KYC</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase text-slate-500">Gross Merchandise Value</p>
            <p class="text-3xl font-extrabold text-[#0b1f3a] mt-2">₹<span id="adm-total-revenue">{{ number_format($stats['total_revenue'], 2) }}</span></p>
        </div>
    </div>

    <!-- Charts -->
    <div class="grid lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <h2 class="font-bold text-[#0b1f3a] mb-4">Monthly User Registrations</h2>
            <div class="h-64">
                <canvas id="adminRegistrationsChart"></canvas>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <h2 class="font-bold text-[#0b1f3a] mb-4">Monthly Order Volume (₹)</h2>
            <div class="h-64">
                <canvas id="adminOrdersChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Pending Approvals Queues -->
    <div class="grid lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="font-bold text-[#0b1f3a]">Pending Supplier Verifications</h2>
                <a href="{{ route('admin.suppliers.index', ['status' => 'pending']) }}" class="text-xs font-semibold text-blue-600 hover:underline">Manage All</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($pendingSuppliers as $sup)
                    <div class="px-6 py-3.5 flex items-center justify-between gap-3">
                        <div>
                            <p class="font-bold text-sm text-[#0b1f3a]">{{ $sup->name }}</p>
                            <p class="text-xs text-slate-500">{{ $sup->city }}, {{ $sup->state }} • GST: {{ $sup->gst_number ?: 'N/A' }}</p>
                        </div>
                        <div class="flex gap-1.5">
                            <form action="{{ route('admin.suppliers.verification', $sup) }}" method="POST" data-ajax-form data-reload-on-success="true">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="approved">
                                <x-button type="submit" size="xs" variant="success">Approve</x-button>
                            </form>
                            <form action="{{ route('admin.suppliers.verification', $sup) }}" method="POST" data-ajax-form data-reload-on-success="true">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="rejected">
                                <x-button type="submit" size="xs" variant="danger">Reject</x-button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-sm text-slate-500 text-center">No pending supplier verifications.</div>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="font-bold text-[#0b1f3a]">Pending Product Approvals</h2>
                <a href="{{ route('admin.products.index', ['status' => 'pending']) }}" class="text-xs font-semibold text-blue-600 hover:underline">Manage All</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($pendingProducts as $prod)
                    <div class="px-6 py-3.5 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="font-bold text-sm text-[#0b1f3a] truncate">{{ $prod->name }}</p>
                            <p class="text-xs text-slate-500">{{ $prod->company?->name }} • ₹{{ number_format($prod->regular_price, 2) }}</p>
                        </div>
                        <div class="flex gap-1.5 shrink-0">
                            <form action="{{ route('admin.products.approval', $prod) }}" method="POST" data-ajax-form data-reload-on-success="true">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="approved">
                                <x-button type="submit" size="xs" variant="success">Approve</x-button>
                            </form>
                            <form action="{{ route('admin.products.approval', $prod) }}" method="POST" data-ajax-form data-reload-on-success="true">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="rejected">
                                <x-button type="submit" size="xs" variant="danger">Reject</x-button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-sm text-slate-500 text-center">All products have been reviewed.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', async () => {
    try {
        const res = await window.bizAjax(`{{ route('admin.dashboard.stats') }}`);
        const d = res.data;
        document.getElementById('adm-total-users').textContent = d.total_users;
        document.getElementById('adm-total-buyers').textContent = d.total_buyers;
        document.getElementById('adm-total-suppliers').textContent = d.total_suppliers;
        document.getElementById('adm-total-products').textContent = d.total_products;
        document.getElementById('adm-total-orders').textContent = d.total_orders;
        document.getElementById('adm-pending-products').textContent = d.pending_product_approvals;
        document.getElementById('adm-pending-suppliers').textContent = d.pending_supplier_approvals;
        document.getElementById('adm-total-revenue').textContent = Number(d.total_revenue).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

        if (window.Chart) {
            new window.Chart(document.getElementById('adminRegistrationsChart'), {
                type: 'line',
                data: {
                    labels: d.monthly_registrations.labels,
                    datasets: [{
                        label: 'New Accounts',
                        data: d.monthly_registrations.values,
                        borderColor: '#0b1f3a',
                        backgroundColor: 'rgba(37, 99, 235, 0.12)',
                        fill: true,
                        tension: 0.35,
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false }
            });

            new window.Chart(document.getElementById('adminOrdersChart'), {
                type: 'bar',
                data: {
                    labels: d.monthly_orders.labels,
                    datasets: [{
                        label: 'Order Revenue (₹)',
                        data: d.monthly_orders.values,
                        backgroundColor: '#2563eb',
                        borderRadius: 8,
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false }
            });
        }
    } catch {
        // ignore
    }
});
</script>
@endpush
