@extends('layouts.dashboard')

@section('title', 'Product Categories – Admin – BizSupply')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0b1f3a]">Product Categories</h1>
            <p class="text-sm text-slate-500 mt-1">Organize wholesale stationery categories and sort order.</p>
        </div>
        <x-button variant="navy" size="sm" onclick="document.getElementById('create-category-modal').classList.remove('hidden')">
            <i data-lucide="plus" class="w-4 h-4"></i> Add Category
        </x-button>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3.5">Category</th>
                    <th class="px-5 py-3.5">Slug</th>
                    <th class="px-5 py-3.5">Products</th>
                    <th class="px-5 py-3.5">Order</th>
                    <th class="px-5 py-3.5">Active</th>
                    <th class="px-5 py-3.5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($categories as $category)
                    <tr>
                        <td class="px-5 py-3.5 font-bold text-[#0b1f3a]">{{ $category->name }}</td>
                        <td class="px-5 py-3.5 font-mono text-xs text-slate-500">{{ $category->slug }}</td>
                        <td class="px-5 py-3.5">{{ $category->products_count }}</td>
                        <td class="px-5 py-3.5">{{ $category->sort_order }}</td>
                        <td class="px-5 py-3.5">{{ $category->is_active ? 'Yes' : 'No' }}</td>
                        <td class="px-5 py-3.5 text-right">
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" data-ajax-form data-reload-on-success="true" class="inline">
                                @csrf @method('DELETE')
                                <x-button type="submit" size="xs" variant="danger">Delete</x-button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$categories" />
</div>

<x-modal id="create-category-modal" title="Create Stationery Category">
    <form action="{{ route('admin.categories.store') }}" method="POST" data-ajax-form data-reload-on-success="true" data-close-modal="create-category-modal" class="space-y-4">
        @csrf
        <x-input label="Category Name" name="name" required placeholder="Art &amp; Craft Supplies" />
        <x-input label="Lucide Icon Name" name="icon" value="package" placeholder="pen-tool, file-text, folder" />
        <x-input label="Sort Order" name="sort_order" type="number" value="10" />
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Description</label>
            <textarea name="description" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
        </div>
        <label class="inline-flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300 text-blue-600"> Active
        </label>
        <div class="flex justify-end gap-2">
            <x-button variant="secondary" onclick="document.getElementById('create-category-modal').classList.add('hidden')">Cancel</x-button>
            <x-button type="submit" variant="navy">Create Category</x-button>
        </div>
    </form>
</x-modal>
@endsection
