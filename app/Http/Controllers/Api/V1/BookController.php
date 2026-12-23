<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\IndexBookRequest;
use App\Http\Resources\Api\V1\BookResource;
use App\Models\Book;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BookController extends Controller
{
    /**
     * 検索条件に一致する書籍を最新順に取得し、10件ずつ返す。
     *
     * @param  IndexBookRequest  $request  書籍の検索条件を含むリクエスト
     * @return AnonymousResourceCollection ジャンル情報・平均評価・レビュー件数を含む書籍一覧
     */
    public function index(IndexBookRequest $request): AnonymousResourceCollection
    {
        $keyword = $request->validated('keyword');
        $genreId = $request->validated('genre');

        $books = Book::query()
            ->with('genres')
            ->withAvgRating()
            ->withCount('reviews')
            ->when($keyword !== null, function (Builder $query) use ($keyword) {
                $query->searchKeyword($keyword);
            })
            ->when($genreId !== null, function (Builder $query) use ($genreId) {
                $query->filterByGenre((int) $genreId);
            })
            ->latestFirst()
            ->paginate(10)
            ->withQueryString();

        return BookResource::collection($books);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
