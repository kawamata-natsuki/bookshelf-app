<?php

namespace Tests\Feature\Models;

use App\Models\Book;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewRelationshipTest extends TestCase
{
    use RefreshDatabase;

    /**
     * レビューの投稿者を取得できることを確認する。
     */
    public function test_review_belongs_to_user(): void
    {
        $review = Review::factory()->create();
        $user = $review->user;

        $this->assertInstanceOf(User::class, $user);
        $this->assertSame($review->user_id, $user->id);
    }

    /**
     * レビューの対象書籍を取得できることを確認する。
     */
    public function test_review_belongs_to_book(): void
    {
        $review = Review::factory()->create();
        $book = $review->book;

        $this->assertInstanceOf(Book::class, $book);
        $this->assertSame($review->book_id, $book->id);
    }

    /**
     * レビューにいいねしたユーザーを取得できることを確認する。
     */
    public function test_review_belongs_to_many_liked_by_users(): void
    {
        $review = Review::factory()->create();

        $likedByUsers = User::factory()->count(2)->create();
        User::factory()->create();

        $review->likedByUsers()->attach($likedByUsers->modelKeys());

        $actualUsers = $review->likedByUsers;

        $this->assertEqualsCanonicalizing($likedByUsers->modelKeys(), $actualUsers->modelKeys());
    }
}
