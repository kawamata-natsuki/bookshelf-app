<?php

namespace App\Http\Requests\Api\V1;

use App\Http\Requests\Concerns\HasBookValidation;
use Illuminate\Foundation\Http\FormRequest;

class UpdateBookRequest extends FormRequest
{
    use HasBookValidation;

    /**
     * 書籍更新リクエストを許可する。
     *
     * @return bool リクエストの許可判定
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * 書籍更新時のバリデーションルールを取得する。
     *
     * @return array バリデーションルール
     */
    public function rules(): array
    {
        // TODO: ヒアリング回答後、user_idのバリデーション要否を確定する。
        return $this->bookRules('genre_ids', $this->route('book'));
    }

    /**
     * 書籍更新時のバリデーションエラーメッセージを取得する。
     *
     * @return array バリデーションエラーメッセージ
     */
    public function messages(): array
    {
        return $this->bookMessages('genre_ids');
    }
}
