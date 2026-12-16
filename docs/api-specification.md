# BookShelf API仕様書

## 1. 概要

## 2. 共通仕様
### 2.1 基本情報
| 項目 | 内容 |
| --- | --- |
| ベースURL | http://localhost/api/v1 |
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
```json
{
    "message": "タイトルと著者は必須です。",
    "errors": {
        "title": [
            "タイトルは必須です。"
        ],
        "author": [
            "著者は必須です。"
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
```json
{
    "message": "サーバー内部でエラーが発生しました。"
}
```
- 詳細なエラー情報はレスポンスに含めない。
- エラーの詳細はサーバー側のログに記録する。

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
| keyword | string | × | "" | 検索キーワード |
| genre | integer | × | null | ジャンルID |
| page | integer | × | 1 | ページ番号 |

#### バリデーションルール
| パラメータ名 | バリデーションルール |
| --- | --- |
| keyword | nullable, string, max:255 |
| genre | nullable, integer, exists:genres,id |
| page | sometimes, integer, min:1 |

#### 検索・取得仕様

| 項目 | 内容 |
| --- | --- |
| キーワード検索対象 | title, author |
| キーワード検索方法 | 部分一致（OR条件） |
| ジャンル絞り込み | 指定されたジャンルに紐づく書籍を取得する |
| キーワードとジャンルの同時指定 | AND条件 |
| 1ページあたりの取得件数 | 10件 |
| デフォルトの並び順 | created_atの降順 |
| 検索結果が0件の場合 | HTTP 200を返し、dataを空配列とする |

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
            "avg_rating": 4.5,
            "review_count": 2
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
            "avg_rating": null,
            "review_count": 0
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
                "label": "&laquo; Previous",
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
                "label": "Next &raquo;",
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
| data[].avg_rating | number / null | 平均評価（レビューがない場合はnull） |
| data[].review_count | integer | レビュー件数（0以上） |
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

#### リクエスト

#### リクエストパラメータ

#### バリデーションルール

#### レスポンス

#### HTTPステータスコード

### AP03: 書籍登録API
#### 概要

#### リクエスト

#### リクエストパラメータ

#### バリデーションルール

#### レスポンス

#### HTTPステータスコード

### AP04: 書籍更新API
#### 概要

#### リクエスト

#### リクエストパラメータ

#### バリデーションルール

#### レスポンス

#### HTTPステータスコード

### AP05: 書籍削除API
#### 概要

#### リクエスト

#### リクエストパラメータ

#### バリデーションルール

#### レスポンス

#### HTTPステータスコード