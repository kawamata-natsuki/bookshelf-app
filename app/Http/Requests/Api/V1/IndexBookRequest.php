<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class IndexBookRequest extends FormRequest
{
    /**
     * 検索リクエストを許可する。
     *
     * @return bool リクエストの許可判定
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * 検索時のバリデーションルールを取得する。
     *
     * @return array バリデーションルール
     */
    public function rules(): array
    {
        return [
            'keyword' => ['nullable', 'string', 'max:255'],
            'genre' => ['nullable', 'integer', 'exists:genres,id'],
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'between:1,100'],
        ];
    }

    /**
     * 検索時のバリデーションエラーメッセージを取得する。
     *
     * @return array バリデーションエラーメッセージ
     */
    public function messages(): array
    {
        return [
            'keyword.string' => 'キーワードは文字列で入力してください。',
            'keyword.max' => 'キーワードは:max文字以内で入力してください。',
            'genre.integer' => 'ジャンルの選択内容が不正です。',
            'genre.exists' => '選択されたジャンルは存在しません。',
            'page.integer' => 'ページは整数で入力してください。',
            'page.min' => 'ページは:min以上の整数で入力してください。',
            'per_page.integer' => 'ページあたりの件数は整数で入力してください。',
            'per_page.between' => 'ページあたりの件数は:min〜:maxで入力してください。',
        ];
    }
}
