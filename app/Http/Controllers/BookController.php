<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookStoreRequest;
use App\Mail\SendMail;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class BookController extends Controller
{
    public function index()
    {

        $books = Book::all();
        return view('welcome', ['books' => $books]);
    }

    public function create()
    {
        return view('create');
    }

    public function store(BookStoreRequest $request)
    {



        $image = '';
        if ($request->hasFile('image')) {
            $image = $request->file('image')->store('/images', 'public');
        }

        $book = Book::create([
            'name' => $request->name,
            'pages' => $request->input('pages'),
            'year' => $request->year,
            'image' => $image,
        ]);


        Mail::to('admin@email.it')->send(new SendMail($book));

        return redirect()
            ->route('books.index')
            ->with('success', 'Libro creato con successo!');
    }
}
