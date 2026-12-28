<?php

namespace Tests\Feature\Books;

use App\Models\Book;
use App\Models\Genre;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookUpdateTest extends TestCase
{
    use RefreshDatabase;

    /**
     * 書籍の所有者が書籍情報を更新できることを確認する。
     */
    public function test_book_owner_can_update_book(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $book = Book::factory()->create([
            'title' => '更新前のタイトル',
            'author' => '更新前の著者',
            'isbn' => '9781234567891',
            'published_date' => '2025-01-01',
            'description' => '更新前の説明です。',
            'image_url' => 'https://example.com/before.jpg',
            'user_id' => $user->id,
        ]);
        $genre = Genre::factory()->create();
        $book->genres()->attach($genre->id);
        $bookData = $this->validBookData([$genre->id]);

        $response = $this->put("/books/{$book->id}", $bookData);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseCount('books', 1);
        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => $bookData['title'],
            'author' => $bookData['author'],
            'isbn' => $bookData['isbn'],
            'published_date' => $bookData['published_date'],
            'description' => $bookData['description'],
            'image_url' => $bookData['image_url'],
            'user_id' => $user->id,
        ]);
        $response->assertRedirect("/books/{$book->id}");
        $response->assertSessionHas('success', '書籍情報を更新しました。');
    }

    /**
     * 書籍更新時にジャンルの追加・維持・解除ができることを確認する。
     */
    public function test_book_owner_can_update_book_genres(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $genres = Genre::factory()->count(3)->create();
        $book = Book::factory()->create([
            'user_id' => $user->id,
        ]);
        $book->genres()->attach([
            $genres[0]->id,
            $genres[1]->id,
        ]);
        $bookData = $this->validBookData([
            $genres[1]->id,
            $genres[2]->id,
        ]);

        $response = $this->put("/books/{$book->id}", $bookData);

        $book->refresh();
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseCount('book_genre', 2);
        $this->assertEqualsCanonicalizing(
            $bookData['genres'],
            $book->genres->modelKeys()
        );
        $this->assertDatabaseCount('genres', 3);
    }

    /**
     * 自身のISBNを変更せずに書籍情報を更新できることを確認する。
     */
    public function test_book_owner_can_update_book_without_changing_isbn(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $book = Book::factory()->create([
            'title' => '更新前書籍',
            'isbn' => '9781234567891',
            'user_id' => $user->id,
        ]);
        $genre = Genre::factory()->create();
        $book->genres()->attach($genre->id);
        $bookData = $this->validBookData([$genre->id]);
        $bookData['isbn'] = $book->isbn;

        $response = $this->put("/books/{$book->id}", $bookData);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseCount('books', 1);
        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => $bookData['title'],
            'isbn' => $book->isbn,
        ]);
    }

    /**
     * 他の書籍で使用されているISBNに更新すると、
     * バリデーションエラーになることを確認する。
     */
    public function test_book_update_rejects_duplicate_isbn(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $book = Book::factory()->create([
            'title' => '更新前書籍',
            'isbn' => '9781234567890',
            'user_id' => $user->id,
        ]);
        $otherBook = Book::factory()->create([
            'isbn' => '9781234567891',
        ]);
        $genre = Genre::factory()->create();
        $book->genres()->attach($genre->id);
        $bookData = $this->validBookData([$genre->id]);
        $bookData['isbn'] = $otherBook->isbn;

        $response = $this->put("/books/{$book->id}", $bookData);

        $response->assertSessionHasErrors([
            'isbn' => 'そのISBNは既に使用されています。',
        ]);
        $this->assertDatabaseCount('books', 2);
        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => $book->title,
            'isbn' => $book->isbn,
        ]);
    }

    /**
     * 書籍更新時に必須項目が未入力の場合、
     * バリデーションエラーになり書籍情報が変更されないことを確認する。
     */
    public function test_book_update_requires_all_required_fields(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $book = Book::factory()->create([
            'title' => '更新前書籍',
            'author' => '更新前著者',
            'isbn' => '9781234567890',
            'user_id' => $user->id,
        ]);
        $genre = Genre::factory()->create();
        $book->genres()->attach($genre->id);
        $bookData = [
            'title' => '',
            'author' => '',
            'isbn' => '',
            'published_date' => '',
        ];

        $response = $this->put("/books/{$book->id}", $bookData);

        $response->assertSessionHasErrors([
            'title',
            'author',
            'isbn',
            'published_date',
            'genres',
        ]);
        $this->assertDatabaseCount('books', 1);
        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => $book->title,
            'author' => $book->author,
            'isbn' => $book->isbn,
            'user_id' => $user->id,
        ]);
        $this->assertDatabaseCount('book_genre', 1);
        $this->assertDatabaseHas('book_genre', [
            'book_id' => $book->id,
            'genre_id' => $genre->id,
        ]);
    }

    /**
     * 存在しないジャンルIDを指定した場合、
     * バリデーションエラーになり書籍情報とジャンルの紐付けが変更されないことを確認する。
     */
    public function test_book_update_rejects_nonexistent_genre(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $book = Book::factory()->create([
            'title' => '更新前書籍',
            'user_id' => $user->id,
        ]);
        $genre = Genre::factory()->create();
        $book->genres()->attach($genre->id);
        $bookData = $this->validBookData([9999]);

        $response = $this->put("/books/{$book->id}", $bookData);

        $response->assertSessionHasErrors([
            'genres.0' => '選択されたジャンルは存在しません。',
        ]);
        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => $book->title,
        ]);
        $this->assertDatabaseCount('book_genre', 1);
        $this->assertDatabaseHas('book_genre', [
            'book_id' => $book->id,
            'genre_id' => $genre->id,
        ]);
    }

    /**
     * 登録済みの説明と画像URLを空に更新できることを確認する。
     */
    public function test_book_owner_can_clear_optional_fields(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $book = Book::factory()->create([
            'description' => '更新前の説明です。',
            'image_url' => 'https://example.com/before.jpg',
            'user_id' => $user->id,
        ]);
        $genre = Genre::factory()->create();
        $book->genres()->attach($genre->id);
        $bookData = $this->validBookData([$genre->id]);
        $bookData['description'] = '';
        $bookData['image_url'] = '';

        $response = $this->put("/books/{$book->id}", $bookData);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseCount('books', 1);
        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'description' => null,
            'image_url' => null,
        ]);
    }

    /**
     * ゲストが書籍を更新しようとするとログイン画面へリダイレクトされることを確認する。
     */
    public function test_guest_cannot_update_book(): void
    {
        $book = Book::factory()->create([
            'title' => '更新前書籍',
        ]);
        $genre = Genre::factory()->create();
        $book->genres()->attach($genre->id);
        $bookData = $this->validBookData([$genre->id]);

        $response = $this->put("/books/{$book->id}", $bookData);

        $response->assertRedirect('/login');
        $this->assertGuest();
        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => $book->title,
        ]);
        $this->assertDatabaseHas('book_genre', [
            'book_id' => $book->id,
            'genre_id' => $genre->id,
        ]);
    }

    /**
     * 存在しない書籍を更新しようとすると404エラーになることを確認する。
     */
    public function test_updating_nonexistent_book_returns_not_found(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $genre = Genre::factory()->create();
        $bookData = $this->validBookData([$genre->id]);

        $response = $this->put('/books/9999', $bookData);

        $response->assertNotFound();
        $this->assertDatabaseCount('books', 0);
        $this->assertDatabaseCount('book_genre', 0);
    }

    /**
     * 書籍の所有者以外が編集画面にアクセスすると403エラーになることを確認する。
     */
    public function test_non_owner_cannot_access_book_edit_page(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $otherUser = User::factory()->create();
        $book = Book::factory()->create([
            'user_id' => $otherUser->id,
        ]);

        $response = $this->get("/books/{$book->id}/edit");

        $response->assertForbidden();
    }

    /**
     * 書籍の所有者以外が更新しようとすると403エラーになることを確認する。
     */
    public function test_non_owner_cannot_update_book(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $otherUser = User::factory()->create();
        $book = Book::factory()->create([
            'title' => '更新前書籍',
            'user_id' => $otherUser->id,
        ]);
        $genre = Genre::factory()->create();
        $book->genres()->attach($genre->id);
        $bookData = $this->validBookData([$genre->id]);

        $response = $this->put("/books/{$book->id}", $bookData);

        $response->assertForbidden();
        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => $book->title,
            'user_id' => $book->user_id,
        ]);
        $this->assertDatabaseHas('book_genre', [
            'book_id' => $book->id,
            'genre_id' => $genre->id,
        ]);
    }

    /**
     * 更新時に他のユーザーIDを指定しても、
     * 書籍の所有者が変更されないことを確認する。
     */
    public function test_book_update_ignores_specified_user_id(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $otherUser = User::factory()->create();
        $book = Book::factory()->create([
            'title' => '更新前書籍',
            'user_id' => $user->id,
        ]);
        $genre = Genre::factory()->create();
        $bookData = $this->validBookData([$genre->id]);
        $bookData['user_id'] = $otherUser->id;

        $response = $this->put("/books/{$book->id}", $bookData);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => $bookData['title'],
            'user_id' => $book->user_id,
        ]);
    }

    /**
     * 正常な書籍更新データを取得する。
     *
     * @param  array<int, int>  $genreIds  ジャンルIDの配列
     * @return array<string, mixed>
     */
    private function validBookData(array $genreIds): array
    {
        return [
            'title' => 'テスト書籍',
            'author' => 'テスト著者',
            'isbn' => '9781234567890',
            'published_date' => '2026-12-24',
            'description' => 'テスト書籍の説明です。',
            'image_url' => 'https://example.com/book.jpg',
            'genres' => $genreIds,
        ];
    }
}
