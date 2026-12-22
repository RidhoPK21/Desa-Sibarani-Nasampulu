@props(['items'])
@if ($items->total() > 0)
    <div class="card-footer d-flex flex-wrap align-items-center justify-content-between gap-2 py-2">
        <div class="fs-10 text-600">Menampilkan {{ $items->firstItem() }}–{{ $items->lastItem() }} dari {{ $items->total() }} data</div>
        @if ($items->hasPages())
            {{ $items->onEachSide(1)->links('pagination::bootstrap-5') }}
        @endif
    </div>
@endif
