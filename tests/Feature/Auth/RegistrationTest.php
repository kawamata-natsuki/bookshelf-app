<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * ゲストが会員登録画面を表示できることを確認する。
     */
    public function test_guest_can_view_registration_page(): void
    {
        $response = $this->get('/register');

        $response->assertOk();
        $response->assertViewIs('auth.register');
    }

    /**
     * ゲストが会員登録できることを確認する。
     */
    public function test_user_can_register(): void
    {
        $newUser = $this->validRegistrationData();

        $response = $this->post('/register', $newUser);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect('/books');
        $this->assertDatabaseHas('users', [
            'name' => $newUser['name'],
            'email' => $newUser['email'],
        ]);

        $user = User::where('email', $newUser['email'])->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertTrue(Hash::check($newUser['password'], $user->password));
    }

    /**
     * 会員登録時に必須項目が未入力の場合、バリデーションエラーになることを確認する。
     */
    public function test_registration_requires_all_fields(): void
    {
        $newUser = [
            'name' => '',
            'email' => '',
            'password' => '',
            'password_confirmation' => '',
        ];

        $response = $this->post('/register', $newUser);

        $response->assertSessionHasErrors([
            'name',
            'email',
            'password',
            'password_confirmation',
        ]);
        $this->assertDatabaseCount('users', 0);
        $this->assertGuest();
    }

    /**
     * 名前が255文字を超える場合、バリデーションエラーになることを確認する。
     */
    public function test_registration_rejects_name_exceeding_max_length(): void
    {
        $newUser = $this->validRegistrationData();
        $newUser['name'] = str_repeat('a', 256);

        $response = $this->post('/register', $newUser);

        $response->assertSessionHasErrors(['name']);
        $this->assertDatabaseCount('users', 0);
        $this->assertGuest();
    }

    /**
     * メールアドレスの形式が不正な場合、バリデーションエラーになることを確認する。
     */
    public function test_registration_rejects_invalid_email(): void
    {
        $newUser = $this->validRegistrationData();
        $newUser['email'] = 'test';

        $response = $this->post('/register', $newUser);

        $response->assertSessionHasErrors(['email']);
        $this->assertDatabaseCount('users', 0);
        $this->assertGuest();
    }

    /**
     * パスワードが8文字未満の場合、バリデーションエラーになることを確認する。
     */
    public function test_registration_rejects_short_password(): void
    {
        $newUser = $this->validRegistrationData();
        $newUser['password'] = '1234567';
        $newUser['password_confirmation'] = '1234567';

        $response = $this->post('/register', $newUser);

        $response->assertSessionHasErrors(['password']);
        $this->assertDatabaseCount('users', 0);
        $this->assertGuest();
    }

    /**
     * 確認用パスワードが一致しない場合、バリデーションエラーになることを確認する。
     */
    public function test_registration_rejects_mismatched_password_confirmation(): void
    {
        $newUser = $this->validRegistrationData();
        $newUser['password_confirmation'] = '12345678';

        $response = $this->post('/register', $newUser);

        $response->assertSessionHasErrors(['password_confirmation']);
        $this->assertDatabaseCount('users', 0);
        $this->assertGuest();
    }

    /**
     * メールアドレスが255文字を超える場合、バリデーションエラーになることを確認する。
     */
    public function test_registration_rejects_email_exceeding_max_length(): void
    {
        $newUser = $this->validRegistrationData();
        $newUser['email'] = str_repeat('a', 244) . '@example.com';

        $response = $this->post('/register', $newUser);

        $response->assertSessionHasErrors([
            'email' => 'メールアドレスは255文字以内で入力してください。',
        ]);
        $this->assertDatabaseCount('users', 0);
        $this->assertGuest();
    }

    /**
     * 登録済みのメールアドレスを使用した場合、バリデーションエラーになることを確認する。
     */
    public function test_registration_rejects_duplicate_email(): void
    {
        $newUser = $this->validRegistrationData();
        User::factory()->create(['email' => $newUser['email']]);

        $response = $this->post('/register', $newUser);

        $response->assertSessionHasErrors(['email']);
        $this->assertDatabaseCount('users', 1);
        $this->assertGuest();
    }

    /**
     * ログイン済みユーザーが会員登録画面にアクセスするとリダイレクトされることを確認する。
     */
    public function test_authenticated_user_is_redirected_from_registration_page(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get('/register');

        $response->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
    }

    /**
     * 正常な会員登録データを取得する。
     *
     * @return array<string, string>
     */
    private function validRegistrationData(): array
    {
        return [
            'name' => 'test',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ];
    }
}
