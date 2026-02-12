<x-layout>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="row g-0">
                        <div class="col-md-5 bg-light d-flex align-items-center justify-content-center border-end">
                            @if ($book->image)
                                <img src="{{ asset('storage/' . $book->image) }}" class="img-fluid rounded-start"
                                    alt="{{ $book->name }}" style="max-height: 400px; object-fit: cover;">
                            @else
                                <div class="text-center p-5">
                                    <i class="bi bi-image text-muted" style="font-size: 4rem;"></i>
                                    <p class="text-muted">Nessuna copertina</p>
                                </div>
                            @endif
                        </div>

                        <div class="col-md-7">
                            <div class="card-body p-4">
                                <div class="mb-4">
                                    <h1 class="h2 fw-bold text-dark">{{ $book->name }}</h1>
                                    <span class="badge bg-info text-white">Libro</span>
                                </div>

                                <div class="row mb-4">
                                    <div class="col-6">
                                        <label class="text-muted small d-block">Pagine</label>
                                        <p class="h5">
                                            <i class="bi bi-file-earmark-text me-2"></i>{{ $book->pages }}
                                        </p>
                                    </div>
                                    <div class="col-6">
                                        <label class="text-muted small d-block">Anno di uscita</label>
                                        <p class="h5">
                                            <i class="bi bi-calendar-event me-2"></i>{{ $book->year }}
                                        </p>
                                    </div>
                                </div>

                                <hr class="my-4">

                                <div class="d-flex gap-2">
                                    <a href="{{ url()->previous() }}" class="btn btn-outline-secondary px-4">
                                        Torna indietro
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
