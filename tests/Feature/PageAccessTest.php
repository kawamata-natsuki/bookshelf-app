<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Genre;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PageAccessTest extends TestCase
{
    use RefreshDatabase;

    /**
     * ルートURLへのアクセス時に書籍一覧画面へリダイレクトすることを確認する。
     */
    public function test_root_redirects_to_books_index(): void
    {
        $response = $this->get('/');

        $response->assertStatus(302);
        $response->assertRedirect('/books');
    }

    /**
     * ゲストが公開画面を表示できることを確認する。
     */
    #[DataProvider('publicPageProvider')]
    public function test_guest_can_access_public_pages(string $url, string $view): void
    {
        $response = $this->get($url);

        $response->assertOk();
        $response->assertViewIs($view);
        $this->assertGuest();
    }

    /**
     * ログイン済みユーザーが公開画面を表示できることを確認する。
     */
    #[DataProvider('publicPageProvider')]
    public function test_authenticated_user_can_access_public_pages(string $url, string $view): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get($url);

        $response->assertOk();
        $response->assertViewIs($view);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * ゲストが認証必須画面にアクセスするとログイン画面へリダイレクトされることを確認する。
     */
    #[DataProvider('protectedPageProvider')]
    public function test_guest_is_redirected_to_login_from_protected_pages(string $url, string $view): void
    {
        $response = $this->get($url);

        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    /**
     * ログイン済みユーザーが認証必須画面を表示できることを確認する。
     */
    #[DataProvider('protectedPageProvider')]
    public function test_authenticated_user_can_access_protected_pages(string $url, string $view): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get($url);

        $response->assertOk();
        $response->assertViewIs($view);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * ゲストが書籍詳細画面を表示できることを確認する。
     */
    public function test_guest_can_access_book_detail_page(): void
    {
        $book = Book::factory()->create();

        $response = $this->get("/books/{$book->id}");

        $response->assertOk();
        $response->assertViewIs('books.show');
        $this->assertGuest();
    }

    /**
     * ログイン済みユーザーが書籍詳細画面を表示できることを確認する。
     */
    public function test_authenticated_user_can_access_book_detail_page(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $book = Book::factory()->create();

        $response = $this->get("/books/{$book->id}");

        $response->assertOk();
        $response->assertViewIs('books.show');
        $this->assertAuthenticatedAs($user);
    }

    /**
     * 存在しない書籍の詳細画面にアクセスすると404エラーになることを確認する。
     */
    public function test_nonexistent_book_returns_not_found(): void
    {
        $response = $this->get('/books/1');

        $response->assertNotFound();
    }

    /**
     * ゲストが書籍編集画面にアクセスするとログイン画面へリダイレクトされることを確認する。
     */
    public function test_guest_is_redirected_to_login_from_book_edit_page(): void
    {
        $book = Book::factory()->create();

        $response = $this->get("/books/{$book->id}/edit");

        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    /**
     * 書籍の所有者が書籍編集画面を表示できることを確認する。
     */
    public function test_book_owner_can_access_book_edit_page(): void
    {
        $user = User::factory()->create();
        $book = Book::factory()->create(['user_id' => $user->id]);
        $this->actingAs($user);

        $response = $this->get("/books/{$book->id}/edit");

        $response->assertOk();
        $response->assertViewIs('books.edit');
        $this->assertAuthenticatedAs($user);
    }

    /**
     * ゲストがレビュー編集画面にアクセスするとログイン画面へリダイレクトされることを確認する。
     */
    public function test_guest_is_redirected_to_login_from_review_edit_page(): void
    {
        $review = Review::factory()->create();

        $response = $this->get("/reviews/{$review->id}/edit");

        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    /**
     * レビューの投稿者がレビュー編集画面を表示できることを確認する。
     */
    public function test_review_author_can_access_review_edit_page(): void
    {
        $user = User::factory()->create();
        $review = Review::factory()->create(['user_id' => $user->id]);
        $this->actingAs($user);

        $response = $this->get("/reviews/{$review->id}/edit");

        $response->assertOk();
        $response->assertViewIs('reviews.edit');
        $this->assertAuthenticatedAs($user);
    }

    /**
     * ゲストがジャンル詳細画面にアクセスするとログイン画面へリダイレクトされることを確認する。
     */
    public function test_guest_is_redirected_to_login_from_genre_detail_page(): void
    {
        $genre = Genre::factory()->create();

        $response = $this->get("/genres/{$genre->id}");

        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    /**
     * ログイン済みユーザーがジャンル詳細画面を表示できることを確認する。
     */
    public function test_authenticated_user_can_access_genre_detail_page(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $genre = Genre::factory()->create();

        $response = $this->get("/genres/{$genre->id}");

        $response->assertOk();
        $response->assertViewIs('genres.show');
        $this->assertAuthenticatedAs($user);
    }

    /**
     * ゲストがジャンル編集画面にアクセスするとログイン画面へリダイレクトされることを確認する。
     */
    public function test_guest_is_redirected_to_login_from_genre_edit_page(): void
    {
        $genre = Genre::factory()->create();

        $response = $this->get("/genres/{$genre->id}/edit");

        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    /**
     * ログイン済みユーザーがジャンル編集画面を表示できることを確認する。
     */
    public function test_authenticated_user_can_access_genre_edit_page(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $genre = Genre::factory()->create();

        $response = $this->get("/genres/{$genre->id}/edit");

        $response->assertOk();
        $response->assertViewIs('genres.edit');
        $this->assertAuthenticatedAs($user);
    }

    /**
     * 存在しないジャンルの詳細画面にアクセスすると404エラーになることを確認する。
     */
    public function test_nonexistent_genre_returns_not_found(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get('/genres/1');

        $response->assertNotFound();
    }

    /**
     * 公開画面のURLとビュー名を取得する。
     *
     * @return array<string, array{string, string}>
     */
    public static function publicPageProvider(): array
    {
        return [
            '書籍一覧画面' => ['/books', 'books.index'],
            'ランキング画面' => ['/ranking', 'ranking.index'],
        ];
    }

    /**
     * 認証必須画面のURLとビュー名を取得する。
     *
     * @return array<string, array{string, string}>
     */
    public static function protectedPageProvider(): array
    {
        return [
            '書籍登録画面' => ['/books/create', 'books.create'],
            'お気に入り一覧画面' => ['/favorites', 'favorites.index'],
            'ジャンル一覧画面' => ['/genres', 'genres.index'],
            'ジャンル登録画面' => ['/genres/create', 'genres.create'],
        ];
    }
}
