@foreach (['success' => 'success', 'error' => 'danger', 'warning' => 'warning'] as $key => $type)
    @if (session($key))
        <div class="alert alert-{{ $type }} alert-dismissible fade show d-flex align-items-center" role="alert">
            <span class="fas {{ $type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle' }} me-2"></span>
            <div>{{ session($key) }}</div>
            <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif
@endforeach
@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <div class="fw-semi-bold mb-1"><span class="fas fa-exclamation-circle me-2"></span>Periksa kembali isian Anda:</div>
        <ul class="mb-0 ps-4 fs-10">
            @foreach (array_slice($errors->all(), 0, 6) as $error)<li>{{ $error }}</li>@endforeach
        </ul>
        <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif
