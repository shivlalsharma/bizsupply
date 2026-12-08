@extends('layouts.app')

@section('title', 'About Us – BizSupply')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-12">
    <div class="bg-gradient-to-r from-[#0b1f3a] to-blue-800 rounded-3xl p-8 sm:p-12 text-white">
        <span class="text-xs font-bold uppercase tracking-widest text-blue-300">About BizSupply</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold mt-2">Powering India's Wholesale Stationery Supply Chain</h1>
        <p class="mt-4 text-slate-200 max-w-3xl leading-relaxed">
            BizSupply bridges the gap between stationery manufacturers, regional wholesalers, and thousands of retail stationery shops, schools, and corporate buyers across India.
        </p>
        <div class="grid grid-cols-3 gap-6 mt-8 pt-8 border-t border-white/15 max-w-xl">
            <div>
                <p class="text-2xl sm:text-3xl font-extrabold">{{ $stats['suppliers'] }}+</p>
                <p class="text-xs text-blue-200">Verified Suppliers</p>
            </div>
            <div>
                <p class="text-2xl sm:text-3xl font-extrabold">{{ $stats['products'] }}+</p>
                <p class="text-xs text-blue-200">Wholesale SKUs</p>
            </div>
            <div>
                <p class="text-2xl sm:text-3xl font-extrabold">{{ $stats['categories'] }}</p>
                <p class="text-xs text-blue-200">Core Categories</p>
            </div>
        </div>
    </div>

    <div class="grid md:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <i data-lucide="factory" class="w-8 h-8 text-blue-600 mb-3"></i>
            <h2 class="font-bold text-[#0b1f3a] text-lg">Direct From Manufacturers</h2>
            <p class="text-sm text-slate-600 mt-2">Eliminate unnecessary middlemen with factory-direct bulk pricing slabs and clear MOQs.</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <i data-lucide="file-check-2" class="w-8 h-8 text-blue-600 mb-3"></i>
            <h2 class="font-bold text-[#0b1f3a] text-lg">Structured RFQ Workflow</h2>
            <p class="text-sm text-slate-600 mt-2">Send custom inquiries, compare supplier quotations side by side, and convert quotes directly into orders.</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <i data-lucide="shield-check" class="w-8 h-8 text-blue-600 mb-3"></i>
            <h2 class="font-bold text-[#0b1f3a] text-lg">Verified &amp; GST Ready</h2>
            <p class="text-sm text-slate-600 mt-2">Every supplier company undergoes verification with GST/HSN transparency on every order.</p>
        </div>
    </div>
</div>
@endsection
