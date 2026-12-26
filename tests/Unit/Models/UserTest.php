<?php

namespace Tests\Unit\Models;

use App\Models\User;
use PHPUnit\Framework\TestCase;

class UserTest extends TestCase
{
    /**
     * Userモデルの配列変換時に機密情報が含まれないことを確認する。
     */
    public function test_sensitive_attributes_are_hidden_when_serialized(): void
    {
        $user = new User;

        $user->setRawAttributes([
            'name' => 'TEST',
            'password' => 'password',
            'remember_token' => 'test-remember-token',
        ]);
        $serializedUser = $user->toArray();

        $this->assertSame('TEST', $serializedUser['name']);
        $this->assertArrayNotHasKey('password', $serializedUser);
        $this->assertArrayNotHasKey('remember_token', $serializedUser);
    }
}
