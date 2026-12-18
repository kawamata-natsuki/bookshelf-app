<?php

namespace Database\Seeders;

use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewLikeSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $reviews = Review::all();

        foreach ($reviews as $review) {
            $otherUsers = $users->where('id', '!=', $review->user_id);

            $likedUserIds = $otherUsers
                ->random(rand(0, 3))
                ->pluck('id');

            $review->likedByUsers()->syncWithoutDetaching($likedUserIds);
        }
    }
}
