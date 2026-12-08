@php
    $user = auth()->user();
    $cartCount = 0;
    if ($user && $user->isBuyer()) {
        $cartCount = $user->cart?->items()->count() ?? 0;
    }
    $dashboardRoute = match ($user?->role) {
        'admin' => route('admin.dashboard'),
        'supplier' => route('supplier.dashboard'),
        'buyer' => route('buyer.dashboard'),
        default => route('login'),
    };
@endphp

<header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200 shadow-2xs">
    <div class="bg-[#0b1f3a] text-slate-200 text-xs py-1.5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
            <p class="truncate">India's Trusted B2B Wholesale Stationery Marketplace • Pan-India Bulk Dispatch</p>
            <div class="hidden sm:flex items-center gap-4 shrink-0">
                <a href="{{ route('about') }}" class="hover:text-white transition">About BizSupply</a>
                <a href="{{ route('contact') }}" class="hover:text-white transition">B2B Support</a>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 gap-4">
            <!-- Brand -->
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#0b1f3a] to-blue-600 text-white flex items-center justify-center shadow-sm">
                    <i data-lucide="package-check" class="w-5 h-5"></i>
                </div>
                <div>
                    <span class="text-xl font-extrabold tracking-tight text-[#0b1f3a]">Biz<span class="text-blue-600">Supply</span></span>
                    <span class="hidden sm:block text-[10px] font-semibold uppercase tracking-wider text-slate-400 -mt-1">B2B Stationery</span>
                </div>
            </a>

            <!-- Search Bar -->
            <form action="{{ route('products.index') }}" method="GET" class="hidden md:flex flex-1 max-w-xl">
                <div class="relative w-full flex">
                    <input
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Search A4 paper, pens, files, bulk stationery, SKUs..."
                        class="w-full rounded-l-xl border border-slate-300 bg-slate-50 pl-4 pr-3 py-2 text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:outline-none"
                    />
                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-r-xl text-sm font-semibold inline-flex items-center gap-1.5 cursor-pointer transition">
                        <i data-lucide="search" class="w-4 h-4"></i>
                        Search
                    </button>
                </div>
            </form>

            <!-- Navigation Links & Actions -->
            <nav class="hidden lg:flex items-center gap-5 text-sm font-medium text-slate-700">
                <a href="{{ route('products.index') }}" class="hover:text-blue-600 transition {{ request()->routeIs('products.*') ? 'text-blue-600 font-semibold' : '' }}">Products</a>
                <a href="{{ route('categories.index') }}" class="hover:text-blue-600 transition {{ request()->routeIs('categories.*') ? 'text-blue-600 font-semibold' : '' }}">Categories</a>
                <a href="{{ route('suppliers.index') }}" class="hover:text-blue-600 transition {{ request()->routeIs('suppliers.*') ? 'text-blue-600 font-semibold' : '' }}">Suppliers</a>
            </nav>

            <div class="flex items-center gap-2 sm:gap-3">
                @auth
                    @if ($user->isBuyer())
                        <a href="{{ route('buyer.cart.index') }}" class="relative p-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-[#0b1f3a] transition" title="Bulk Cart">
                            <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                            <span id="nav-cart-count" class="{{ $cartCount > 0 ? '' : 'hidden' }} absolute -top-0.5 -right-0.5 min-w-[1.1rem] h-[1.1rem] px-1 rounded-full bg-blue-600 text-white text-[10px] font-bold flex items-center justify-center">
                                {{ $cartCount }}
                            </span>
                        </a>
                    @endif

                    <!-- Notifications Bell -->
                    <div class="relative">
                        <button id="notification-bell-btn" type="button" class="relative p-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-[#0b1f3a] transition cursor-pointer" title="Notifications">
                            <i data-lucide="bell" class="w-5 h-5"></i>
                            <span id="notification-badge" class="hidden absolute -top-0.5 -right-0.5 min-w-[1.1rem] h-[1.1rem] px-1 rounded-full bg-rose-600 text-white text-[10px] font-bold flex items-center justify-center">0</span>
                        </button>
                        <div id="notification-dropdown" class="hidden absolute right-0 mt-2 w-80 bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden z-50">
                            <div class="px-4 py-3 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                                <span class="text-xs font-bold text-[#0b1f3a] uppercase tracking-wider">Notifications</span>
                                <button id="mark-all-read-btn" type="button" class="text-xs font-semibold text-blue-600 hover:underline cursor-pointer">Mark all read</button>
                            </div>
                            <div id="notification-list" class="max-h-80 overflow-y-auto divide-y divide-slate-100">
                                <div class="p-4 text-center text-xs text-slate-500">Loading...</div>
                            </div>
                        </div>
                    </div>

                    <x-dropdown align="right" width="w-56">
                        <x-slot name="trigger">
                            <button type="button" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl border border-slate-200 hover:border-blue-300 bg-slate-50 hover:bg-white transition cursor-pointer">
                                <div class="w-7 h-7 rounded-lg bg-[#0b1f3a] text-white text-xs font-bold flex items-center justify-center">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div class="hidden sm:block text-left">
                                    <p class="text-xs font-bold text-slate-900 leading-tight max-w-[100px] truncate">{{ $user->name }}</p>
                                    <p class="text-[10px] uppercase font-semibold text-blue-600 leading-tight">{{ $user->role }}</p>
                                </div>
                                <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400"></i>
                            </button>
                        </x-slot>
                        <a href="{{ $dashboardRoute }}" class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                            <i data-lucide="layout-dashboard" class="w-4 h-4 text-blue-600"></i> Dashboard
                        </a>
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                            <i data-lucide="building-2" class="w-4 h-4 text-slate-500"></i> Business Profile
                        </a>
                        <div class="border-t border-slate-100 my-1"></div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full text-left flex items-center gap-2 px-4 py-2 text-sm text-rose-600 hover:bg-rose-50 cursor-pointer">
                                <i data-lucide="log-out" class="w-4 h-4"></i> Sign Out
                            </button>
                        </form>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}" class="px-3.5 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:text-[#0b1f3a] hover:bg-slate-100 transition">Sign In</a>
                    <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg text-sm font-semibold bg-[#0b1f3a] hover:bg-[#112d54] text-white shadow-xs transition">Join Free</a>
                @endauth

                <button type="button" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden lg:hidden pb-4 pt-2 border-t border-slate-200 space-y-3">
            <form action="{{ route('products.index') }}" method="GET" class="flex">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search wholesale stationery..." class="flex-1 rounded-l-lg border border-slate-300 px-3 py-2 text-sm">
                <button type="submit" class="px-3 py-2 bg-blue-600 text-white rounded-r-lg text-sm font-semibold">Go</button>
            </form>
            <div class="flex flex-col gap-1 text-sm font-medium">
                <a href="{{ route('products.index') }}" class="px-3 py-2 rounded-lg hover:bg-slate-100">Products</a>
                <a href="{{ route('categories.index') }}" class="px-3 py-2 rounded-lg hover:bg-slate-100">Categories</a>
                <a href="{{ route('suppliers.index') }}" class="px-3 py-2 rounded-lg hover:bg-slate-100">Verified Suppliers</a>
                <a href="{{ route('about') }}" class="px-3 py-2 rounded-lg hover:bg-slate-100">About Us</a>
                <a href="{{ route('contact') }}" class="px-3 py-2 rounded-lg hover:bg-slate-100">Contact Us</a>
            </div>
        </div>
    </div>
</header>
