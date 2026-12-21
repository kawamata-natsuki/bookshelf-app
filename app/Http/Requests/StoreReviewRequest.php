<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\HasReviewValidation;
use Illuminate\Foundation\Http\FormRequest;

class StoreReviewRequest extends FormRequest
{
    use HasReviewValidation;

    /**
     * レビュー投稿リクエストを許可する。
     * 認証はルートのauthミドルウェアで制御する。
     *
     * @return bool リクエストの許可判定
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * レビュー投稿時のバリデーションルールを取得する。
     *
     * @return array バリデーションルール
     */
    public function rules(): array
    {
        return $this->reviewRules();
    }

    /**
     * レビュー投稿時のバリデーションエラーメッセージを取得する。
     *
     * @return array バリデーションエラーメッセージ
     */
    public function messages(): array
    {
        return $this->reviewMessages();
    }
}
