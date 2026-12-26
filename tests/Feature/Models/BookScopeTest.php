<?php

namespace Tests\Feature\Models;

use App\Models\Book;
use App\Models\Genre;
use App\Models\Review;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookScopeTest extends TestCase
{
    use RefreshDatabase;

    /**
     * レビューの平均評価を取得できることを確認する。
     */
    public function test_with_avg_rating_calculates_average_rating(): void
    {
        $book = Book::factory()->create();
        Review::factory()->count(3)->sequence(
            ['rating' => 3],
            ['rating' => 4],
            ['rating' => 5],
        )->create([
            'book_id' => $book->id,
        ]);
        Review::factory()->create([
            'rating' => 1,
        ]);

        $actualBook = Book::withAvgRating()->findOrFail($book->id);

        $this->assertEquals(4, $actualBook->reviews_avg_rating);
    }

    /**
     * レビューが0件の場合、null を返すことを確認する。
     */
    public function test_with_avg_rating_returns_null_when_no_reviews_exist(): void
    {
        $book = Book::factory()->create();

        $actualBook = Book::withAvgRating()->findOrFail($book->id);

        $this->assertArrayHasKey('reviews_avg_rating', $actualBook->getAttributes());
        $this->assertNull($actualBook->reviews_avg_rating);
    }

    /**
     * 書籍が登録日時の降順で取得されることを確認する。
     */
    public function test_latest_first_orders_books_by_created_at_desc(): void
    {
        $books = Book::factory()->count(3)->sequence(
            ['created_at' => '2026-12-25 10:00:00'],
            ['created_at' => '2026-12-23 10:00:00'],
            ['created_at' => '2026-12-24 10:00:00'],
        )->create();

        $actualBooks = Book::latestFirst()->get();

        $expectedIds = [
            $books[0]->id,
            $books[2]->id,
            $books[1]->id,
        ];

        $this->assertSame($expectedIds, $actualBooks->modelKeys());
    }

    /**
     * 登録日時が同じ場合、書籍IDの降順で取得されることを確認する。
     */
    public function test_latest_first_orders_books_by_id_desc_when_created_at_is_same(): void
    {
        $books = Book::factory()->count(3)->create([
            'created_at' => '2026-12-25 10:00:00',
        ]);

        $actualBooks = Book::latestFirst()->get();

        $expectedIds = [
            $books[2]->id,
            $books[1]->id,
            $books[0]->id,
        ];

        $this->assertSame($expectedIds, $actualBooks->modelKeys());
    }

    /**
     * タイトルの部分一致で書籍を検索できることを確認する。
     */
    public function test_search_keyword_matches_partial_title(): void
    {
        $books = Book::factory()->count(2)->sequence(
            ['title' => 'test1', 'author' => '山田太郎'],
            ['title' => 'my test book', 'author' => '田中花子'],
        )->create();
        Book::factory()->create([
            'title' => 'example',
            'author' => '佐藤次郎',
        ]);

        $actualBooks = Book::searchKeyword('test')->get();

        $this->assertEqualsCanonicalizing($books->modelKeys(), $actualBooks->modelKeys());
    }

    /**
     * 著者名の部分一致で書籍を検索できることを確認する。
     */
    public function test_search_keyword_matches_partial_author(): void
    {
        $books = Book::factory()->count(2)->sequence(
            ['title' => 'test1', 'author' => '山田太郎'],
            ['title' => 'test2', 'author' => '山田花子'],
        )->create();
        Book::factory()->create([
            'title' => 'test3',
            'author' => '佐藤次郎',
        ]);

        $actualBooks = Book::searchKeyword('田')->get();

        $this->assertEqualsCanonicalizing($books->modelKeys(), $actualBooks->modelKeys());
    }

    /**
     * 指定したジャンルに紐付く書籍のみ取得できることを確認する。
     */
    public function test_filter_by_genre_returns_only_matching_books(): void
    {
        $genres = Genre::factory()->count(2)->sequence(
            ['name' => '小説'],
            ['name' => 'ミステリー'],
        )->create();

        $books = Book::factory()->count(3)->create();

        $books[0]->genres()->attach($genres[0]->id);
        $books[1]->genres()->attach($genres->modelKeys());
        $books[2]->genres()->attach($genres[1]->id);

        $actualBooks = Book::filterByGenre($genres[0]->id)->get();

        $expectedIds = [
            $books[0]->id,
            $books[1]->id,
        ];

        $this->assertEqualsCanonicalizing($expectedIds, $actualBooks->modelKeys());
    }
}
