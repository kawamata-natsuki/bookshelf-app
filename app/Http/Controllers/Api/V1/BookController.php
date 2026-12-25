<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\IndexBookRequest;
use App\Http\Requests\Api\V1\StoreBookRequest;
use App\Http\Requests\Api\V1\UpdateBookRequest;
use App\Http\Resources\Api\V1\BookResource;
use App\Models\Book;
use App\Models\User;
use App\Services\BookService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class BookController extends Controller
{
    public function __construct(
        private readonly BookService $bookService
    ) {}

    /**
     * 検索条件に一致する書籍を最新順に取得し、指定された件数でページネーションする。
     *
     * @param  IndexBookRequest  $request  書籍の検索条件を含むリクエスト
     * @return AnonymousResourceCollection ジャンル情報・平均評価・レビュー件数を含む書籍一覧
     */
    public function index(IndexBookRequest $request): AnonymousResourceCollection
    {
        $keyword = $request->validated('keyword');
        $genreId = $request->validated('genre');
        $perPage = (int) $request->validated('per_page', 10);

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
            ->paginate($perPage)
            ->withQueryString();

        return BookResource::collection($books);
    }

    /**
     * 指定IDの書籍詳細を取得する。
     *
     * @param  Book  $book  対象の書籍
     * @return BookResource 書籍の詳細情報
     */
    public function show(Book $book): BookResource
    {
        $book->load([
            'genres',
            'reviews' => function ($query) {
                $query->with('user:id,name')
                    ->latest()
                    ->orderByDesc('id');
            },
        ]);

        $book->loadAvg('reviews', 'rating');
        $book->loadCount('reviews');

        return new BookResource($book);
    }

    /**
     * 書籍を登録する。
     *
     * @param  StoreBookRequest  $request  書籍登録リクエスト
     * @return BookResource 書籍の登録情報
     */
    public function store(StoreBookRequest $request): BookResource
    {
        $userId = $request->validated('user_id');
        $user = User::findOrFail($userId);
        $bookData = $request->safe()->except(['user_id', 'genre_ids']);
        $genreIds = $request->validated('genre_ids');

        $book = $this->bookService->create(
            $user,
            $bookData,
            $genreIds
        );

        $book->load('genres');

        return new BookResource($book);
    }

    /**
     * 書籍を更新する。
     *
     * @param  UpdateBookRequest  $request  書籍更新リクエスト
     * @param  Book  $book  更新対象の書籍
     * @return BookResource 書籍の更新情報
     */
    public function update(UpdateBookRequest $request, Book $book): BookResource
    {
        $userId = $request->validated('user_id');
        $user = User::findOrFail($userId);
        $bookData = $request->safe()->except(['genre_ids', 'user_id']);
        $bookData['description'] ??= null;
        $bookData['image_url'] ??= null;

        $genreIds = $request->validated('genre_ids');

        $updatedBook = $this->bookService->update(
            $book,
            $bookData,
            $genreIds,
            $user
        );

        $updatedBook->load('genres');

        return new BookResource($updatedBook);
    }

    /**
     * 書籍を削除する。
     *
     * @param  Book  $book  削除対象の書籍
     * @return Response 削除成功時はHTTP 204（No Content）を返す。
     */
    public function destroy(Book $book): Response
    {
        $book->delete();

        return response()->noContent();
    }
}
