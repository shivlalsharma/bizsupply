@extends('layouts.dashboard')

@section('title', 'Buyer Dashboard – BizSupply')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0b1f3a]">Buyer Procurement Dashboard</h1>
            <p class="text-sm text-slate-500 mt-1">Track your RFQs, compare supplier quotations, and manage bulk orders.</p>
        </div>
        <div class="flex gap-2">
            <x-button :href="route('products.index')" variant="primary" size="sm">
                <i data-lucide="search" class="w-4 h-4"></i> Browse Catalog
            </x-button>
            <x-button :href="route('buyer.quotations.compare')" variant="navy" size="sm">
                <i data-lucide="columns-3" class="w-4 h-4"></i> Compare Quotes
            </x-button>
        </div>
    </div>

    <!-- Stats Cards (Refreshed dynamically via AJAX) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <div class="flex items-center justify-between text-slate-500 text-xs font-semibold uppercase">
                <span>Total Inquiries</span>
                <i data-lucide="message-square" class="w-4 h-4 text-blue-600"></i>
            </div>
            <p id="stat-total-inquiries" class="text-3xl font-extrabold text-[#0b1f3a] mt-2">{{ $stats['total_inquiries'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <div class="flex items-center justify-between text-slate-500 text-xs font-semibold uppercase">
                <span>Received Quotations</span>
                <i data-lucide="file-spreadsheet" class="w-4 h-4 text-indigo-600"></i>
            </div>
            <p id="stat-received-quotations" class="text-3xl font-extrabold text-[#0b1f3a] mt-2">{{ $stats['received_quotations'] }}</p>
            <p class="text-xs text-slate-500 mt-1"><span id="stat-pending-quotations" class="font-semibold text-blue-600">{{ $stats['pending_quotations'] }}</span> awaiting your response</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <div class="flex items-center justify-between text-slate-500 text-xs font-semibold uppercase">
                <span>Total Orders</span>
                <i data-lucide="package-check" class="w-4 h-4 text-emerald-600"></i>
            </div>
            <p id="stat-total-orders" class="text-3xl font-extrabold text-[#0b1f3a] mt-2">{{ $stats['total_orders'] }}</p>
            <p class="text-xs text-slate-500 mt-1">Total Spend: ₹<span id="stat-total-spend" class="font-semibold text-[#0b1f3a]">{{ number_format($stats['total_spend'], 2) }}</span></p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <div class="flex items-center justify-between text-slate-500 text-xs font-semibold uppercase">
                <span>Saved Wishlist</span>
                <i data-lucide="heart" class="w-4 h-4 text-rose-600"></i>
            </div>
            <p id="stat-wishlist-count" class="text-3xl font-extrabold text-[#0b1f3a] mt-2">{{ $stats['wishlist_count'] }}</p>
            <p class="text-xs text-slate-500 mt-1"><span id="stat-unread-notifications" class="font-semibold text-amber-600">{{ $stats['unread_notifications'] }}</span> unread alerts</p>
        </div>
    </div>

    <div class="grid lg:grid-cols-12 gap-6">
        <!-- Recent Orders -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="font-bold text-[#0b1f3a]">Recent Orders</h2>
                <a href="{{ route('buyer.orders.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">View All</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($recentOrders as $order)
                    <div class="px-6 py-3.5 flex items-center justify-between gap-4 hover:bg-slate-50">
                        <div>
                            <a href="{{ route('buyer.orders.show', $order) }}" class="font-bold text-sm text-[#0b1f3a] hover:text-blue-600">{{ $order->order_number }}</a>
                            <p class="text-xs text-slate-500">{{ $order->supplierCompany?->name }} • {{ $order->items->count() }} item(s)</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-bold text-[#0b1f3a]">₹{{ number_format($order->total_amount, 2) }}</p>
                            <x-status-badge :status="$order->status" />
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-sm text-slate-500 text-center">No bulk orders placed yet.</div>
                @endforelse
            </div>
        </div>

        <!-- Recent Quotations & Notifications -->
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                    <h2 class="font-bold text-[#0b1f3a]">Latest Quotations</h2>
                    <a href="{{ route('buyer.quotations.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">View All</a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($recentQuotations as $quote)
                        <div class="px-6 py-3 flex items-center justify-between gap-3">
                            <div>
                                <a href="{{ route('buyer.quotations.show', $quote) }}" class="text-sm font-bold text-[#0b1f3a] hover:text-blue-600">{{ $quote->quotation_number }}</a>
                                <p class="text-xs text-slate-500 truncate max-w-[180px]">{{ $quote->supplierCompany?->name }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-bold text-[#0b1f3a]">₹{{ number_format($quote->total_amount, 2) }}</p>
                                <x-status-badge :status="$quote->status" />
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-sm text-slate-500 text-center">No supplier quotations received yet.</div>
                    @endforelse
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                    <h2 class="font-bold text-[#0b1f3a]">Recent Notifications</h2>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($notifications as $n)
                        <div class="px-6 py-3 text-xs">
                            <p class="font-bold text-[#0b1f3a]">{{ $n->data['title'] ?? 'Update' }}</p>
                            <p class="text-slate-600 mt-0.5">{{ $n->data['message'] ?? '' }}</p>
                            <p class="text-[11px] text-slate-400 mt-1">{{ $n->created_at->diffForHumans() }}</p>
                        </div>
                    @empty
                        <div class="p-6 text-sm text-slate-500 text-center">No alerts yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Wishlist Quick Preview -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-[#0b1f3a]">Saved Wishlist Products</h2>
            <a href="{{ route('buyer.wishlist.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">Manage Wishlist</a>
        </div>
        @if ($wishlistItems->isEmpty())
            <p class="text-sm text-slate-500">Your wishlist is empty. Save products while browsing the catalog.</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach ($wishlistItems as $item)
                    @if ($item->product)
                        <x-product-card :product="$item->product" :in-wishlist="true" />
                    @endif
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', async () => {
    try {
        const res = await window.bizAjax(`{{ route('buyer.dashboard.stats') }}`);
        const d = res.data;
        document.getElementById('stat-total-inquiries').textContent = d.total_inquiries;
        document.getElementById('stat-received-quotations').textContent = d.received_quotations;
        document.getElementById('stat-pending-quotations').textContent = d.pending_quotations;
        document.getElementById('stat-total-orders').textContent = d.total_orders;
        document.getElementById('stat-total-spend').textContent = Number(d.total_spend).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        document.getElementById('stat-wishlist-count').textContent = d.wishlist_count;
        document.getElementById('stat-unread-notifications').textContent = d.unread_notifications;
    } catch {
        // fallback uses server-rendered values
    }
});
</script>
@endpush
