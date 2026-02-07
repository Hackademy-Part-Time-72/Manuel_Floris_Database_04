<x-layout>
    <div class="container mt-5">
      <a href="/create">Crea Nuovo</a>
        <table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Nome</th>
      <th scope="col">Pagine</th>
      <th scope="col">Anno</th>
    </tr>
  </thead>
  
    @foreach ($books as $book)
    <tbody>
    <tr>
      <th scope="row">#</th>
      <td>{{ $book['name'] }}</td>
      <td>{{ $book['pages'] }}</td>
      <td>{{ $book['year'] }}</td>
    </tr>
    @endforeach

  </tbody>
</table>
    </div>
</x-layout>