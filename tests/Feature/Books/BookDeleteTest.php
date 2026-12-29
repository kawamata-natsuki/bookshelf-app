<?php

namespace Tests\Feature\Books;

use App\Models\Book;
use App\Models\Genre;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookDeleteTest extends TestCase
{
    use RefreshDatabase;

    /**
     * 書籍の所有者が書籍を削除できることを確認する。
     */
    public function test_book_owner_can_delete_book(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $book = Book::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this->delete("/books/{$book->id}");

        $this->assertDatabaseMissing('books', ['id' => $book->id]);
        $this->assertDatabaseCount('books', 0);
        $response->assertRedirect('/books');
        $response->assertSessionHas('success', '書籍を削除しました。');
    }

    /**
     * 書籍を削除すると関連データが削除され、
     * ユーザー・ジャンル・他の書籍には影響しないことを確認する。
     */
    public function test_deleting_book_removes_related_data_and_preserves_unrelated_data(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $book = Book::factory()->create([
            'user_id' => $user->id,
        ]);
        $otherUser = User::factory()->create();
        $otherBook = Book::factory()->create([
            'user_id' => $user->id,
        ]);
        $genre = Genre::factory()->create();
        $book->genres()->attach($genre->id);
        $otherBook->genres()->attach($genre->id);
        $review = Review::factory()->create([
            'book_id' => $book->id,
            'user_id' => $otherUser->id,
        ]);
        $review->likedByUsers()->attach($user->id);
        $book->favoritedByUsers()->attach($otherUser->id);

        $response = $this->delete("/books/{$book->id}");

        $response->assertRedirect('/books');
        $this->assertDatabaseMissing('books', [
            'id' => $book->id,
        ]);
        $this->assertDatabaseMissing('reviews', [
            'id' => $review->id,
        ]);
        $this->assertDatabaseMissing('review_likes', [
            'review_id' => $review->id,
        ]);
        $this->assertDatabaseMissing('favorites', [
            'book_id' => $book->id,
        ]);
        $this->assertDatabaseMissing('book_genre', [
            'book_id' => $book->id,
        ]);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
        ]);
        $this->assertDatabaseHas('users', [
            'id' => $otherUser->id,
        ]);
        $this->assertDatabaseHas('genres', [
            'id' => $genre->id,
        ]);
        $this->assertDatabaseHas('books', [
            'id' => $otherBook->id,
        ]);
        $this->assertDatabaseHas('book_genre', [
            'book_id' => $otherBook->id,
            'genre_id' => $genre->id,
        ]);
    }

    /**
     * ゲストが書籍を削除しようとするとログイン画面へリダイレクトされることを確認する。
     */
    public function test_guest_cannot_delete_book(): void
    {
        $book = Book::factory()->create();

        $response = $this->delete("/books/{$book->id}");

        $response->assertRedirect('/login');
        $this->assertGuest();
        $this->assertDatabaseHas('books', [
            'id' => $book->id,
        ]);
    }

    /**
     * 存在しない書籍を削除しようとすると404エラーになることを確認する。
     */
    public function test_deleting_nonexistent_book_returns_not_found(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->delete('/books/9999');

        $response->assertNotFound();
    }

    /**
     * 書籍の所有者以外が削除しようとすると403エラーになることを確認する。
     */
    public function test_non_owner_cannot_delete_book(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $otherUser = User::factory()->create();
        $book = Book::factory()->create([
            'user_id' => $otherUser->id,
        ]);

        $response = $this->delete("/books/{$book->id}");

        $response->assertForbidden();
        $this->assertDatabaseHas('books', [
            'id' => $book->id,
        ]);
    }
}
