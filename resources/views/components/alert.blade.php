@props(['type' => 'info', 'message' => null])

@php
    $styles = [
        'success' => 'bg-emerald-50 border-emerald-200 text-emerald-900',
        'error' => 'bg-rose-50 border-rose-200 text-rose-900',
        'warning' => 'bg-amber-50 border-amber-200 text-amber-900',
        'info' => 'bg-blue-50 border-blue-200 text-blue-900',
    ];
@endphp

@if ($message || !$slot->isEmpty())
    <div {{ $attributes->merge(['class' => 'rounded-xl border px-4 py-3 text-sm ' . ($styles[$type] ?? $styles['info'])]) }}>
        <div class="flex items-start gap-2.5">
            <div class="flex-1">{{ $message ?? $slot }}</div>
        </div>
    </div>
@endif
