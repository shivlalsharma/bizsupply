@extends('layouts.dashboard')

@section('title', 'Manage Buyers – Admin – BizSupply')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0b1f3a]">Registered Wholesale Buyers</h1>
            <p class="text-sm text-slate-500 mt-1">Manage retail shops, schools, and corporate buyer accounts.</p>
        </div>
        <form method="GET" class="flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search buyer name or email..." class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
            <x-button type="submit" variant="navy" size="sm">Search</x-button>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3.5">Buyer</th>
                    <th class="px-5 py-3.5">Company</th>
                    <th class="px-5 py-3.5">Phone</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($buyers as $buyer)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3.5">
                            <p class="font-bold text-[#0b1f3a]">{{ $buyer->name }}</p>
                            <p class="text-xs text-slate-500">{{ $buyer->email }}</p>
                        </td>
                        <td class="px-5 py-3.5">{{ $buyer->companies->first()?->name ?? '—' }}</td>
                        <td class="px-5 py-3.5">{{ $buyer->phone ?: '—' }}</td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $buyer->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                {{ $buyer->is_active ? 'Active' : 'Suspended' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <form action="{{ route('admin.users.toggle-status', $buyer) }}" method="POST" data-ajax-form data-reload-on-success="true">
                                @csrf @method('PATCH')
                                <x-button type="submit" size="xs" :variant="$buyer->is_active ? 'danger' : 'success'">
                                    {{ $buyer->is_active ? 'Suspend' : 'Activate' }}
                                </x-button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-10 text-center text-slate-500">No buyers found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$buyers" />
</div>
@endsection
