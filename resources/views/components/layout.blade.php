<!DOCTYPE html>
<html lang="it-IT">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database-4</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<header></header>
<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('books.index') }}">Database-4</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup"
            aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
            <div class="navbar-nav">
                <a class="nav-link" aria-current="page" href="{{ route('books.index') }}">Home</a>
                <a class="nav-link" aria-current="page" href="{{ route('books.private') }}">Private</a>
            </div>
        </div>
    </div>
</nav>
</header>

<body>
    {{ $slot }}
</body>

</html>
