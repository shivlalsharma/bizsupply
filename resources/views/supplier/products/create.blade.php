@extends('layouts.dashboard')

@section('title', 'Add Wholesale Product – BizSupply')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div>
        <a href="{{ route('supplier.products.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">← Back to Products</a>
        <h1 class="text-2xl font-extrabold text-[#0b1f3a] mt-1">Add Wholesale Stationery Product</h1>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6">
        <form action="{{ route('supplier.products.store') }}" method="POST" enctype="multipart/form-data" data-ajax-form class="space-y-6">
            @csrf
            @include('supplier.products._form')
            <div class="flex justify-end gap-3 pt-4 border-t border-slate-200">
                <x-button :href="route('supplier.products.index')" variant="secondary">Cancel</x-button>
                <x-button type="submit" variant="navy">Publish Product</x-button>
            </div>
        </form>
    </div>
</div>
@endsection
