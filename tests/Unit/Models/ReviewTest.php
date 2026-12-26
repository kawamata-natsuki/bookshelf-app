<?php

namespace Tests\Unit\Models;

use App\Models\Review;
use PHPUnit\Framework\TestCase;

class ReviewTest extends TestCase
{
    /**
     * レビューの投稿者IDと対象書籍IDがマスアサインメントの対象外であることを確認する。
     */
    public function test_review_guards_user_and_book_ids_from_mass_assignment(): void
    {
        $review = new Review;

        $review->fill([
            'user_id' => 999,
            'book_id' => 1,
            'rating' => 5,
            'comment' => 'test',
        ]);

        $this->assertArrayNotHasKey('user_id', $review->getAttributes());
        $this->assertArrayNotHasKey('book_id', $review->getAttributes());
        $this->assertSame(5, $review->rating);
        $this->assertSame('test', $review->comment);
    }
}
