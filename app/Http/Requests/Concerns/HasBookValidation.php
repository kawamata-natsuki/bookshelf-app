<?php

namespace App\Http\Requests\Concerns;

trait HasBookValidation
{
    /**
     * 書籍の共通バリデーションルールを取得する。
     *
     * @return array 共通バリデーションルール
     */
    protected function bookRules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'published_date' => ['required', 'date_format:Y-m-d'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image_url' => ['nullable', 'string', 'url', 'max:255'],
        ];
    }

    /**
     * 書籍の共通バリデーションメッセージを取得する。
     *
     * @return array 共通バリデーションメッセージ
     */
    protected function bookMessages(): array
    {
        return [
            'title.required' => 'タイトルは必須です。',
            'title.string' => 'タイトルは文字列で入力してください。',
            'title.max' => 'タイトルは:max文字以内で入力してください。',
            'author.required' => '著者名は必須です。',
            'author.string' => '著者名は文字列で入力してください。',
            'author.max' => '著者名は:max文字以内で入力してください。',
            'published_date.required' => '出版日は必須です。',
            'published_date.date_format' => '出版日は有効な日付形式で入力してください。',
            'description.string' => '説明は文字列で入力してください。',
            'description.max' => '説明は:max文字以内で入力してください。',
            'image_url.string' => '画像URLは文字列で入力してください。',
            'image_url.url' => '画像URLは有効なURL形式で入力してください。',
            'image_url.max' => '画像URLは:max文字以内で入力してください。',

        ];
    }
}
