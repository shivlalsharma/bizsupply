<footer class="bg-[#0b1f3a] text-slate-300 mt-16 border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
        <div>
            <div class="flex items-center gap-2.5 mb-4">
                <div class="w-9 h-9 rounded-xl bg-blue-600 text-white flex items-center justify-center">
                    <i data-lucide="package-check" class="w-5 h-5"></i>
                </div>
                <span class="text-xl font-extrabold text-white">Biz<span class="text-blue-400">Supply</span></span>
            </div>
            <p class="text-sm text-slate-400 leading-relaxed">
                India's dedicated B2B wholesale stationery marketplace connecting manufacturers, distributors, and retail stores with transparent bulk pricing and RFQ workflows.
            </p>
        </div>

        <div>
            <h4 class="text-sm font-bold text-white uppercase tracking-wider mb-4">Marketplace</h4>
            <ul class="space-y-2.5 text-sm">
                <li><a href="{{ route('products.index') }}" class="hover:text-white transition">Browse Wholesale Catalog</a></li>
                <li><a href="{{ route('categories.index') }}" class="hover:text-white transition">Stationery Categories</a></li>
                <li><a href="{{ route('suppliers.index') }}" class="hover:text-white transition">Verified Suppliers</a></li>
                <li><a href="{{ route('register', ['role' => 'supplier']) }}" class="hover:text-white transition">Sell on BizSupply</a></li>
            </ul>
        </div>

        <div>
            <h4 class="text-sm font-bold text-white uppercase tracking-wider mb-4">Company &amp; Support</h4>
            <ul class="space-y-2.5 text-sm">
                <li><a href="{{ route('about') }}" class="hover:text-white transition">About Us</a></li>
                <li><a href="{{ route('contact') }}" class="hover:text-white transition">Contact B2B Desk</a></li>
                <li><a href="{{ route('login') }}" class="hover:text-white transition">Buyer / Supplier Login</a></li>
                <li><a href="{{ route('register', ['role' => 'buyer']) }}" class="hover:text-white transition">Register as Buyer</a></li>
            </ul>
        </div>

        <div>
            <h4 class="text-sm font-bold text-white uppercase tracking-wider mb-4">Trade Assurance</h4>
            <ul class="space-y-2.5 text-sm text-slate-400">
                <li class="flex items-center gap-2"><i data-lucide="shield-check" class="w-4 h-4 text-blue-400"></i> GST-Verified Business Partners</li>
                <li class="flex items-center gap-2"><i data-lucide="file-text" class="w-4 h-4 text-blue-400"></i> Transparent RFQ &amp; Quotations</li>
                <li class="flex items-center gap-2"><i data-lucide="truck" class="w-4 h-4 text-blue-400"></i> Bulk Logistics Across India</li>
                <li class="flex items-center gap-2"><i data-lucide="mail" class="w-4 h-4 text-blue-400"></i> support@bizsupply.in</li>
            </ul>
        </div>
    </div>
    <div class="border-t border-slate-800/80 py-5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-400">
            <p>&copy; {{ date('Y') }} BizSupply B2B Wholesale Stationery Marketplace. All rights reserved.</p>
            <p>Built with Laravel, MySQL, Tailwind CSS &amp; AJAX</p>
        </div>
    </div>
</footer>
