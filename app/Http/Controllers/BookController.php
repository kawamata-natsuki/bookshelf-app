<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Models\Book;
use App\Models\Genre;
use Illuminate\Contracts\View\View;

class BookController extends Controller
{
    public function index(): View
    {
        $books = Book::with('genres')
            ->withAvgRating()
            ->latestFirst()
            ->paginate(10);

        return view('books.index', compact('books'));
    }

    public function show(Book $book): View
    {
        $book->load([
            'genres',
            'reviews.user:id,name',
            'reviews.likedByUsers:id',
        ]);

        return view('books.show', compact('book'));
    }

    public function create(): View
    {
        $genres = Genre::select('id', 'name')
            ->orderBy('id')
            ->get();

        return view('books.create', compact('genres'));
    }

    public function store(StoreBookRequest $request)
    {
        // TODO: 書籍登録処理を実装する
        abort(501);
    }
}
