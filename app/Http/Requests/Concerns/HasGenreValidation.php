<?php

namespace App\Http\Requests\Concerns;

use App\Models\Genre;
use Illuminate\Validation\Rule;

trait HasGenreValidation
{
    /**
     * ジャンルの共通バリデーションルールを取得する。
     *
     * @param  Genre|null  $genre  更新対象のジャンル（登録時はnull）
     * @return array 共通バリデーションルール
     */
    protected function genreRules(?Genre $genre = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('genres', 'name')->ignore($genre)],
        ];
    }

    /**
     * ジャンルの共通バリデーションメッセージを取得する。
     *
     * @return array 共通バリデーションメッセージ
     */
    protected function genreMessages(): array
    {
        return [
            'name.required' => 'ジャンル名は必須です。',
            'name.string' => 'ジャンル名は文字列で入力してください。',
            'name.max' => 'ジャンル名は:max文字以内で入力してください。',
            'name.unique' => 'そのジャンル名は既に使用されています。',
        ];
    }
}
