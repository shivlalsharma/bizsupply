@props(['paginator'])

@if ($paginator && $paginator->hasPages())
    <div class="mt-6 flex flex-col sm:flex-row items-center justify-between gap-4 border-t border-slate-200 pt-4">
        <p class="text-xs text-slate-500">
            Showing <span class="font-semibold text-slate-700">{{ $paginator->firstItem() }}</span> to
            <span class="font-semibold text-slate-700">{{ $paginator->lastItem() }}</span> of
            <span class="font-semibold text-slate-700">{{ $paginator->total() }}</span> results
        </p>
        <div>
            {{ $paginator->links() }}
        </div>
    </div>
@endif
