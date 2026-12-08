@extends('layouts.dashboard')

@section('title', 'Reviews Moderation – Admin – BizSupply')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-[#0b1f3a]">Buyer Reviews Moderation</h1>
        <p class="text-sm text-slate-500 mt-1">Manage published buyer product ratings and reviews.</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3.5">Product</th>
                    <th class="px-5 py-3.5">Reviewer</th>
                    <th class="px-5 py-3.5">Rating</th>
                    <th class="px-5 py-3.5">Review</th>
                    <th class="px-5 py-3.5">Visibility</th>
                    <th class="px-5 py-3.5 text-right">Toggle</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($reviews as $review)
                    <tr>
                        <td class="px-5 py-3.5 font-bold text-[#0b1f3a]">{{ $review->product?->name }}</td>
                        <td class="px-5 py-3.5">{{ $review->user?->name }}</td>
                        <td class="px-5 py-3.5 text-amber-500 font-bold">{{ $review->rating }} ★</td>
                        <td class="px-5 py-3.5 max-w-xs truncate">{{ $review->comment }}</td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $review->is_approved ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }}">
                                {{ $review->is_approved ? 'Published' : 'Hidden' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <form action="{{ route('admin.reviews.toggle', $review) }}" method="POST" data-ajax-form data-reload-on-success="true">
                                @csrf @method('PATCH')
                                <x-button type="submit" size="xs" variant="secondary">
                                    {{ $review->is_approved ? 'Hide' : 'Publish' }}
                                </x-button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-10 text-center text-slate-500">No buyer reviews found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$reviews" />
</div>
@endsection
