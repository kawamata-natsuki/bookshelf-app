<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\HasGenreValidation;
use Illuminate\Foundation\Http\FormRequest;

class UpdateGenreRequest extends FormRequest
{
    use HasGenreValidation;

    /**
     * ジャンル更新リクエストを許可する。
     * 認証はルートのauthミドルウェアで制御する。
     *
     * @return bool リクエストの許可判定
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * ジャンル更新時のバリデーションルールを取得する。
     *
     * @return array バリデーションルール
     */
    public function rules(): array
    {
        return $this->genreRules($this->route('genre'));
    }

    /**
     * ジャンル更新時のバリデーションエラーメッセージを取得する。
     *
     * @return array バリデーションエラーメッセージ
     */
    public function messages(): array
    {
        return $this->genreMessages();
    }
}
