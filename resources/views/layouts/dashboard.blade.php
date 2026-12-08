<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard – BizSupply')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-800">
    <x-navbar />

    <div id="toast-container" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2 max-w-sm w-full pointer-events-auto"></div>

    <div class="flex">
        <x-dashboard-sidebar />

        <div class="flex-1 min-w-0 flex flex-col">
            <!-- Mobile Dashboard Bar -->
            <div class="lg:hidden bg-white border-b border-slate-200 px-4 py-2.5 flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-[#0b1f3a]">{{ ucfirst(auth()->user()->role) }} Portal</span>
                <button type="button" onclick="document.getElementById('mobile-dash-nav').classList.toggle('hidden')" class="px-3 py-1.5 rounded-lg bg-[#0b1f3a] text-white text-xs font-semibold">
                    Portal Menu
                </button>
            </div>
            <div id="mobile-dash-nav" class="hidden lg:hidden bg-[#0b1f3a] text-white px-4 py-3 space-y-1">
                @if (auth()->user()->isBuyer())
                    <a href="{{ route('buyer.dashboard') }}" class="block py-1.5 text-sm">Dashboard</a>
                    <a href="{{ route('buyer.inquiries.index') }}" class="block py-1.5 text-sm">Inquiries</a>
                    <a href="{{ route('buyer.quotations.index') }}" class="block py-1.5 text-sm">Quotations</a>
                    <a href="{{ route('buyer.cart.index') }}" class="block py-1.5 text-sm">Bulk Cart</a>
                    <a href="{{ route('buyer.orders.index') }}" class="block py-1.5 text-sm">Orders</a>
                    <a href="{{ route('buyer.wishlist.index') }}" class="block py-1.5 text-sm">Wishlist</a>
                @elseif (auth()->user()->isSupplier())
                    <a href="{{ route('supplier.dashboard') }}" class="block py-1.5 text-sm">Dashboard</a>
                    <a href="{{ route('supplier.products.index') }}" class="block py-1.5 text-sm">My Products</a>
                    <a href="{{ route('supplier.inquiries.index') }}" class="block py-1.5 text-sm">Inquiries</a>
                    <a href="{{ route('supplier.quotations.index') }}" class="block py-1.5 text-sm">Quotations</a>
                    <a href="{{ route('supplier.orders.index') }}" class="block py-1.5 text-sm">Orders</a>
                @else
                    <a href="{{ route('admin.dashboard') }}" class="block py-1.5 text-sm">Dashboard</a>
                    <a href="{{ route('admin.suppliers.index') }}" class="block py-1.5 text-sm">Suppliers</a>
                    <a href="{{ route('admin.products.index') }}" class="block py-1.5 text-sm">Products</a>
                    <a href="{{ route('admin.categories.index') }}" class="block py-1.5 text-sm">Categories</a>
                    <a href="{{ route('admin.orders.index') }}" class="block py-1.5 text-sm">Orders</a>
                    <a href="{{ route('admin.reports.index') }}" class="block py-1.5 text-sm">Reports</a>
                @endif
                <a href="{{ route('profile.edit') }}" class="block py-1.5 text-sm">Profile</a>
            </div>

            <main class="p-4 sm:p-6 lg:p-8 flex-1">
                @if (session('success'))
                    <div class="mb-5">
                        <x-alert type="success" :message="session('success')" />
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5">
                        <x-alert type="error">
                            <ul class="list-disc list-inside space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </x-alert>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
