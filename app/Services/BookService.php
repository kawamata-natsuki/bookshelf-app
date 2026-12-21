<?php

namespace App\Services;

use App\Models\Book;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class BookService
{
    /**
     * 書籍を登録し、指定されたジャンルを紐付ける。
     *
     * @param  User  $user  書籍の登録者
     * @param  array  $bookData  書籍の登録情報
     * @param  array  $genreIds  紐付けるジャンルIDの配列
     * @return Book 登録された書籍
     */
    public function create(User $user, array $bookData, array $genreIds): Book
    {
        return DB::transaction(function () use ($user, $bookData, $genreIds) {
            $book = $user->books()->create($bookData);

            $book->genres()->attach($genreIds);

            return $book;
        });
    }

    /**
     * 書籍情報を更新し、指定されたジャンルと同期する。
     *
     * @param  Book  $book  更新対象の書籍
     * @param  array  $bookData  書籍の更新情報
     * @param  array  $genreIds  同期するジャンルIDの配列
     * @return Book 更新された書籍
     */
    public function update(Book $book, array $bookData, array $genreIds): Book
    {
        return DB::transaction(function () use ($book, $bookData, $genreIds) {
            $book->update($bookData);

            $book->genres()->sync($genreIds);

            return $book;
        });
    }
}
