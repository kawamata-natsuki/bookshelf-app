<?php

namespace Tests\Feature\Books;

use App\Models\Book;
use App\Models\Genre;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class BookStoreTest extends TestCase
{
    use RefreshDatabase;

    /**
     * ログイン済みユーザーが書籍を登録できることを確認する。
     */
    public function test_authenticated_user_can_register_book(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $genres = Genre::factory()->count(2)->create();
        $bookData = $this->validBookData($genres->modelKeys());

        $response = $this->post('/books', $bookData);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseCount('books', 1);
        $this->assertDatabaseHas('books', [
            'title' => $bookData['title'],
            'author' => $bookData['author'],
            'isbn' => $bookData['isbn'],
            'published_date' => $bookData['published_date'],
            'description' => $bookData['description'],
            'image_url' => $bookData['image_url'],
            'user_id' => $user->id,
        ]);
        $book = Book::where('isbn', $bookData['isbn'])->firstOrFail();
        $this->assertEqualsCanonicalizing($genres->modelKeys(), $book->genres->modelKeys());
        $response->assertRedirect("/books/{$book->id}");
        $response->assertSessionHas('success', '書籍を登録しました。');
    }

    /**
     * 説明と画像URLが未入力でも書籍を登録できることを確認する。
     */
    public function test_book_can_be_registered_without_optional_fields(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $genre = Genre::factory()->create();
        $bookData = $this->validBookData([$genre->id]);
        $bookData['description'] = '';
        $bookData['image_url'] = '';

        $response = $this->post('/books', $bookData);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseCount('books', 1);
        $this->assertDatabaseHas('books', [
            'description' => null,
            'image_url' => null,
        ]);
    }

    /**
     * 書籍登録時に必須項目が未入力の場合、バリデーションエラーになることを確認する。
     */
    public function test_book_registration_requires_all_required_fields(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $bookData = [
            'title' => '',
            'author' => '',
            'isbn' => '',
            'published_date' => '',
        ];

        $response = $this->post('/books', $bookData);

        $response->assertSessionHasErrors([
            'title',
            'author',
            'isbn',
            'published_date',
            'genres',
        ]);
        $this->assertDatabaseCount('books', 0);
        $this->assertDatabaseCount('book_genre', 0);
    }

    /**
     * 書籍登録時に各項目が最大文字数を超える場合、
     * バリデーションエラーになることを確認する。
     */
    #[DataProvider('exceedingMaxLengthProvider')]
    public function test_book_registration_rejects_fields_exceeding_max_length(string $field, string $value): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $genre = Genre::factory()->create();
        $bookData = $this->validBookData([$genre->id]);
        $bookData[$field] = $value;

        $response = $this->post('/books', $bookData);

        $response->assertSessionHasErrors([$field]);
        $this->assertDatabaseCount('books', 0);
        $this->assertDatabaseCount('book_genre', 0);
    }

    /**
     * ISBNが13桁の数字でない場合、バリデーションエラーになることを確認する。
     */
    #[DataProvider('invalidIsbnProvider')]
    public function test_book_registration_rejects_invalid_isbn(string $isbn): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $genre = Genre::factory()->create();
        $bookData = $this->validBookData([$genre->id]);
        $bookData['isbn'] = $isbn;

        $response = $this->post('/books', $bookData);

        $response->assertSessionHasErrors([
            'isbn' => 'ISBNは13桁で入力してください。',
        ]);
        $this->assertDatabaseCount('books', 0);
        $this->assertDatabaseCount('book_genre', 0);
    }

    /**
     * 登録済みのISBNを使用した場合、バリデーションエラーになることを確認する。
     */
    public function test_book_registration_rejects_duplicate_isbn(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $genre = Genre::factory()->create();
        $book = Book::factory()->create(['isbn' => '9781234567891']);
        $bookData = $this->validBookData([$genre->id]);
        $bookData['isbn'] = $book->isbn;

        $response = $this->post('/books', $bookData);

        $response->assertSessionHasErrors([
            'isbn' => 'そのISBNは既に使用されています。',
        ]);
        $this->assertDatabaseCount('books', 1);
        $this->assertDatabaseCount('book_genre', 0);
    }

    /**
     * 出版日の形式が不正な場合や存在しない日付の場合、
     * バリデーションエラーになることを確認する。
     */
    #[DataProvider('invalidPublishedDateProvider')]
    public function test_book_registration_rejects_invalid_published_date(string $publishedDate): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $genre = Genre::factory()->create();
        $bookData = $this->validBookData([$genre->id]);
        $bookData['published_date'] = $publishedDate;

        $response = $this->post('/books', $bookData);

        $response->assertSessionHasErrors([
            'published_date' => '出版日は有効な日付形式で入力してください。',
        ]);
        $this->assertDatabaseCount('books', 0);
        $this->assertDatabaseCount('book_genre', 0);
    }

    /**
     * 画像URLの形式が不正な場合、バリデーションエラーになることを確認する。
     */
    public function test_book_registration_rejects_invalid_image_url(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $genre = Genre::factory()->create();
        $bookData = $this->validBookData([$genre->id]);
        $bookData['image_url'] = 'invalid-url';

        $response = $this->post('/books', $bookData);

        $response->assertSessionHasErrors([
            'image_url' => '画像URLは有効なURL形式で入力してください。',
        ]);
        $this->assertDatabaseCount('books', 0);
        $this->assertDatabaseCount('book_genre', 0);
    }

    /**
     * ジャンルが空配列の場合、バリデーションエラーになることを確認する。
     */
    public function test_book_registration_rejects_empty_genres(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $bookData = $this->validBookData([]);

        $response = $this->post('/books', $bookData);

        $response->assertSessionHasErrors(['genres' => 'ジャンルは1つ以上選択してください。']);
        $this->assertDatabaseCount('books', 0);
        $this->assertDatabaseCount('book_genre', 0);
    }

    /**
     * 存在しないジャンルIDを指定した場合、バリデーションエラーになることを確認する。
     */
    public function test_book_registration_rejects_nonexistent_genre(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $bookData = $this->validBookData([9999]);

        $response = $this->post('/books', $bookData);

        $response->assertSessionHasErrors([
            'genres.0' => '選択されたジャンルは存在しません。',
        ]);
        $this->assertDatabaseCount('books', 0);
        $this->assertDatabaseCount('book_genre', 0);
    }

    /**
     * 同じジャンルIDを複数指定した場合、バリデーションエラーになることを確認する。
     */
    public function test_book_registration_rejects_duplicate_genres(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $genre = Genre::factory()->create();
        $bookData = $this->validBookData([$genre->id, $genre->id]);

        $response = $this->post('/books', $bookData);

        $response->assertSessionHasErrors([
            'genres.0' => '同じジャンルを複数選択することはできません。',
            'genres.1' => '同じジャンルを複数選択することはできません。',
        ]);
        $this->assertDatabaseCount('books', 0);
        $this->assertDatabaseCount('book_genre', 0);
    }

    /**
     * ゲストが書籍を登録しようとするとログイン画面へリダイレクトされることを確認する。
     */
    public function test_guest_cannot_register_book(): void
    {
        $genre = Genre::factory()->create();
        $bookData = $this->validBookData([$genre->id]);

        $response = $this->post('/books', $bookData);

        $response->assertRedirect('/login');
        $this->assertGuest();
        $this->assertDatabaseCount('books', 0);
        $this->assertDatabaseCount('book_genre', 0);
    }

    /**
     * 書籍登録時に入力値の型が不正な場合、
     * バリデーションエラーになることを確認する。
     */
    #[DataProvider('invalidFieldTypeProvider')]
    public function test_book_registration_rejects_invalid_field_types(string $field, mixed $value): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $genre = Genre::factory()->create();
        $bookData = $this->validBookData([$genre->id]);
        $bookData[$field] = $value;

        $response = $this->post('/books', $bookData);

        $response->assertSessionHasErrors([$field]);
        $this->assertDatabaseCount('books', 0);
        $this->assertDatabaseCount('book_genre', 0);
    }

    /**
     * 登録時に他のユーザーIDを指定しても、
     * ログインユーザーが書籍の所有者になることを確認する。
     */
    public function test_book_registration_ignores_specified_user_id(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $otherUser = User::factory()->create();
        $genre = Genre::factory()->create();
        $bookData = $this->validBookData([$genre->id]);
        $bookData['user_id'] = $otherUser->id;

        $response = $this->post('/books', $bookData);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseCount('books', 1);
        $this->assertDatabaseHas('books', [
            'user_id' => $user->id,
        ]);
    }

    /**
     * 各項目が最大文字数ちょうどの場合、
     * 書籍を登録できることを確認する。
     */
    public function test_book_can_be_registered_with_max_length_fields(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $genre = Genre::factory()->create();
        $bookData = $this->validBookData([$genre->id]);
        $bookData['title'] = str_repeat('a', 255);
        $bookData['author'] = str_repeat('a', 255);
        $bookData['description'] = str_repeat('a', 2000);
        $bookData['image_url'] = 'https://example.com/'.str_repeat('a', 255 - strlen('https://example.com/'));

        $response = $this->post('/books', $bookData);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseCount('books', 1);
        $this->assertDatabaseHas('books', [
            'title' => $bookData['title'],
            'author' => $bookData['author'],
            'description' => $bookData['description'],
            'image_url' => $bookData['image_url'],
        ]);
    }

    /**
     * 正常な書籍登録データを取得する。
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

    /**
     * 最大文字数を超える入力項目と入力値を取得する。
     *
     * @return array<string, array{string, string}>
     */
    public static function exceedingMaxLengthProvider(): array
    {
        return [
            'タイトルが256文字' => ['title', str_repeat('a', 256)],
            '著者が256文字' => ['author', str_repeat('a', 256)],
            '説明が2001文字' => ['description', str_repeat('a', 2001)],
            '画像URLが256文字' => ['image_url', 'https://example.com/'.str_repeat('a', 256 - strlen('https://example.com/'))],
        ];
    }

    /**
     * 不正な形式のISBNを取得する。
     *
     * @return array<string, array{string}>
     */
    public static function invalidIsbnProvider(): array
    {
        return [
            'ISBNが12桁' => ['978123456789'],
            'ISBNが14桁' => ['97812345678901'],
            'ISBNに数字以外が含まれる' => ['978123456789a'],
        ];
    }

    /**
     * 不正な出版日を取得する。
     *
     * @return array<string, array{string}>
     */
    public static function invalidPublishedDateProvider(): array
    {
        return [
            '日付形式が不正' => ['2026/12/24'],
            '存在しない日付' => ['2026-02-30'],
        ];
    }

    /**
     * データ型が不正な入力項目と入力値を取得する。
     *
     * @return array<string, array{string, mixed}>
     */
    public static function invalidFieldTypeProvider(): array
    {
        return [
            'タイトルが配列' => ['title', ['test']],
            '著者名が配列' => ['author', ['test']],
            'ISBNが整数' => ['isbn', 9781234567890],
            'ジャンルが文字列' => ['genres', '1'],
            '説明文が配列' => ['description', ['test']],
            '画像URLが配列' => ['image_url', ['test']],
        ];
    }
}
