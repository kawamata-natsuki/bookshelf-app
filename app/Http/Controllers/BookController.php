<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\Book;
use App\Models\Genre;
use App\Services\BookService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class BookController extends Controller
{
    public function __construct(
        private readonly BookService $bookService
    ) {}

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

    /**
     * 全ジャンルを取得し、書籍登録画面を表示する。
     *
     * @return View 書籍登録画面
     */
    public function create(): View
    {
        $genres = Genre::select('id', 'name')
            ->orderBy('id')
            ->get();

        return view('books.create', compact('genres'));
    }

    /**
     * 書籍を登録し、書籍詳細画面へリダイレクトする。
     *
     * @param  StoreBookRequest  $request  書籍登録リクエスト
     * @return RedirectResponse 書籍詳細画面へのリダイレクト
     */
    public function store(StoreBookRequest $request): RedirectResponse
    {
        $user = $request->user();
        $bookData = $request->safe()->except(['genres']);
        $genreIds = $request->validated('genres');

        $book = $this->bookService->create(
            $user,
            $bookData,
            $genreIds
        );

        return redirect()
            ->route('books.show', $book)
            ->with('success', '書籍を登録しました。');
    }

    /**
     * 書籍情報と全ジャンルを取得し、書籍編集画面を表示する。
     *
     * @param  Book  $book  編集対象の書籍
     * @return View 書籍編集画面
     */
    public function edit(Book $book): View
    {
        $this->authorize('update', $book);

        $book->load('genres');

        $genres = Genre::select('id', 'name')
            ->orderBy('id')
            ->get();

        return view('books.edit', compact('book', 'genres'));
    }

    /**
     * 書籍情報を更新し、書籍詳細画面へリダイレクトする。
     *
     * @param  UpdateBookRequest  $request  書籍更新リクエスト
     * @param  Book  $book  更新対象の書籍
     * @return RedirectResponse 書籍詳細画面へのリダイレクト
     */
    public function update(UpdateBookRequest $request, Book $book): RedirectResponse
    {
        $bookData = $request->safe()->except(['genres']);
        $genreIds = $request->validated('genres');

        $updatedBook = $this->bookService->update(
            $book,
            $bookData,
            $genreIds,
        );

        return redirect()
            ->route('books.show', $updatedBook)
            ->with('success', '書籍情報を更新しました。');
    }

    /**
     * 書籍を削除し、書籍一覧画面へリダイレクトする。
     *
     * @param  Book  $book  削除対象の書籍
     * @return RedirectResponse 書籍一覧画面へのリダイレクト
     */
    public function destroy(Book $book): RedirectResponse
    {
        $this->authorize('delete', $book);

        $book->delete();

        return redirect()
            ->route('books.index')
            ->with('success', '書籍を削除しました。');
    }
}
