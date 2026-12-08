@extends('layouts.app')

@section('title', 'Product Categories – BizSupply')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-[#0b1f3a]">Wholesale Stationery Categories</h1>
        <p class="text-sm text-slate-500 mt-1">Select a category to explore bulk pricing and verified manufacturers</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach ($categories as $category)
            <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="group bg-white rounded-2xl border border-slate-200 p-6 hover:border-blue-400 hover:shadow-md transition flex flex-col">
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-700 group-hover:bg-[#0b1f3a] group-hover:text-white flex items-center justify-center mb-4 transition">
                    <i data-lucide="{{ $category->icon ?: 'package' }}" class="w-6 h-6"></i>
                </div>
                <h2 class="text-lg font-bold text-[#0b1f3a] group-hover:text-blue-700 transition">{{ $category->name }}</h2>
                <p class="text-xs text-slate-500 mt-2 flex-1 leading-relaxed">{{ $category->description }}</p>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-semibold">
                    <span class="text-slate-500">{{ $category->products_count }} Products</span>
                    <span class="text-blue-600">Browse →</span>
                </div>
            </a>
        @endforeach
    </div>
</div>
@endsection
