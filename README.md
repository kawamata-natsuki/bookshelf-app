# BookShelf 書籍レビューアプリ

## 概要

## 使用技術

### バックエンド
- PHP 8.5.13
- Laravel 10.50.4
- MySQL 8.4.13

### フロントエンド
- Blade
- Tailwind CSS 3.4.19
- @tailwindcss/forms 0.5.11
- Alpine.js 3.17.5
- Vite 5.4.21

### 開発環境
- Docker 27.4.0
- Docker Compose 2.31.0
- Laravel Sail 1.70.0
- phpMyAdmin 5.2.2
- Node.js 24.22.3
- npm 12.2.3

### テスト・コード品質
- PHPUnit 10.5.67
- Laravel Pint 1.30.4

<!--
TODO: 応用機能実装後に使用技術を追記する
- Laravel Sanctum 3.3.3（APIトークン認証）
- Google Books API（ISBN検索）

TODO: 提出前の確認
- 各技術のバージョンを再確認する
- 実際に使用した技術のみ記載する
- 対応済みのTODOコメントを削除する
-->

## ER図
```mermaid
erDiagram
  users ||..o{ books:creates
  books ||--|{ book_genre:has
  genres ||--o{ book_genre:has
  users ||..o{ reviews:writes
  books ||..o{ reviews:has
  users ||--o{ review_likes:has
  reviews ||--o{ review_likes:has
  users ||--o{ favorites:has
  books ||--o{ favorites:has
  
  users {
    bigint id PK "UNSIGNED, NOT NULL, AUTO_INCREMENT"
    varchar(255) name "NOT NULL"
    varchar(255) email UK "NOT NULL"
    timestamp email_verified_at "NULL許容"
    varchar(255) password "NOT NULL"
    varchar(100) remember_token "NULL許容"
    timestamp created_at "NULL許容"
    timestamp updated_at "NULL許容"
  }
  books {
    bigint id PK "UNSIGNED, NOT NULL, AUTO_INCREMENT"
    varchar(255) title "NOT NULL"
    varchar(255) author "NOT NULL"
    char(13) isbn UK "NOT NULL"
    date published_date "NOT NULL"
    text description "NULL 許容"
    varchar(255) image_url "NULL 許容"
    bigint user_id FK "UNSIGNED, NOT NULL"
    timestamp created_at "NULL許容"
    timestamp updated_at "NULL許容"
  }
  genres {
    bigint id PK "UNSIGNED, NOT NULL, AUTO_INCREMENT"
    varchar(255) name UK "NOT NULL"
    timestamp created_at "NULL許容"
    timestamp updated_at "NULL許容"
  }
  book_genre {
    bigint book_id PK,FK "UNSIGNED, NOT NULL, ON DELETE CASCADE"
    bigint genre_id PK,FK "UNSIGNED, NOT NULL, ON DELETE RESTRICT"
  }
  %% TODO: レビューの重複投稿確認
  reviews {
    bigint id PK "UNSIGNED, NOT NULL, AUTO_INCREMENT"
    bigint user_id FK "UNSIGNED, NOT NULL, 複合UNIQUE(user_id, book_id)"
    bigint book_id FK "UNSIGNED, NOT NULL, ON DELETE CASCADE"
    tinyint rating "UNSIGNED, NOT NULL, CHECK (rating BETWEEN 1 AND 5)"
    text comment "NOT NULL"
    timestamp created_at "NULL許容"
    timestamp updated_at "NULL許容"
  }
  favorites {
    bigint user_id PK,FK "UNSIGNED, NOT NULL"
    bigint book_id PK,FK "UNSIGNED, NOT NULL, ON DELETE CASCADE"
    timestamp created_at "NULL許容"
    timestamp updated_at "NULL許容"
  }
  review_likes {
    bigint user_id PK,FK "UNSIGNED, NOT NULL"
    bigint review_id PK,FK "UNSIGNED, NOT NULL, ON DELETE CASCADE"
  }
  password_reset_tokens {
    varchar(255) email PK "NOT NULL"
    varchar(255) token "NOT NULL"
    timestamp created_at "NULL許容"
  }
  failed_jobs {
    bigint id PK "UNSIGNED, NOT NULL, AUTO_INCREMENT"
    varchar(255) uuid UK "NOT NULL"
    text connection "NOT NULL"
    text queue "NOT NULL"
    longtext payload "NOT NULL"
    longtext exception "NOT NULL"
    timestamp failed_at "NOT NULL, DEFAULT CURRENT_TIMESTAMP"
  }
  personal_access_tokens {
    bigint id PK "UNSIGNED, NOT NULL, AUTO_INCREMENT"
    varchar(255) tokenable_type "NOT NULL"
    bigint tokenable_id "UNSIGNED, NOT NULL"
    varchar(255) name "NOT NULL"
    varchar(64) token UK "NOT NULL"
    text abilities "NULL許容"
    timestamp last_used_at "NULL許容"
    timestamp expires_at "NULL許容"
    timestamp created_at "NULL許容"
    timestamp updated_at "NULL許容"
  }
```

## 環境構築手順

## APIエンドポイント一覧

## 開発環境URL
http://localhost

## 作成者