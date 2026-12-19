<?php

use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/books');

// 書籍一覧
Route::get('/books', [BookController::class, 'index'])
    ->name('books.index');

// TODO: 書籍登録機能実装時に置き換える
Route::get('/books/create', fn () => abort(501))
    ->name('books.create')
    ->middleware('auth');

// TODO: 書籍詳細機能実装時に置き換える
Route::get('/books/{book}', fn () => abort(501))
    ->name('books.show');

// TODO: ランキング機能実装時に置き換える
Route::get('/ranking', fn () => abort(501))
    ->name('ranking.index');

// TODO: お気に入り一覧機能実装時に置き換える
Route::get('/favorites', fn () => abort(501))
    ->name('favorites.index')
    ->middleware('auth');

// TODO: ジャンル一覧機能実装時に置き換える
Route::get('/genres', fn () => abort(501))
    ->name('genres.index')
    ->middleware('auth');
