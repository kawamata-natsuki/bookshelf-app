<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    /**
     * お気に入り情報を取得し、お気に入り一覧画面を表示する。
     *
     * @param  Request  $request  HTTPリクエスト
     * @return View|RedirectResponse お気に入り一覧画面、または最終ページへのリダイレクト
     */
    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        $books = $user->favoriteBooks()
            ->orderByPivot('created_at', 'desc')
            ->orderByDesc('books.id')
            ->paginate(10);

        if ($books->currentPage() > $books->lastPage()) {
            return redirect()->route('favorites.index', [
                'page' => $books->lastPage(),
            ]);
        }

        return view('favorites.index', compact('books'));
    }

    /**
     * ログインユーザーのお気に入り登録・解除を行う。
     *
     * @param  Request  $request  HTTPリクエスト
     * @param  Book  $book  お気に入り登録・解除対象の書籍
     * @return RedirectResponse 元の画面へのリダイレクト
     */
    public function toggle(Request $request, Book $book): RedirectResponse
    {
        $user = $request->user();

        $user->favoriteBooks()->toggle($book->id);

        return back();
    }
}
