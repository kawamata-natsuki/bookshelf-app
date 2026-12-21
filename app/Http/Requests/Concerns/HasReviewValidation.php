<?php

namespace App\Http\Requests\Concerns;

trait HasReviewValidation
{
    /**
     * レビューの共通バリデーションルールを取得する。
     *
     * @return array 共通バリデーションルール
     */
    protected function reviewRules(): array
    {
        return [
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'string', 'max:1000'],
        ];
    }

    /**
     * レビューの共通バリデーションメッセージを取得する。
     *
     * @return array 共通バリデーションメッセージ
     */
    protected function reviewMessages(): array
    {
        return [
            'rating.required' => '評価は必須です。',
            'rating.integer' => '評価は1〜5の整数で入力してください。',
            'rating.between' => '評価は:min〜:maxの整数で入力してください。',
            'comment.required' => 'コメントは必須です。',
            'comment.string' => 'コメントは文字列で入力してください。',
            'comment.max' => 'コメントは:max文字以内で入力してください。',
        ];
    }
}
