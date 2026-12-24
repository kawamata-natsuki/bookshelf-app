<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\HasBookValidation;
use Illuminate\Foundation\Http\FormRequest;

class UpdateBookRequest extends FormRequest
{
    use HasBookValidation;

    /**
     * 書籍の登録者本人に更新を許可する。
     *
     * @return bool 更新権限の有無
     */
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('book'));
    }

    /**
     * 書籍更新時のバリデーションルールを取得する。
     *
     * @return array バリデーションルール
     */
    public function rules(): array
    {
        return $this->bookRules('genres', $this->route('book'));
    }

    /**
     * 書籍更新時のバリデーションエラーメッセージを取得する。
     *
     * @return array バリデーションエラーメッセージ
     */
    public function messages(): array
    {
        return $this->bookMessages('genres');
    }
}
