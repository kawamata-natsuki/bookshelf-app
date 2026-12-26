<?php

namespace Tests\Feature\Models;

use App\Models\Book;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserRelationshipTest extends TestCase
{
    use RefreshDatabase;

    /**
     * ユーザーから登録した書籍を取得できることを確認する。
     */
    public function test_user_has_many_books(): void
    {
        $user = User::factory()->create();

        $books = Book::factory()->count(2)->create([
            'user_id' => $user->id,
        ]);
        Book::factory()->create();

        $actualBooks = $user->books;

        $this->assertEqualsCanonicalizing($books->modelKeys(), $actualBooks->modelKeys());
    }

    /**
     * ユーザーから投稿したレビューを取得できることを確認する。
     */
    public function test_user_has_many_reviews(): void
    {
        $user = User::factory()->create();

        $reviews = Review::factory()->count(2)->create([
            'user_id' => $user->id,
        ]);
        Review::factory()->create();

        $actualReviews = $user->reviews;

        $this->assertEqualsCanonicalizing($reviews->modelKeys(), $actualReviews->modelKeys());
    }

    /**
     * ユーザーからお気に入り登録した書籍を取得できることを確認する。
     */
    public function test_user_belongs_to_many_favorite_books(): void
    {
        $user = User::factory()->create();

        $favoriteBooks = Book::factory()->count(2)->create();
        Book::factory()->create();

        $user->favoriteBooks()->attach($favoriteBooks->modelKeys());

        $actualFavoriteBooks = $user->favoriteBooks;

        $this->assertEqualsCanonicalizing($favoriteBooks->modelKeys(), $actualFavoriteBooks->modelKeys());
    }

    /**
     * ユーザーからいいねしたレビューを取得できることを確認する。
     */
    public function test_user_belongs_to_many_liked_reviews(): void
    {
        $user = User::factory()->create();

        $likedReviews = Review::factory()->count(2)->create();
        Review::factory()->create();

        $user->likedReviews()->attach($likedReviews->modelKeys());

        $actualLikedReviews = $user->likedReviews;

        $this->assertEqualsCanonicalizing($likedReviews->modelKeys(), $actualLikedReviews->modelKeys());
    }
}
