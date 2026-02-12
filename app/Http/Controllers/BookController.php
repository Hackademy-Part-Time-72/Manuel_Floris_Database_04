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
        if (isset(auth()->user()->id)) {
            $books = Book::where('user_id', '=', auth()->user()->id)->get();
        } else {
            $books = Book::all();
        }
        return view('welcome', ['books' => $books]);
    }


    public function create()
    {
        return view('create');
    }

    public function show(Book $book)
    {
        return view('show', compact('book'));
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
            'user_id' => auth()->user()->id
        ]);


        Mail::to('admin@email.it')->send(new SendMail($book));

        return redirect()
            ->route('books.index')
            ->with('success', 'Libro creato con successo!');
    }

    public function private()
    {
        return view('private');
    }
}
