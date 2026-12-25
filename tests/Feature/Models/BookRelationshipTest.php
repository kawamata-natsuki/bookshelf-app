<?php

namespace Tests\Feature\Models;

use App\Models\Book;
use App\Models\Genre;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookRelationshipTest extends TestCase
{
    use RefreshDatabase;

    /**
     * 書籍から登録者を取得できることを確認する。
     */
    public function test_book_belongs_to_user(): void
    {
        $book = Book::factory()->create();

        $user = $book->user;

        $this->assertInstanceOf(User::class, $user);
        $this->assertSame($book->user_id, $user->id);
    }

    /**
     * 書籍からジャンルを取得できることを確認する。
     */
    public function test_book_belongs_to_many_genres(): void
    {
        $book = Book::factory()->create();

        $genres = Genre::factory()->count(2)->create();
        Genre::factory()->create();

        $book->genres()->attach($genres->modelKeys());

        $actualGenres = $book->genres;

        $this->assertEqualsCanonicalizing($genres->modelKeys(), $actualGenres->modelKeys());
    }

    /**
     * 書籍からレビューを取得できることを確認する。
     */
    public function test_book_has_many_reviews(): void
    {
        $book = Book::factory()->create();

        $reviews = Review::factory()->count(2)->create([
            'book_id' => $book->id,
        ]);
        Review::factory()->create();

        $actualReviews = $book->reviews;

        $this->assertEqualsCanonicalizing($reviews->modelKeys(), $actualReviews->modelKeys());
    }

    /**
     * 書籍からお気に入り登録したユーザーを取得できることを確認する。
     */
    public function test_book_has_favorited_users(): void
    {
        $book = Book::factory()->create();

        $users = User::factory()->count(2)->create();
        User::factory()->create();

        $book->favoritedByUsers()->attach($users->modelKeys());

        $favoritedUsers = $book->favoritedByUsers;

        $this->assertEqualsCanonicalizing($users->modelKeys(), $favoritedUsers->modelKeys());
    }
}
