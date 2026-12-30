<?php

namespace Tests\Feature\Books;

use App\Models\Book;
use App\Models\Genre;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookDisplayTest extends TestCase
{
    use RefreshDatabase;

    /**
     * 書籍一覧画面に書籍のタイトル・著者名・ジャンル名が表示されることを確認する。
     */
    public function test_book_index_displays_book_information(): void
    {
        $book = Book::factory()->create();
        $genres = Genre::factory()->count(2)->create();
        $book->genres()->attach($genres->modelKeys());

        $response = $this->get('/books');

        $response->assertOk();
        $response->assertSeeText($book->title);
        $response->assertSeeText($book->author);
        $response->assertSeeText($genres->pluck('name')->all());
    }

    /**
     * 書籍一覧画面にレビューの平均評価が表示されることを確認する。
     */
    public function test_book_index_displays_average_rating(): void
    {
        $book = Book::factory()->create();
        Review::factory()->count(2)->sequence(
            ['rating' => 4],
            ['rating' => 5],
        )->create([
            'book_id' => $book->id,
        ]);

        $response = $this->get('/books');

        $response->assertOk();
        $response->assertSeeText('(4.5)');
    }

    /**
     * 書籍一覧画面に書籍が最新順で表示されることを確認する。
     */
    public function test_book_index_displays_books_in_latest_order(): void
    {
        $books = Book::factory()->count(3)->sequence(
            ['title' => '書籍A', 'created_at' => '2026-12-20 10:00:00'],
            ['title' => '書籍B', 'created_at' => '2026-12-19 10:00:00'],
            ['title' => '書籍C', 'created_at' => '2026-12-20 10:00:00'],
        )->create();

        $response = $this->get('/books');

        $response->assertOk();
        $response->assertSeeTextInOrder([
            $books[2]->title,
            $books[0]->title,
            $books[1]->title,
        ]);
    }

    /**
     * 書籍一覧画面で書籍が10件ずつページネーションされることを確認する。
     */
    public function test_book_index_paginates_books_by_ten(): void
    {
        Book::factory()->count(11)->create();

        $response = $this->get('/books');

        $response->assertOk();
        $response->assertViewHas('books', function ($paginator) {
            return $paginator->count() === 10
                && $paginator->total() === 11
                && $paginator->perPage() === 10
                && $paginator->currentPage() === 1
                && $paginator->lastPage() === 2;
        });
    }

    /**
     * 書籍が登録されていない場合、書籍一覧画面に案内メッセージが表示されることを確認する。
     */
    public function test_book_index_displays_message_when_no_books_exist(): void
    {
        $response = $this->get('/books');

        $response->assertOk();
        $response->assertSeeText('書籍が登録されていません。');
    }

    /**
     * 書籍詳細画面に対象書籍の情報とジャンル名が表示されることを確認する。
     */
    public function test_book_detail_displays_book_information(): void
    {
        $book = Book::factory()->create();
        $genres = Genre::factory()->count(2)->create();
        $book->genres()->attach($genres->modelKeys());

        $response = $this->get("/books/{$book->id}");

        $response->assertOk();
        $response->assertSeeText([
            $book->title,
            $book->author,
            $book->isbn,
            $book->published_date->format('Y-m-d'),
            $book->description,
        ]);
        $response->assertSeeText($genres->pluck('name')->all());
    }

    /**
     * 書籍詳細画面に対象書籍のレビューと投稿者名が表示され、
     * 他の書籍のレビューは表示されないことを確認する。
     */
    public function test_book_detail_displays_only_reviews_of_the_selected_book(): void
    {
        $books = Book::factory()->count(2)->sequence(
            ['title' => '書籍A'],
            ['title' => '書籍B'],
        )->create();
        $reviews = Review::factory()->count(2)->sequence(
            ['comment' => '書籍Aのレビュー', 'book_id' => $books[0]->id],
            ['comment' => '書籍Bのレビュー', 'book_id' => $books[1]->id],
        )->create();

        $response = $this->get("/books/{$books[0]->id}");

        $response->assertOk();
        $response->assertSeeText('書籍Aのレビュー');
        $response->assertSeeText($reviews[0]->user->name);
        $response->assertDontSeeText('書籍Bのレビュー');
    }

    /**
     * 書籍登録画面に登録済みの全ジャンルが表示されることを確認する。
     */
    public function test_book_create_page_displays_all_genres(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $genres = Genre::factory()->count(3)->create();

        $response = $this->get('/books/create');

        $response->assertOk();
        $response->assertSeeText($genres->pluck('name')->all());
    }

    /**
     * 書籍編集画面に登録済みの書籍情報と選択済みのジャンルが反映されることを確認する。
     */
    public function test_book_edit_page_displays_existing_book_information(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $book = Book::factory()->create([
            'user_id' => $user->id,
        ]);
        $genres = Genre::factory()->count(3)->create();
        $book->genres()->attach($genres->take(2)->modelKeys());

        $response = $this->get("/books/{$book->id}/edit");

        $response->assertOk();
        $response->assertSee([
            $book->title,
            $book->author,
            $book->isbn,
            $book->published_date->format('Y-m-d'),
            $book->description,
            $book->image_url,
        ]);
        $response->assertSeeText($genres->pluck('name')->all());
        $viewBook = $response->viewData('book');
        $this->assertEqualsCanonicalizing(
            $genres->take(2)->modelKeys(),
            $viewBook->genres->modelKeys()
        );
    }

    /**
     * ジャンルが登録されていない場合、書籍登録画面に案内メッセージが表示されることを確認する。
     */
    public function test_book_create_page_displays_message_when_no_genres_exist(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get('/books/create');

        $response->assertOk();
        $response->assertSeeText('ジャンルが登録されていません。先にジャンルを登録してください。');
    }

    /**
     * 書籍の所有者には詳細画面に編集・削除ボタンが表示されることを確認する。
     */
    public function test_book_owner_can_see_edit_and_delete_buttons(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $book = Book::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this->get("/books/{$book->id}");

        $response->assertOk();
        $response->assertSeeText(['編集', '削除']);
    }

    /**
     * 書籍の所有者以外には詳細画面に編集・削除ボタンが表示されないことを確認する。
     */
    public function test_non_owner_cannot_see_edit_and_delete_buttons(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $otherUser = User::factory()->create();
        $book = Book::factory()->create([
            'user_id' => $otherUser->id,
        ]);

        $response = $this->get("/books/{$book->id}");

        $response->assertOk();
        $response->assertDontSeeText(['編集', '削除']);
    }

    /**
     * 存在しない書籍の編集画面にアクセスすると404エラーになることを確認する。
     */
    public function test_nonexistent_book_edit_page_returns_not_found(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get('/books/9999/edit');

        $response->assertNotFound();
    }
}
