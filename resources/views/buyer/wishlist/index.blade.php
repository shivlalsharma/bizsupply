@extends('layouts.dashboard')

@section('title', 'My Wishlist – BizSupply')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-[#0b1f3a]">Saved Stationery Wishlist</h1>
        <p class="text-sm text-slate-500 mt-1">Quick access to wholesale products you want to reorder or request quotes for.</p>
    </div>

    @if ($items->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500">
            No products saved in your wishlist yet. <a href="{{ route('products.index') }}" class="text-blue-600 font-semibold hover:underline">Explore the catalog →</a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ($items as $item)
                @if ($item->product)
                    <x-product-card :product="$item->product" :in-wishlist="true" />
                @endif
            @endforeach
        </div>
        <x-pagination :paginator="$items" />
    @endif
</div>
@endsection
