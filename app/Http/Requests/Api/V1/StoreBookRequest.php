<?php

namespace App\Http\Requests\Api\V1;

use App\Http\Requests\Concerns\HasBookValidation;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
{
    use HasBookValidation;

    /**
     * 書籍登録リクエストを許可する。
     *
     * @return bool リクエストの許可判定
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * 書籍登録時のバリデーションルールを取得する。
     *
     * @return array バリデーションルール
     */
    public function rules(): array
    {
        return array_merge($this->bookRules('genre_ids'), [
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ]);
    }

    /**
     * 書籍登録時のバリデーションエラーメッセージを取得する。
     *
     * @return array バリデーションエラーメッセージ
     */
    public function messages(): array
    {
        return array_merge($this->bookMessages('genre_ids'), [
            'user_id.required' => 'ユーザーIDは必須です。',
            'user_id.integer' => 'ユーザーIDは整数で指定してください。',
            'user_id.exists' => '指定されたユーザーIDは無効です。',
        ]);
    }
}
