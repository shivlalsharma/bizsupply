@php
    $user = auth()->user();
    $links = match ($user->role) {
        'admin' => [
            ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => 'layout-dashboard'],
            ['label' => 'Suppliers Approval', 'route' => 'admin.suppliers.index', 'icon' => 'building-2'],
            ['label' => 'Buyers Directory', 'route' => 'admin.buyers.index', 'icon' => 'users'],
            ['label' => 'Categories', 'route' => 'admin.categories.index', 'icon' => 'folder-tree'],
            ['label' => 'Products Approval', 'route' => 'admin.products.index', 'icon' => 'package'],
            ['label' => 'Inquiries', 'route' => 'admin.inquiries.index', 'icon' => 'message-square-question'],
            ['label' => 'Quotations', 'route' => 'admin.quotations.index', 'icon' => 'file-spreadsheet'],
            ['label' => 'Orders', 'route' => 'admin.orders.index', 'icon' => 'shopping-bag'],
            ['label' => 'Payments', 'route' => 'admin.payments.index', 'icon' => 'indian-rupee'],
            ['label' => 'Reviews', 'route' => 'admin.reviews.index', 'icon' => 'star'],
            ['label' => 'Reports & Analytics', 'route' => 'admin.reports.index', 'icon' => 'bar-chart-3'],
        ],
        'supplier' => [
            ['label' => 'Dashboard', 'route' => 'supplier.dashboard', 'icon' => 'layout-dashboard'],
            ['label' => 'My Products', 'route' => 'supplier.products.index', 'icon' => 'package'],
            ['label' => 'Add Product', 'route' => 'supplier.products.create', 'icon' => 'plus-circle'],
            ['label' => 'Buyer Inquiries', 'route' => 'supplier.inquiries.index', 'icon' => 'inbox'],
            ['label' => 'Sent Quotations', 'route' => 'supplier.quotations.index', 'icon' => 'file-spreadsheet'],
            ['label' => 'Orders', 'route' => 'supplier.orders.index', 'icon' => 'truck'],
            ['label' => 'Company Profile', 'route' => 'profile.edit', 'icon' => 'building-2'],
        ],
        default => [
            ['label' => 'Dashboard', 'route' => 'buyer.dashboard', 'icon' => 'layout-dashboard'],
            ['label' => 'Browse Catalog', 'route' => 'products.index', 'icon' => 'store'],
            ['label' => 'My Inquiries', 'route' => 'buyer.inquiries.index', 'icon' => 'message-square'],
            ['label' => 'Quotations', 'route' => 'buyer.quotations.index', 'icon' => 'file-check'],
            ['label' => 'Compare Quotes', 'route' => 'buyer.quotations.compare', 'icon' => 'columns-3'],
            ['label' => 'Bulk Cart', 'route' => 'buyer.cart.index', 'icon' => 'shopping-cart'],
            ['label' => 'My Orders', 'route' => 'buyer.orders.index', 'icon' => 'package-check'],
            ['label' => 'Wishlist', 'route' => 'buyer.wishlist.index', 'icon' => 'heart'],
            ['label' => 'Business Profile', 'route' => 'profile.edit', 'icon' => 'building-2'],
        ],
    };
@endphp

<aside id="dashboard-sidebar" class="w-64 shrink-0 bg-[#0b1f3a] text-slate-200 min-h-[calc(100vh-4rem)] hidden lg:flex flex-col border-r border-slate-800">
    <div class="p-5 border-b border-slate-800">
        <p class="text-xs font-semibold uppercase tracking-wider text-blue-400">{{ ucfirst($user->role) }} Workspace</p>
        <p class="text-sm font-bold text-white mt-1 truncate">{{ $user->primaryCompany()?->name ?? $user->name }}</p>
        @if ($user->isSupplier() && $user->primaryCompany())
            <div class="mt-2">
                <x-status-badge :status="$user->primaryCompany()->verification_status" />
            </div>
        @endif
    </div>

    <nav class="flex-1 p-3 space-y-1 overflow-y-auto">
        @foreach ($links as $item)
            @php
                $isActive = request()->routeIs($item['route'] . '*');
            @endphp
            <a
                href="{{ route($item['route']) }}"
                class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ $isActive ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}"
            >
                <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4 shrink-0"></i>
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>

    <div class="p-4 border-t border-slate-800 text-xs text-slate-400">
        <a href="{{ route('home') }}" class="flex items-center gap-2 hover:text-white transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Back to Storefront
        </a>
    </div>
</aside>
