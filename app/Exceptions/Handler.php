<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * バリデーションエラー時にセッションへ一時保存しない入力項目。
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * アプリケーションの例外処理に関するコールバックを登録する。
     * APIの404・422エラー時に、日本語のJSONレスポンスを返す。
     */
    public function register(): void
    {
        $this->renderable(function (NotFoundHttpException $e, Request $request) {
            if ($request->is('api/v1/books/*')) {
                return response()->json([
                    'message' => '指定された書籍が見つかりません。',
                ], 404);
            }
        });

        $this->renderable(function (ValidationException $e, Request $request) {
            if ($request->is('api/v1/*')) {
                return response()->json([
                    'message' => '入力内容に誤りがあります。',
                    'errors' => $e->errors(),
                ], 422);
            }
        });
    }

    /**
     * 例外をHTTPレスポンスに変換する。
     * API v1で500エラーが発生した場合は、内部情報を含まないJSONを返す。
     *
     * @param  Request  $request  現在のHTTPリクエスト
     * @param  Throwable  $e  発生した例外
     * @return Response HTTPレスポンス
     */
    public function render($request, Throwable $e): Response
    {
        $response = parent::render($request, $e);

        if ($request->is('api/v1/*') && $response->getStatusCode() === 500) {
            return response()->json([
                'message' => 'サーバー内部でエラーが発生しました。',
            ], 500);
        }

        return $response;
    }
}
