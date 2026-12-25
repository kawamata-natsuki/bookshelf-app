<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
{
    /**
     * 書籍情報をAPIレスポンス用の配列に変換する。
     *
     * @param  Request  $request  現在のHTTPリクエスト
     * @return array 書籍情報の配列
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'author' => $this->author,
            'isbn' => $this->isbn,
            'published_date' => $this->published_date->format('Y-m-d'),
            'description' => $this->description,
            'image_url' => $this->image_url,
            'user_id' => $this->when($request->routeIs('api.v1.books.store'), $this->user_id),
            'genres' => GenreResource::collection($this->whenLoaded('genres')),
            'reviews_avg_rating' => $this->whenHas('reviews_avg_rating', function ($rating) {
                return $rating !== null
                    ? round((float) $rating, 2)
                    : null;
            }),
            'reviews_count' => $this->whenCounted('reviews'),
            'reviews' => ReviewResource::collection($this->whenLoaded('reviews')),
        ];
    }
}
