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
     * 書籍情報を更新し、ジャンルを同期する。
     * 変更後の登録者が指定された場合は、登録者も更新する。
     *
     * @param  Book  $book  更新対象の書籍
     * @param  array  $bookData  書籍の更新情報
     * @param  array  $genreIds  同期するジャンルIDの配列
     * @param  User|null  $newOwner  変更後の登録者（nullの場合は変更しない）
     * @return Book 更新された書籍
     */
    public function update(Book $book, array $bookData, array $genreIds, ?User $newOwner = null): Book
    {
        return DB::transaction(function () use ($book, $bookData, $genreIds, $newOwner) {
            if ($newOwner !== null) {
                $book->user()->associate($newOwner);
            }

            $book->update($bookData);

            $book->genres()->sync($genreIds);

            return $book;
        });
    }
}
