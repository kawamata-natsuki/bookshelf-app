<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    /**
     * 書籍のテストデータの初期値を定義する。
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->realText(20),
            'author' => fake()->name(),
            'isbn' => fake()->unique()->isbn13(),
            'published_date' => fake()->date('Y-m-d'),
            'description' => fake()->realText(100),
            'image_url' => fake()->url(),
            'user_id' => User::factory(),
        ];
    }
}
