<?php

use App\Http\Controllers\Api\V1\BookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('v1')->name('api.v1.')->group(function () {
    // AP01 書籍一覧API
    Route::get('/books', [BookController::class, 'index'])
        ->name('books.index');

    // AP02 書籍詳細API
    Route::get('/books/{book}', [BookController::class, 'show'])
        ->whereNumber('book')
        ->name('books.show');

    // AP03 書籍登録API
    Route::post('/books', [BookController::class, 'store'])
        ->name('books.store');

    // AP04 書籍更新API
    Route::put('/books/{book}', [BookController::class, 'update'])
        ->whereNumber('book')
        ->name('books.update');

    // AP05 書籍削除API
    Route::delete('/books/{book}', [BookController::class, 'destroy'])
        ->whereNumber('book')
        ->name('books.destroy');
});
