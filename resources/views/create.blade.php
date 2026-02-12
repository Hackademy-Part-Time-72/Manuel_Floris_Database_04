<x-layout>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow border-0">
                    <div class="card-header bg-primary text-white py-3">
                        <h4 class="mb-0 fw-bold text-center">Aggiungi Nuovo Libro</h4>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label for="formControl1" class="form-label fw-semibold">Nome</label>
                                <input type="text" value="{{ old('name') }}"
                                    class="form-control @error('name') is-invalid @enderror" id="formControl1"
                                    placeholder="Inserisci nome Libro" name="name">
                                @error('name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="formControl2" class="form-label fw-semibold">Pagine del Libro</label>
                                <input type="text" value="{{ old('pages') }}"
                                    class="form-control @error('pages') is-invalid @enderror" id="formControl2"
                                    name="pages" placeholder="Inserisci numero di pagine">
                                @error('pages')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="formControl3" class="form-label fw-semibold">Anno del Libro</label>
                                <input type="text" value="{{ old('year') }}"
                                    class="form-control @error('year') is-invalid @enderror" id="formControl3"
                                    placeholder="Es: 2024" name="year">
                                @error('year')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="formControl4" class="form-label fw-semibold">Copertina Libro</label>
                                <input type="file" class="form-control @error('image') is-invalid @enderror"
                                    id="FormControl4" name="image">
                                @error('image')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="d-grid">
                                <button class="btn btn-primary btn-lg shadow-sm" type="submit">
                                    Salva Libro
                                </button>
                                <a href="{{ route('books.index') }}" class="btn btn-link btn-sm text-muted mt-2">Torna
                                    alla lista</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
