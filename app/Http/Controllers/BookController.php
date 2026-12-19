<?php

namespace App\Http\Controllers;

use App\Models\Book;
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
}
