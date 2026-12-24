<?php

namespace App\Http\Requests\Concerns;

use App\Models\Book;
use Illuminate\Validation\Rule;

trait HasBookValidation
{
    /**
     * 書籍の共通バリデーションルールを取得する。
     *
     * @param  string  $genreField  ジャンルの入力フィールド名
     * @param  Book|null  $book  更新対象の書籍（登録時はnull）
     * @return array 共通バリデーションルール
     */
    protected function bookRules(string $genreField, ?Book $book = null): array
    {
        $isbnUniqueRule = Rule::unique('books', 'isbn');

        if ($book !== null) {
            $isbnUniqueRule->ignore($book);
        }

        return [
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'isbn' => [
                'required',
                'string',
                'digits:13',
                $isbnUniqueRule,
            ],
            'published_date' => ['required', 'date_format:Y-m-d'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image_url' => ['nullable', 'string', 'url', 'max:255'],
            $genreField => ['required', 'array', 'min:1'],
            "{$genreField}.*" => ['required', 'integer', 'distinct', 'exists:genres,id'],
        ];
    }

    /**
     * 書籍の共通バリデーションメッセージを取得する。
     *
     * @param  string  $genreField  ジャンルの入力フィールド名
     * @return array 共通バリデーションメッセージ
     */
    protected function bookMessages(string $genreField): array
    {
        return [
            'title.required' => 'タイトルは必須です。',
            'title.string' => 'タイトルは文字列で入力してください。',
            'title.max' => 'タイトルは:max文字以内で入力してください。',
            'author.required' => '著者名は必須です。',
            'author.string' => '著者名は文字列で入力してください。',
            'author.max' => '著者名は:max文字以内で入力してください。',
            'isbn.required' => 'ISBNは必須です。',
            'isbn.string' => 'ISBNは文字列で入力してください。',
            'isbn.digits' => 'ISBNは:digits桁で入力してください。',
            'isbn.unique' => 'そのISBNは既に使用されています。',
            'published_date.required' => '出版日は必須です。',
            'published_date.date_format' => '出版日は有効な日付形式で入力してください。',
            'description.string' => '説明は文字列で入力してください。',
            'description.max' => '説明は:max文字以内で入力してください。',
            'image_url.string' => '画像URLは文字列で入力してください。',
            'image_url.url' => '画像URLは有効なURL形式で入力してください。',
            'image_url.max' => '画像URLは:max文字以内で入力してください。',
            "{$genreField}.required" => 'ジャンルは1つ以上選択してください。',
            "{$genreField}.array" => 'ジャンルの選択内容が不正です。',
            "{$genreField}.min" => 'ジャンルは:minつ以上選択してください。',
            "{$genreField}.*.required" => 'ジャンルの選択内容が不正です。',
            "{$genreField}.*.integer" => 'ジャンルの選択内容が不正です。',
            "{$genreField}.*.distinct" => '同じジャンルを複数選択することはできません。',
            "{$genreField}.*.exists" => '選択されたジャンルは存在しません。',
        ];
    }
}
