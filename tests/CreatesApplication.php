<?php

namespace Tests;

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\DB;
use RuntimeException;

trait CreatesApplication
{
    /**
     * テスト用のLaravelアプリケーションを起動する。
     *
     * @return Application 起動したアプリケーション
     *
     * @throws RuntimeException テスト環境またはDB接続先が不正な場合
     */
    public function createApplication(): Application
    {
        $app = require __DIR__.'/../bootstrap/app.php';

        $app->make(Kernel::class)->bootstrap();

        if ($app->environment() !== 'testing') {
            throw new RuntimeException('テスト環境ではありません。');
        }

        if (config('database.default') !== 'mysql') {
            throw new RuntimeException('テスト用DBの接続方式が不正です。');
        }

        if (DB::connection()->getDatabaseName() !== 'testing') {
            throw new RuntimeException('テスト用データベースが指定されていません。');
        }

        if (DB::selectOne('SELECT DATABASE() AS database_name')->database_name !== 'testing') {
            throw new RuntimeException('テスト用データベースに接続されていません。');
        }

        return $app;
    }
}
