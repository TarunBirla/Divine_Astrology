@props(['paginator'])

@if ($paginator && $paginator->hasPages())
    <div class="mt-8">
        {{ $paginator->withQueryString()->links() }}
    </div>
@endif
