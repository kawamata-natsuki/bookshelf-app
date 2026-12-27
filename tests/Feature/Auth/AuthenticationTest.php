<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * ゲストがログイン画面を表示できることを確認する。
     */
    public function test_guest_can_view_login_page(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
        $response->assertViewIs('auth.login');
    }

    /**
     * 正しい認証情報でログインできることを確認する。
     */
    public function test_user_can_login(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect('/books');
        $this->assertAuthenticatedAs($user);
    }

    /**
     * 未登録のメールアドレスではログインできないことを確認する。
     */
    public function test_user_cannot_login_with_unregistered_email(): void
    {
        $response = $this->post('/login', [
            'email' => 'abc@example.com',
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    /**
     * パスワードが誤っている場合、ログインできないことを確認する。
     */
    public function test_user_cannot_login_with_incorrect_password(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    /**
     * メールアドレスとパスワードが未入力の場合、バリデーションエラーになることを確認する。
     */
    public function test_login_requires_email_and_password(): void
    {
        $response = $this->post('/login', [
            'email' => '',
            'password' => '',
        ]);

        $response->assertSessionHasErrors([
            'email',
            'password',
        ]);
        $this->assertGuest();
    }

    /**
     * ログイン済みユーザーがログアウトできることを確認する。
     */
    public function test_user_can_logout(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post('/logout');

        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    /**
     * ログイン済みユーザーがログイン画面にアクセスするとリダイレクトされることを確認する。
     */
    public function test_authenticated_user_is_redirected_from_login_page(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get('/login');

        $response->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
    }

    /**
     * ログイン成功後に認証前のアクセス先へリダイレクトされることを確認する。
     */
    public function test_user_is_redirected_to_intended_page_after_login(): void
    {
        $user = User::factory()->create();
        $this->withSession([
            'url.intended' => '/favorites',
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect('/favorites');
        $this->assertAuthenticatedAs($user);
    }
}
