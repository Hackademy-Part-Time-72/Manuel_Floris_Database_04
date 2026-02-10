<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Nuovo Libro "{{ $book->name }}" Creato</title>
    <style>
        body {
            font-family: 'Segoe UI', Helvetica, Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .header {
            background-color: #4f46e5;
            color: #ffffff;
            padding: 30px;
            text-align: center;
        }

        .content {
            padding: 30px;
            line-height: 1.6;
            color: #333333;
        }

        .book-card {
            background-color: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            padding: 20px;
            margin-top: 20px;
            display: flex;
            align-items: center;
        }

        .book-info {
            flex: 1;
        }

        .book-cover {
            margin-left: 20px;
        }

        .book-cover img {
            border-radius: 4px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            width: 100px;
            height: auto;
            display: block;
        }

        .footer {
            background-color: #f3f4f6;
            color: #6b7280;
            padding: 15px;
            text-align: center;
            font-size: 12px;
        }

        .badge {
            background-color: #4f46e5;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1 style="margin: 0; font-size: 24px;">Ottime notizie!</h1>
            <p style="margin: 10px 0 0 0; opacity: 0.9;">Un nuovo libro è stato aggiunto alla libreria.</p>
        </div>

        <div class="content">
            <p>Ciao,</p>
            <p>Ti confermiamo che il sistema ha registrato correttamente un nuovo titolo. Ecco i dettagli principali:
            </p>

            <div class="book-card">
                <div class="book-info">
                    <h2 style="margin: 0 0 10px 0; color: #111827;">{{ $book->name }}</h2>
                    <p style="margin: 5px 0;"><strong>Pagine:</strong> {{ $book->pages }}</p>
                    <p style="margin: 5px 0;"><span class="badge">DISPONIBILE</span></p>
                </div>

                <div class="book-cover">
                    <img src="{{ '/images', 'public' . $book->image }}" alt="Copertina di {{ $book->name }}">
                </div>
            </div>
        </div>

        <div class="footer">
            <p>Questa è una notifica automatica da <strong>{{ config('app.name') }}</strong>.<br>
                Non rispondere direttamente a questa email.</p>
        </div>
    </div>
</body>

</html>
