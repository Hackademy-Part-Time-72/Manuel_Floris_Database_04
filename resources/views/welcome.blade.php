<x-layout>
    <div class="container mt-5">
        @auth
            <div class="d-flex align-items-center justify-content-between bg-light p-3 rounded shadow-sm mb-4">
                <div>
                    <p class="mb-0">Benvenuto <strong>{{ Auth::user()->name }}</strong></p>
                    <small class="text-muted">{{ Auth::user()->email }}</small>
                </div>
                <form action="/logout" method="POST" class="m-0">
                    @csrf
                    <button class="btn btn-outline-danger btn-sm" type="submit">Logout</button>
                </form>
            </div>
        @endauth

        @guest
            <div class="alert alert-info border-0 shadow-sm">
                Non sei registrato? <a href="/register" class="fw-bold">Registrati qui</a> o <a href="/login"
                    class="fw-bold">Accedi</a>
            </div>
        @endguest
    </div>

    <div class="container mt-4">
        @if (session('success'))
            <div class="alert alert-success shadow-sm border-0" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">I miei Libri</h2>
            <a href="/create" class="btn btn-primary px-4 shadow-sm">Crea Nuovo</a>
        </div>

        <div class="table-responsive shadow rounded">
            <table class="table table-hover align-middle bg-white mb-0">
                <thead class="table-dark">
                    <tr>
                        <th scope="col" class="ps-3" style="width: 5%">#</th>
                        <th scope="col">Nome</th>
                        <th scope="col" class="text-center">Pagine</th>
                        <th scope="col" class="text-center">Anno</th>
                        <th scope="col" class="text-center">Copertina</th>
                        <th scope="col" class="text-center" style="width: 20%">Azione</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach ($books as $book)
                        <tr>
                            <th scope="row" class="ps-3 text-muted">{{ $loop->iteration }}</th>
                            <td class="fw-bold">{{ $book['name'] }}</td>
                            <td class="text-center">{{ $book['pages'] }}</td>
                            <td class="text-center">{{ $book['year'] }}</td>
                            <td class="text-center">
                                @if ($book->image)
                                    <div class="d-flex justify-content-center">
                                        <img src="{{ Storage::url($book->image) }}" alt="Copertina"
                                            class="img-thumbnail shadow-sm"
                                            style="height: 5.5rem; width: 4rem; object-fit: cover;">
                                    </div>
                                @else
                                    <span class="text-muted small fst-italic">No cover</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('books.show', ['book' => $book]) }}"
                                        class="btn btn-sm btn-warning shadow-sm px-3">
                                        <i class="bi bi-eye"></i> Dettagli
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach

                </tbody>
            </table>
        </div>
    </div>
</x-layout>
