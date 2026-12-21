<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\HasReviewValidation;
use Illuminate\Foundation\Http\FormRequest;

class UpdateReviewRequest extends FormRequest
{
    use HasReviewValidation;

    /**
     * レビューの投稿者本人に更新を許可する。
     *
     * @return bool 更新権限の有無
     */
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('review'));
    }

    /**
     * レビュー更新時のバリデーションルールを取得する。
     *
     * @return array バリデーションルール
     */
    public function rules(): array
    {
        return $this->reviewRules();
    }

    /**
     * レビュー更新時のバリデーションエラーメッセージを取得する。
     *
     * @return array バリデーションエラーメッセージ
     */
    public function messages(): array
    {
        return $this->reviewMessages();
    }
}
