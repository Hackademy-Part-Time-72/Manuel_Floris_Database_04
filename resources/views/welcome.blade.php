<x-layout>
    <div class="container mt-5">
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
                        <th scope="col" class="ps-3" style="width: 3rem">#</th>
                        <th scope="col">Nome</th>
                        <th scope="col" class="text-center">Pagine</th>
                        <th scope="col" class="text-center">Anno</th>
                        <th scope="col" class="text-center">Copertina</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($books as $book)
                        <tr>
                            <th scope="row" class="ps-3 ">{{ $loop->iteration }}</th>
                            <td class="fw-bold">{{ $book['name'] }}</td>
                            <td class="text-center">{{ $book['pages'] }}</td>
                            <td class="text-center">{{ $book['year'] }}</td>
                            <td class="text-center">
                                @if ($book->image)
                                    <div class="d-flex justify-content-center">
                                        <img src="{{ Storage::url($book->image) }}" alt="Copertina"
                                            class="img-thumbnail shadow-sm"
                                            style="height: 5.5rem; width: 4rem; object-fit: cover; display: block;">
                                    </div>
                                @else
                                    <span class="text-muted small italic">No cover</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-layout>
