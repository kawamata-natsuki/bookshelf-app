<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ReviewLikeController;
use Illuminate\Support\Facades\Route;

// 公開ルート

Route::redirect('/', '/books');

// 書籍一覧
Route::get('/books', [BookController::class, 'index'])
    ->name('books.index');

// 書籍詳細
Route::get('/books/{book}', [BookController::class, 'show'])
    ->whereNumber('book')
    ->name('books.show');

// TODO: ランキング機能実装時に置き換える
Route::get('/ranking', fn () => abort(501))
    ->name('ranking.index');

// 認証必須ルート
Route::middleware('auth')->group(function () {
    // 書籍登録画面
    Route::get('/books/create', [BookController::class, 'create'])
        ->name('books.create');

    // 書籍登録
    Route::post('/books', [BookController::class, 'store'])
        ->name('books.store');

    // 書籍編集画面
    Route::get('/books/{book}/edit', [BookController::class, 'edit'])
        ->whereNumber('book')
        ->name('books.edit');

    // 書籍更新
    Route::put('/books/{book}', [BookController::class, 'update'])
        ->whereNumber('book')
        ->name('books.update');

    // 書籍削除
    Route::delete('/books/{book}', [BookController::class, 'destroy'])
        ->whereNumber('book')
        ->name('books.destroy');

    // レビュー投稿
    Route::post('/books/{book}/reviews', [ReviewController::class, 'store'])
        ->whereNumber('book')
        ->name('reviews.store');

    // レビュー編集画面
    Route::get('/reviews/{review}/edit', [ReviewController::class, 'edit'])
        ->whereNumber('review')
        ->name('reviews.edit');

    // レビュー更新
    Route::put('/reviews/{review}', [ReviewController::class, 'update'])
        ->whereNumber('review')
        ->name('reviews.update');

    // レビュー削除
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])
        ->whereNumber('review')
        ->name('reviews.destroy');

    // レビューいいね登録・解除
    Route::post('/reviews/{review}/like', [ReviewLikeController::class, 'toggle'])
        ->whereNumber('review')
        ->name('reviews.like');

    // お気に入り一覧画面
    Route::get('/favorites', [FavoriteController::class, 'index'])
        ->name('favorites.index');

    // お気に入り登録・解除
    Route::post('/books/{book}/favorites', [FavoriteController::class, 'toggle'])
        ->whereNumber('book')
        ->name('favorites.toggle');

    // ジャンル一覧画面
    Route::get('/genres', [GenreController::class, 'index'])
        ->name('genres.index');

    // TODO: ジャンル作成機能追加後に置き換え
    Route::post('/genres', fn () => abort(501))
        ->name('genres.store');

    // ジャンル登録画面
    Route::get('/genres/create', [GenreController::class, 'create'])
        ->name('genres.create');

    // ジャンル詳細画面
    Route::get('/genres/{genre}', [GenreController::class, 'show'])
        ->whereNumber('genre')
        ->name('genres.show');

    // TODO: ジャンル更新機能実装後に置き換え
    Route::put('/genres/{genre}', fn () => abort(501))
        ->whereNumber('genre')
        ->name('genres.update');

    // TODO: ジャンル削除機能実装後に置き換え
    Route::delete('/genres/{genre}', fn () => abort(501))
        ->whereNumber('genre')
        ->name('genres.destroy');

    // ジャンル編集画面
    Route::get('/genres/{genre}/edit', [GenreController::class, 'edit'])
        ->whereNumber('genre')
        ->name('genres.edit');
});
