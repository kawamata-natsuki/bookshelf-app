<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\HasBookValidation;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
{
    use HasBookValidation;

    /**
     * 書籍登録リクエストを許可する。
     * 認証はルートのauthミドルウェアで制御する。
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
        return $this->bookRules('genres');
    }

    /**
     * 書籍登録時のバリデーションエラーメッセージを取得する。
     *
     * @return array バリデーションエラーメッセージ
     */
    public function messages(): array
    {
        return $this->bookMessages('genres');
    }
}
