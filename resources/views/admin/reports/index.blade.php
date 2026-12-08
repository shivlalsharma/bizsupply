@extends('layouts.dashboard')

@section('title', 'Reports & Analytics – Admin – BizSupply')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-[#0b1f3a]">Marketplace Reports &amp; Analytics</h1>
        <p class="text-sm text-slate-500 mt-1">Order fulfillment breakdown, revenue trends, and platform growth.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs font-bold uppercase text-slate-500">Total Platform Revenue</p>
            <p class="text-3xl font-extrabold text-[#0b1f3a] mt-2">₹{{ number_format($stats['total_revenue'], 2) }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs font-bold uppercase text-slate-500">Total Registered Users</p>
            <p class="text-3xl font-extrabold text-[#0b1f3a] mt-2">{{ $stats['total_users'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs font-bold uppercase text-slate-500">Total Bulk Orders</p>
            <p class="text-3xl font-extrabold text-[#0b1f3a] mt-2">{{ $stats['total_orders'] }}</p>
        </div>
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="font-bold text-[#0b1f3a] mb-4">Order Status Breakdown</h2>
            <div class="h-64">
                <canvas id="orderStatusChart"></canvas>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="font-bold text-[#0b1f3a] mb-4">Monthly Revenue Trend (₹)</h2>
            <div class="h-64">
                <canvas id="reportRevenueChart"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (!window.Chart) return;
    const statusData = @json($stats['order_status_breakdown']);
    const monthlyOrders = @json($stats['monthly_orders']);

    new window.Chart(document.getElementById('orderStatusChart'), {
        type: 'doughnut',
        data: {
            labels: Object.keys(statusData).map((s) => s.toUpperCase()),
            datasets: [{
                data: Object.values(statusData),
                backgroundColor: ['#f59e0b', '#2563eb', '#0ea5e9', '#06b6d4', '#8b5cf6', '#10b981', '#ef4444'],
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    new window.Chart(document.getElementById('reportRevenueChart'), {
        type: 'bar',
        data: {
            labels: monthlyOrders.labels,
            datasets: [{
                label: 'Revenue (₹)',
                data: monthlyOrders.values,
                backgroundColor: '#0b1f3a',
                borderRadius: 8,
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });
});
</script>
@endpush
