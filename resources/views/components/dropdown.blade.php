@props(['align' => 'right', 'width' => 'w-56'])

@php
    $alignment = $align === 'left' ? 'left-0' : 'right-0';
@endphp

<div class="relative inline-block text-left" data-dropdown>
    <div onclick="this.parentElement.querySelector('[data-dropdown-menu]').classList.toggle('hidden')">
        {{ $trigger }}
    </div>
    <div data-dropdown-menu class="hidden absolute {{ $alignment }} mt-2 {{ $width }} rounded-xl bg-white shadow-lg border border-slate-200 py-1.5 z-40">
        {{ $slot }}
    </div>
</div>
