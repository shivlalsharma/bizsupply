@extends('layouts.dashboard')

@section('title', 'Supplier Dashboard – BizSupply')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0b1f3a]">Supplier Wholesale Dashboard</h1>
            <p class="text-sm text-slate-500 mt-1">{{ $company?->name }} • Manage inventory, RFQs, quotations, and fulfillment</p>
        </div>
        <x-button :href="route('supplier.products.create')" variant="navy" size="sm">
            <i data-lucide="plus" class="w-4 h-4"></i> Add New Product
        </x-button>
    </div>

    @if ($company && $company->verification_status === 'pending')
        <x-alert type="warning">
            Your supplier account is currently <strong>pending admin verification</strong>. Once approved, your approved products will appear across the public BizSupply marketplace.
        </x-alert>
    @endif

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase text-slate-500">Total Products</p>
            <p id="sup-total-products" class="text-3xl font-extrabold text-[#0b1f3a] mt-2">{{ $stats['total_products'] }}</p>
            <p class="text-xs text-slate-500 mt-1"><span id="sup-approved-products" class="font-semibold text-emerald-700">{{ $stats['approved_products'] }}</span> approved</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase text-slate-500">Buyer Inquiries</p>
            <p id="sup-total-inquiries" class="text-3xl font-extrabold text-[#0b1f3a] mt-2">{{ $stats['total_inquiries'] }}</p>
            <p class="text-xs text-slate-500 mt-1"><span id="sup-pending-quotes" class="font-semibold text-amber-600">{{ $stats['pending_quotations'] }}</span> open RFQs</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase text-slate-500">Total Orders</p>
            <p id="sup-total-orders" class="text-3xl font-extrabold text-[#0b1f3a] mt-2">{{ $stats['total_orders'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase text-slate-500">Total Revenue</p>
            <p class="text-3xl font-extrabold text-[#0b1f3a] mt-2">₹<span id="sup-total-revenue">{{ number_format($stats['total_revenue'], 2) }}</span></p>
        </div>
    </div>

    <div class="grid lg:grid-cols-12 gap-6">
        <!-- Sales Chart -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <h2 class="font-bold text-[#0b1f3a] mb-4">Monthly Wholesale Sales (₹)</h2>
            <div class="h-64">
                <canvas id="supplierSalesChart"></canvas>
            </div>
        </div>

        <!-- Recent Inquiries -->
        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="font-bold text-[#0b1f3a]">Recent Buyer Inquiries</h2>
                <a href="{{ route('supplier.inquiries.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">View All</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($recentInquiries as $inq)
                    <div class="px-6 py-3.5 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <a href="{{ route('supplier.inquiries.show', $inq) }}" class="font-bold text-sm text-[#0b1f3a] hover:text-blue-600">{{ $inq->inquiry_number }}</a>
                            <p class="text-xs text-slate-500 truncate">{{ $inq->product?->name }} • {{ $inq->requested_quantity }} units</p>
                            <p class="text-[11px] text-slate-400">{{ $inq->buyerCompany?->name ?? $inq->buyer?->name }}</p>
                        </div>
                        <x-status-badge :status="$inq->status" />
                    </div>
                @empty
                    <div class="p-6 text-sm text-slate-500 text-center">No inquiries received yet.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="font-bold text-[#0b1f3a]">Recent Orders</h2>
            <a href="{{ route('supplier.orders.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">Manage All Orders</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3">Order #</th>
                        <th class="px-5 py-3">Buyer</th>
                        <th class="px-5 py-3">Amount</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($recentOrders as $order)
                        <tr>
                            <td class="px-5 py-3 font-bold text-[#0b1f3a]">{{ $order->order_number }}</td>
                            <td class="px-5 py-3">{{ $order->buyerCompany?->name ?? $order->buyer?->name }}</td>
                            <td class="px-5 py-3 font-bold">₹{{ number_format($order->total_amount, 2) }}</td>
                            <td class="px-5 py-3"><x-status-badge :status="$order->status" /></td>
                            <td class="px-5 py-3 text-right">
                                <x-button :href="route('supplier.orders.show', $order)" size="xs" variant="secondary">Manage</x-button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-6 text-center text-slate-500">No orders yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', async () => {
    try {
        const res = await window.bizAjax(`{{ route('supplier.dashboard.stats') }}`);
        const d = res.data;
        document.getElementById('sup-total-products').textContent = d.total_products;
        document.getElementById('sup-approved-products').textContent = d.approved_products;
        document.getElementById('sup-total-inquiries').textContent = d.total_inquiries;
        document.getElementById('sup-pending-quotes').textContent = d.pending_quotations;
        document.getElementById('sup-total-orders').textContent = d.total_orders;
        document.getElementById('sup-total-revenue').textContent = Number(d.total_revenue).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

        const ctx = document.getElementById('supplierSalesChart');
        if (ctx && window.Chart) {
            new window.Chart(ctx, {
                type: 'bar',
                data: {
                    labels: d.monthly_sales.labels,
                    datasets: [{
                        label: 'Sales (₹)',
                        data: d.monthly_sales.values,
                        backgroundColor: '#2563eb',
                        borderRadius: 8,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                }
            });
        }
    } catch {
        // ignore
    }
});
</script>
@endpush
