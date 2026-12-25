<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageAccessTest extends TestCase
{
    /**
     * ルートURLへのアクセス時に書籍一覧画面へリダイレクトすることを確認する。
     */
    public function test_root_redirects_to_books_index(): void
    {
        $response = $this->get('/');

        $response->assertStatus(302);
        $response->assertRedirect('/books');
    }
}
