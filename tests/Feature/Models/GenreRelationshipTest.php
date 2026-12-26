<?php

namespace Tests\Feature\Models;

use App\Models\Book;
use App\Models\Genre;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GenreRelationshipTest extends TestCase
{
    use RefreshDatabase;

    /**
     * ジャンルに紐づく書籍を取得できることを確認する。
     */
    public function test_genre_belongs_to_many_books(): void
    {
        $genre = Genre::factory()->create();

        $books = Book::factory()->count(2)->create();
        Book::factory()->create();

        $genre->books()->attach($books->modelKeys());

        $actualBooks = $genre->books;

        $this->assertEqualsCanonicalizing($books->modelKeys(), $actualBooks->modelKeys());
    }
}
