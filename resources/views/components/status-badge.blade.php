@props(['status' => 'pending'])

@php
    $normalized = strtolower((string) $status);
    $map = [
        'approved' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
        'accepted' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
        'delivered' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
        'completed' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
        'paid' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
        'converted' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
        'confirmed' => 'bg-blue-100 text-blue-800 border-blue-200',
        'quoted' => 'bg-blue-100 text-blue-800 border-blue-200',
        'sent' => 'bg-blue-100 text-blue-800 border-blue-200',
        'processing' => 'bg-sky-100 text-sky-800 border-sky-200',
        'packed' => 'bg-cyan-100 text-cyan-800 border-cyan-200',
        'shipped' => 'bg-violet-100 text-violet-800 border-violet-200',
        'pending' => 'bg-amber-100 text-amber-800 border-amber-200',
        'open' => 'bg-amber-100 text-amber-800 border-amber-200',
        'unpaid' => 'bg-amber-100 text-amber-800 border-amber-200',
        'rejected' => 'bg-rose-100 text-rose-800 border-rose-200',
        'cancelled' => 'bg-rose-100 text-rose-800 border-rose-200',
        'failed' => 'bg-rose-100 text-rose-800 border-rose-200',
        'expired' => 'bg-slate-200 text-slate-700 border-slate-300',
        'closed' => 'bg-slate-200 text-slate-700 border-slate-300',
    ];
    $style = $map[$normalized] ?? 'bg-slate-100 text-slate-700 border-slate-200';
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border capitalize {$style}"]) }}>
    {{ str_replace('_', ' ', $status) }}
</span>
