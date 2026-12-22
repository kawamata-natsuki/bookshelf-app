<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewLikeController extends Controller
{
    /**
     * ログインユーザーのいいね登録・解除を行う。
     *
     * @param  Request  $request  HTTPリクエスト
     * @param  Review  $review  いいね登録・解除対象のレビュー
     * @return RedirectResponse 元の画面へのリダイレクト
     */
    public function toggle(Request $request, Review $review): RedirectResponse
    {
        $user = $request->user();

        $user->likedReviews()->toggle($review->id);

        return back();
    }
}
