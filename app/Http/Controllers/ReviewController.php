<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewRequest;
use App\Models\Book;
use Illuminate\Http\RedirectResponse;

class ReviewController extends Controller
{
    /**
     * レビューを投稿し、書籍詳細画面へリダイレクトする。
     *
     * @param  StoreReviewRequest  $request  レビュー投稿リクエスト
     * @param  Book  $book  レビュー投稿対象の書籍
     * @return RedirectResponse 書籍詳細画面へのリダイレクト
     */
    public function store(StoreReviewRequest $request, Book $book): RedirectResponse
    {
        $user = $request->user();

        $review = $book->reviews()->make($request->validated());

        $review->user()->associate($user);

        $review->save();

        return redirect()
            ->route('books.show', $book)
            ->with('success', 'レビューを投稿しました。');
    }
}
