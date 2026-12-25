# BookShelf API仕様書

## 1. 概要
書籍レビューアプリ「BookShelf」が提供する書籍管理APIの仕様を定義する。
書籍の一覧取得、詳細取得、新規登録、更新、削除を行うためのREST APIを提供する。

## 2. 共通仕様
### 2.1 基本情報
| 項目 | 内容 |
| --- | --- |
| ベースURL | http://localhost |
| APIバージョン | v1 |
| データ形式 | JSON |
| 認証方式 | 認証不要（基本要件） |

### 2.2 HTTPヘッダー
| ヘッダー | 設定値 |
| --- | --- |
| Accept | application/json（全リクエスト） |
| Content-Type | application/json（POST・PUT） |

### 2.3 HTTPステータスコード
| コード | 名称 | 使用場面 |
| --- | --- | --- |
| 200 | OK | 取得・更新成功 |
| 201 | Created | 新規登録成功 |
| 204 | No Content | 削除成功（レスポンスボディなし） |
| 404 | Not Found | 対象リソースが存在しない |
| 422 | Unprocessable Content | バリデーションエラー |
| 500 | Internal Server Error | サーバー内部エラー |

### 2.4 共通エラーレスポンス
#### 422 バリデーションエラー
- バリデーションエラーメッセージは日本語で統一する。
- messageキーには共通メッセージ「入力内容に誤りがあります。」を格納する。
- バリデーションエラーの詳細はerrorsキーに項目ごとに格納する。
```json
{
    "message": "入力内容に誤りがあります。",
    "errors": {
        "title": [
            "タイトルは必須です。"
        ],
        "author": [
            "著者名は必須です。"
        ]
    }
}
```
#### 404 Not Found
```json
{
    "message": "指定された書籍が見つかりません。"
}
```
#### 500 Internal Server Error
- 詳細なエラー情報はレスポンスに含めない。
- エラーの詳細はサーバー側のログに記録する。
```json
{
    "message": "サーバー内部でエラーが発生しました。"
}
```

### 2.5 レスポンス形式
- 書籍データのレスポンスはLaravelのAPI Resourceを使用して整形する。
- 書籍データはdataキーに格納する。
- ページネーションを伴うレスポンスにはlinks、metaを含める。
- HTTP 204の場合はレスポンスボディを返さない。

<!-- TODO: 応用機能実装後に修正する -->
### 2.6 認証・認可

#### 基本要件
- 全APIにおいて認証・認可は行わない。
- 書籍登録・更新時はリクエストボディにuser_idを必須項目として含める。
- 書籍登録・更新時は、指定されたuser_idを書籍登録者として設定する。
- 書籍更新時は書籍登録者の変更を許可する。

#### 応用要件（実装予定）
- 書籍一覧取得・詳細取得は認証不要とする。
- 書籍登録・更新・削除にはLaravel Sanctumによる認証を必須とする。
- 書籍登録時は認証ユーザーのIDを書籍登録者として設定し、リクエストボディにuser_idを含める必要はない。
- 書籍更新・削除時はBookPolicyによる認可を行い、書籍登録者本人のみ操作可能とする。
- 認証必須のAPIに未認証でアクセスした場合はHTTP 401を返す。
- 操作権限がない場合はHTTP 403を返す。

## 3. エンドポイント一覧
| API番号 | HTTPメソッド | URI | 概要 | 認証 |
| --- | --- | --- | --- | --- |
| AP01 | GET | /api/v1/books | 書籍一覧を取得する | 不要 |
| AP02 | GET | /api/v1/books/{book} | 書籍詳細を取得する | 不要 |
| AP03 | POST | /api/v1/books | 書籍を新規登録する | 不要 |
| AP04 | PUT | /api/v1/books/{book} | 書籍を更新する | 不要 |
| AP05 | DELETE | /api/v1/books/{book} | 書籍を削除する | 不要 |

## 4. API詳細仕様

### AP01: 書籍一覧API
#### 概要
書籍一覧を取得するAPIエンドポイント。

#### リクエスト
GET /api/v1/books

#### リクエストパラメータ（クエリパラメータ）
| パラメータ名 | データ型 | 必須 | デフォルト値 | 説明 |
| --- | --- | --- | --- | --- |
| keyword | string | × | null | 検索キーワード |
| genre | integer | × | null | ジャンルID |
| page | integer | × | 1 | ページ番号 |
| per_page | integer | × | 10 | 1ページあたりの取得件数 |

#### バリデーションルール
| パラメータ名 | バリデーションルール |
| --- | --- |
| keyword | nullable, string, max:255 |
| genre | nullable, integer, exists:genres,id |
| page | sometimes, integer, min:1 |
| per_page | sometimes, integer, between:1,100 |

#### 検索・取得仕様

| 項目 | 内容 |
| --- | --- |
| キーワード検索対象 | title, author |
| キーワード検索方法 | 部分一致（OR条件） |
| ジャンル絞り込み | 指定されたジャンルに紐づく書籍を取得する |
| キーワードとジャンルの同時指定 | AND条件 |
| 1ページあたりの取得件数 | デフォルト10件。1〜100件の範囲で指定可能とする |
| デフォルトの並び順 | created_atの降順。同値の場合はidの降順 |
| 検索結果が0件の場合 | HTTP 200を返し、dataを空配列とする |
| 最終ページを超えるページ番号が指定された場合 | HTTP 200を返し、dataを空配列とする |
| 平均評価 | 小数点以下第3位を四捨五入し、小数点以下第2位までの数値を返す |
| レビューが存在しない場合 | reviews_avg_ratingをnull、reviews_countを0とする |

#### レスポンス
成功時（HTTP 200）のレスポンス例

- リクエスト：GET /api/v1/books?page=2
- 書籍総件数：12件
- 1ページあたりの取得件数：10件
- 現在のページ：2ページ目
```json
{
    "data": [
        {
            "id": 1,
            "title": "Laravel入門",
            "author": "山田太郎",
            "isbn": "9781234567897",
            "published_date": "2026-08-17",
            "description": null,
            "image_url": null,
            "genres": [
                {
                    "id": 1,
                    "name": "プログラミング"
                },
                {
                    "id": 2,
                    "name": "技術書"
                }
            ],
            "reviews_avg_rating": 4,
            "reviews_count": 2
        },
        {
            "id": 2,
            "title": "PHP入門",
            "author": "佐藤花子",
            "isbn": "9781234567804",
            "published_date": "2026-07-01",
            "description": null,
            "image_url": null,
            "genres": [
                {
                    "id": 1,
                    "name": "プログラミング"
                }
            ],
            "reviews_avg_rating": null,
            "reviews_count": 0
        }
    ],
    "links": {
        "first": "http://localhost/api/v1/books?page=1",
        "last": "http://localhost/api/v1/books?page=2",
        "prev": "http://localhost/api/v1/books?page=1",
        "next": null
    },
    "meta": {
        "current_page": 2,
        "from": 11,
        "last_page": 2,
        "links": [
            {
                "url": "http://localhost/api/v1/books?page=1",
                "label": "前へ",
                "active": false
            },
            {
                "url": "http://localhost/api/v1/books?page=1",
                "label": "1",
                "active": false
            },
            {
                "url": "http://localhost/api/v1/books?page=2",
                "label": "2",
                "active": true
            },
            {
                "url": null,
                "label": "次へ",
                "active": false
            }
        ],
        "path": "http://localhost/api/v1/books",
        "per_page": 10,
        "to": 12,
        "total": 12
    }
}
```
- ページネーション情報（links、meta）はLaravelのAPI Resourceの標準形式を採用する。
- 検索・絞り込み条件はページネーションリンクに引き継ぐ。

#### レスポンス項目定義

| 項目名 | データ型 | 説明 |
| --- | --- | --- |
| data | array | 書籍一覧 |
| data[].id | integer | 書籍ID |
| data[].title | string | タイトル |
| data[].author | string | 著者 |
| data[].isbn | string | ISBN（13桁） |
| data[].published_date | string | 出版日（YYYY-MM-DD） |
| data[].description | string / null | 書籍の説明 |
| data[].image_url | string / null | 書籍画像URL |
| data[].genres | array | ジャンル一覧 |
| data[].genres[].id | integer | ジャンルID |
| data[].genres[].name | string | ジャンル名 |
| data[].reviews_avg_rating | number / null | 平均評価（レビューがない場合はnull） |
| data[].reviews_count | integer | レビュー件数（0以上） |
| links | object | ページネーションリンク |
| meta | object | ページネーション情報 |

#### HTTPステータスコード
| コード | 説明 |
| --- | --- |
| 200 | 書籍一覧の取得成功（検索結果0件の場合を含む） |
| 422 | リクエストパラメータのバリデーションエラー |
| 500 | サーバー内部エラー |

### AP02: 書籍詳細API
#### 概要
指定IDの書籍詳細を取得するAPIエンドポイント。

#### リクエスト
GET /api/v1/books/{book}

#### リクエストパラメータ（パスパラメータ）
| パラメータ名 | データ型 | 必須 | デフォルト値 | 説明 |
| --- | --- | --- | --- | --- |
| book | integer | ○ | - | 書籍ID |

#### バリデーションルール
なし（書籍IDの確認はルーティングおよびルートモデルバインディングで行う）。

#### 取得仕様
| 項目 | 内容 |
| --- | --- |
| 書籍IDの形式 | 数字のみ許容する |
| 書籍の存在確認 | ルートモデルバインディングを使用する |
| 書籍IDが不正な場合 | HTTP 404を返す |
| 指定された書籍が存在しない場合 | HTTP 404を返す |
| 平均評価 | 小数点以下第3位を四捨五入し、小数点以下第2位までの数値を返す |
| レビューが存在しない場合 | reviews_avg_ratingをnull、reviews_countを0、reviewsを空配列とする |
| レビューの並び順 | created_atの降順。同値の場合はidの降順 |
| レビューの取得件数 | 対象書籍に紐づく全件を取得する |
| レビュー投稿者名 | reviews.user_idに紐づくusers.nameを取得する |

#### レスポンス
成功時（HTTP 200）のレスポンス例

- リクエスト：GET /api/v1/books/1
```json
{
    "data": {
        "id": 1,
        "title": "Laravel入門",
        "author": "山田太郎",
        "isbn": "9781234567897",
        "published_date": "2026-08-17",
        "description": null,
        "image_url": null,
        "genres": [
            {
                "id": 1,
                "name": "プログラミング"
            },
            {
                "id": 2,
                "name": "技術書"
            }
        ],
        "reviews_avg_rating": 4,
        "reviews_count": 2,
        "reviews": [
            {
                "id": 1,
                "user_name": "reader7",
                "user_id": 7,
                "rating": 5,
                "comment": "とてもわかりやすかったです",
                "created_at": "2026-12-11T14:30:00+09:00",
                "updated_at": "2026-12-11T14:30:00+09:00"
            },
            {
                "id": 2,
                "user_name": "reader5",
                "user_id": 5,
                "rating": 3,
                "comment": "入門にしてはまあまあ",
                "created_at": "2026-12-08T14:30:00+09:00",
                "updated_at": "2026-12-08T14:30:00+09:00"
            }
        ]
    }
}
```

#### レスポンス項目定義

| 項目名 | データ型 | 説明 |
| --- | --- | --- |
| data | object | 書籍詳細 |
| data.id | integer | 書籍ID |
| data.title | string | タイトル |
| data.author | string | 著者 |
| data.isbn | string | ISBN（13桁） |
| data.published_date | string | 出版日（YYYY-MM-DD） |
| data.description | string / null | 書籍の説明 |
| data.image_url | string / null | 書籍画像URL |
| data.genres | array | ジャンル一覧 |
| data.genres[].id | integer | ジャンルID |
| data.genres[].name | string | ジャンル名 |
| data.reviews_avg_rating | number / null | 平均評価（レビューがない場合はnull） |
| data.reviews_count | integer | レビュー件数（0以上） |
| data.reviews | array | レビュー一覧（レビューがない場合は空配列） |
| data.reviews[].id | integer | レビューID |
| data.reviews[].user_name | string | 投稿者名 |
| data.reviews[].user_id | integer | 投稿者ID |
| data.reviews[].rating | integer | 評価（1〜5） |
| data.reviews[].comment | string | コメント |
| data.reviews[].created_at | string / null | 投稿日時（ISO 8601形式） |
| data.reviews[].updated_at | string / null | 更新日時（ISO 8601形式） |

#### HTTPステータスコード
| コード | 説明 |
| --- | --- |
| 200 | 書籍詳細の取得成功 |
| 404 | 書籍IDの形式が不正、または指定された書籍が存在しない場合 |
| 500 | サーバー内部エラー |

### AP03: 書籍登録API
#### 概要
書籍を新規登録するAPIエンドポイント。

#### リクエスト
POST /api/v1/books

#### リクエストパラメータ（リクエストボディ）
| パラメータ名 | データ型 | 必須 | デフォルト値 | 説明 |
| --- | --- | --- | --- | --- |
| title | string | ○ | - | タイトル |
| author | string | ○ | - | 著者 |
| isbn | string | ○ | - | ISBN(13桁) |
| published_date | string | ○ | - | 出版日（YYYY-MM-DD） |
| description | string / null | × | null | 説明 |
| image_url | string / null | × | null | 画像URL |
| user_id | integer | ○ | - | 書籍登録者のユーザーID |
| genre_ids | array | ○ | - | ジャンルIDの配列 |
| genre_ids[] | integer | ○ | - | ジャンルID |

#### リクエストボディ例
```json
{
    "title": "Laravel入門",
    "author": "山田太郎",
    "isbn": "9781234567897",
    "published_date": "2026-08-17",
    "description": null,
    "image_url": null,
    "user_id": 1,
    "genre_ids": [1, 2]
}
```

#### バリデーションルール
| パラメータ名 | バリデーションルール |
| --- | --- |
| title | required, string, max:255 |
| author | required, string, max:255 |
| isbn | required, string, digits:13, unique:books,isbn |
| published_date | required, date_format:Y-m-d |
| description | nullable, string, max:2000 |
| image_url | nullable, string, url, max:255 |
| user_id | required, integer, exists:users,id |
| genre_ids | required, array, min:1 |
| genre_ids.* | required, integer, distinct, exists:genres,id |

#### 登録仕様
| 項目 | 内容 |
| --- | --- |
| 書籍情報の登録 | リクエストボディで受け取った書籍情報をbooksテーブルに登録する |
| 書籍登録者の指定 | リクエストボディで指定されたuser_idをbooksテーブルのuser_idに登録する |
| ジャンルの紐づけ | 登録した書籍のIDとgenre_idsで指定された各ジャンルIDをbook_genreテーブルに登録する |
| 任意項目が未指定の場合 | descriptionおよびimage_urlは、それぞれ未指定の場合にNULLを登録する |
| トランザクション制御 | 書籍情報の登録とジャンルの紐づけを同一トランザクション内で実行する |
| 登録処理に失敗した場合 | トランザクションをロールバックし、登録処理による変更をすべて取り消す |

#### レスポンス
新規登録成功時（HTTP 201）のレスポンス例

```json
{
    "data": {
        "id": 1,
        "title": "Laravel入門",
        "author": "山田太郎",
        "isbn": "9781234567897",
        "published_date": "2026-08-17",
        "description": null,
        "image_url": null,
        "user_id": 1,
        "genres": [
            {
                "id": 1,
                "name": "プログラミング"
            },
            {
                "id": 2,
                "name": "技術書"
            }
        ]
    }
}
```

#### レスポンス項目定義
| 項目名 | データ型 | 説明 |
| --- | --- | --- |
| data | object | 新規登録された書籍情報 |
| data.id | integer | 書籍ID |
| data.title | string | タイトル |
| data.author | string | 著者 |
| data.isbn | string | ISBN（13桁） |
| data.published_date | string | 出版日（YYYY-MM-DD） |
| data.description | string / null | 書籍の説明 |
| data.image_url | string / null | 書籍画像URL |
| data.user_id | integer | 書籍登録者のユーザーID |
| data.genres | array | ジャンル一覧 |
| data.genres[].id | integer | ジャンルID |
| data.genres[].name | string | ジャンル名 |

#### HTTPステータスコード
| コード | 説明 |
| --- | --- |
| 201 | 書籍の新規登録成功 |
| 422 | リクエストボディのバリデーションエラー |
| 500 | サーバー内部エラー |

### AP04: 書籍更新API
#### 概要
指定IDの書籍を更新するAPIエンドポイント。

#### リクエスト
PUT /api/v1/books/{book}

#### リクエストパラメータ（パスパラメータ）
| パラメータ名 | データ型 | 必須 | デフォルト値 | 説明 |
| --- | --- | --- | --- | --- |
| book | integer | ○ | - | 書籍ID |

#### リクエストパラメータ（リクエストボディ）
| パラメータ名 | データ型 | 必須 | デフォルト値 | 説明 |
| --- | --- | --- | --- | --- |
| title | string | ○ | - | タイトル |
| author | string | ○ | - | 著者 |
| isbn | string | ○ | - | ISBN(13桁) |
| published_date | string | ○ | - | 出版日（YYYY-MM-DD） |
| description | string / null | × | null | 説明 |
| image_url | string / null | × | null | 画像URL |
| user_id | integer | ○ | - | 更新後の書籍登録者のユーザーID |
| genre_ids | array | ○ | - | ジャンルIDの配列 |
| genre_ids[] | integer | ○ | - | ジャンルID |

#### リクエストボディ例
```json
{
    "title": "Laravel入門 改訂版",
    "author": "山田太郎",
    "isbn": "9781234567897",
    "published_date": "2026-08-17",
    "description": "初心者向けのLaravel解説書",
    "image_url": null,
    "user_id": 1,
    "genre_ids": [2, 3]
}
```

#### バリデーションルール
| パラメータ名 | バリデーションルール |
| --- | --- |
| title | required, string, max:255 |
| author | required, string, max:255 |
| isbn | required, string, digits:13, unique:books,isbn（更新対象の書籍を除外） |
| published_date | required, date_format:Y-m-d |
| description | nullable, string, max:2000 |
| image_url | nullable, string, url, max:255 |
| user_id | required, integer, exists:users,id |
| genre_ids | required, array, min:1 |
| genre_ids.* | required, integer, distinct, exists:genres,id |

#### 更新仕様
| 項目 | 内容 |
| --- | --- |
| 更新対象の書籍 | パスパラメータで指定された書籍IDをもとに、ルートモデルバインディングを使用して取得する。対象の書籍が存在しない場合はHTTP 404を返す |
| 書籍情報の更新 | リクエストボディで受け取った書籍情報をもとに、booksテーブルの対象レコードを更新する |
| 書籍登録者の変更 | 指定されたユーザーIDで登録者を更新する |
| ジャンルの紐づけ | genre_idsで指定されたジャンルIDの一覧と一致するように、book_genreテーブルの対象書籍の紐づけを同期する |
| 任意項目が未指定の場合 | descriptionおよびimage_urlは、それぞれ未指定の場合にNULLに更新する |
| トランザクション制御 | 書籍情報の更新、書籍登録者の変更、ジャンルの紐づけの同期を同一トランザクション内で実行する |
| 更新処理に失敗した場合 | トランザクションをロールバックし、更新処理による変更をすべて取り消す |

#### レスポンス
成功時（HTTP 200）のレスポンス例

- リクエスト：PUT /api/v1/books/1
```json
{
    "data": {
        "id": 1,
        "title": "Laravel入門 改訂版",
        "author": "山田太郎",
        "isbn": "9781234567897",
        "published_date": "2026-08-17",
        "description": "初心者向けのLaravel解説書",
        "image_url": null,
        "genres": [
            {
                "id": 2,
                "name": "技術書"
            },
            {
                "id": 3,
                "name": "Web開発"
            }
        ]
    }
}
```

#### レスポンス項目定義
| 項目名 | データ型 | 説明 |
| --- | --- | --- |
| data | object | 更新された書籍情報 |
| data.id | integer | 書籍ID |
| data.title | string | タイトル |
| data.author | string | 著者 |
| data.isbn | string | ISBN（13桁） |
| data.published_date | string | 出版日（YYYY-MM-DD） |
| data.description | string / null | 書籍の説明 |
| data.image_url | string / null | 書籍画像URL |
| data.genres | array | ジャンル一覧 |
| data.genres[].id | integer | ジャンルID |
| data.genres[].name | string | ジャンル名 |

#### HTTPステータスコード
| コード | 説明 |
| --- | --- |
| 200 | 書籍の更新成功 |
| 404 | 書籍IDの形式が不正、または指定された書籍が存在しない場合 |
| 422 | リクエストボディのバリデーションエラー |
| 500 | サーバー内部エラー |

### AP05: 書籍削除API
#### 概要
指定IDの書籍を削除するAPIエンドポイント。

#### リクエスト
DELETE /api/v1/books/{book}

#### リクエストパラメータ（パスパラメータ）
| パラメータ名 | データ型 | 必須 | デフォルト値 | 説明 |
| --- | --- | --- | --- | --- |
| book | integer | ○ | - | 書籍ID |

#### バリデーションルール
なし（書籍IDの確認はルーティングおよびルートモデルバインディングで行う）。

#### 削除仕様
| 項目 | 内容 |
| --- | --- |
| 削除対象の書籍 | パスパラメータで指定された書籍IDをもとに、ルートモデルバインディングを使用して取得する。対象の書籍が存在しない場合はHTTP 404を返す |
| 書籍の削除方法 | booksテーブルの対象レコードを物理削除する |
| レビューの削除 | 対象書籍に紐づくreviewsテーブルのレコードを削除する |
| レビューのいいねの削除 | 削除対象のレビューに紐づくreview_likesテーブルのレコードを削除する |
| お気に入りの削除 | 対象書籍に紐づくfavoritesテーブルのレコードを削除する |
| ジャンルの紐づけの削除 | 対象書籍に紐づくbook_genreテーブルのレコードを削除する |
| ジャンル情報の保持 | genresテーブルのレコードは削除しない |
| 関連データの削除方法 | 外部キー制約のON DELETE CASCADEを利用し、書籍の削除に伴い関連データを自動的に削除する |

#### レスポンス
削除成功時はHTTP 204（No Content）を返す。
レスポンスボディは返さない

#### HTTPステータスコード
| コード | 説明 |
| --- | --- |
| 204 | 書籍の削除成功（レスポンスボディなし） |
| 404 | 書籍IDの形式が不正、または指定された書籍が存在しない場合 |
| 500 | サーバー内部エラー |
