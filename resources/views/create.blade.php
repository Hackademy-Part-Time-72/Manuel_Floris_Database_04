<x-layout>
    <div class="container mt-5">
        <form action="/store" method="POST">
            @csrf
            <input type="text" name="name">
            <input type="text" name="pages">
            <input type="text" name="year">

            <button type="submit">Salva</button>
        </form>
    </div>
</x-layout>