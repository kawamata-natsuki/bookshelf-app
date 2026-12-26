<?php

namespace Tests\Unit\Models;

use App\Models\Book;
use Carbon\CarbonInterface;
use PHPUnit\Framework\TestCase;

class BookTest extends TestCase
{
    /**
     * 書籍の登録者IDがマスアサインメントの対象外であることを確認する。
     */
    public function test_book_guards_owner_id_from_mass_assignment(): void
    {
        $book = new Book;

        $book->fill([
            'title' => 'テスト書籍',
            'user_id' => 999,
        ]);

        $this->assertSame('テスト書籍', $book->title);
        $this->assertArrayNotHasKey('user_id', $book->getAttributes());
    }

    /**
     * 出版日が日付オブジェクトに変換されることを確認する。
     */
    public function test_published_date_is_cast_to_date(): void
    {
        $book = new Book;

        $book->setRawAttributes([
            'published_date' => '2026-12-25',
        ]);

        $publishedDate = $book->published_date;

        $this->assertInstanceOf(CarbonInterface::class, $publishedDate);
        $this->assertSame('2026-12-25', $publishedDate->format('Y-m-d'));
    }
}
