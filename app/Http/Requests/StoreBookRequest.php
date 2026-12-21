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
        return array_merge($this->bookRules(), [
            'isbn' => ['required', 'string', 'digits:13', 'unique:books,isbn'],
            'genres' => ['required', 'array', 'min:1'],
            'genres.*' => ['required', 'integer', 'distinct', 'exists:genres,id'],
        ]);
    }

    /**
     * 書籍登録時のバリデーションエラーメッセージを取得する。
     *
     * @return array バリデーションエラーメッセージ
     */
    public function messages(): array
    {
        return array_merge($this->bookMessages(), [
            'isbn.required' => 'ISBNは必須です。',
            'isbn.string' => 'ISBNは文字列で入力してください。',
            'isbn.digits' => 'ISBNは:digits桁で入力してください。',
            'isbn.unique' => 'そのISBNは既に使用されています。',
            'genres.required' => 'ジャンルは1つ以上選択してください。',
            'genres.array' => 'ジャンルの選択内容が不正です。',
            'genres.min' => 'ジャンルは:minつ以上選択してください。',
            'genres.*.required' => 'ジャンルの選択内容が不正です。',
            'genres.*.integer' => 'ジャンルの選択内容が不正です。',
            'genres.*.distinct' => '同じジャンルを複数選択することはできません。',
            'genres.*.exists' => '選択されたジャンルは存在しません。',
        ]);
    }
}
