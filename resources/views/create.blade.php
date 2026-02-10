<x-layout>
    <div class="container mt-5">
        <form action="{{ route('store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="text" name="name">
            <input type="text" name="pages">
            <input type="text" name="year">
            <input type="file" name="image" id="image" class="form-control">

            <button type="submit">Salva</button>
        </form>
    </div>
</x-layout>
