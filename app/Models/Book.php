<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'isbn',
        'published_date',
        'description',
        'image_url',
    ];

    protected $casts = [
        'published_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function favoritedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }

    // レビューの平均評価を取得項目に追加
    public function scopeWithAvgRating(Builder $query): Builder
    {
        return $query->withAvg('reviews', 'rating');
    }

    // 最新順に並び替え
    public function scopeLatestFirst(Builder $query): Builder
    {
        return $query->latest()->orderByDesc('id');
    }

    /**
     * タイトルまたは著者名に指定されたキーワードを含む書籍に絞り込む。
     *
     * @param  Builder  $query  書籍のクエリ
     * @param  string  $keyword  検索キーワード
     * @return Builder 絞り込み条件を追加したクエリ
     */
    public function scopeSearchKeyword(Builder $query, string $keyword): Builder
    {
        return $query->where(function (Builder $query) use ($keyword) {
            $query->where('title', 'like', "%{$keyword}%")
                ->orWhere('author', 'like', "%{$keyword}%");
        });
    }

    /**
     * 指定されたジャンルに紐づく書籍に絞り込む。
     *
     * @param  Builder  $query  書籍のクエリ
     * @param  int  $genreId  ジャンルID
     * @return Builder 絞り込み条件を追加したクエリ
     */
    public function scopeFilterByGenre(Builder $query, int $genreId): Builder
    {
        return $query->whereHas('genres', function (Builder $query) use ($genreId) {
            $query->where('genres.id', $genreId);
        });
    }
}
