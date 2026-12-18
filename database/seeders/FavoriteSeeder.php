<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Seeder;

class FavoriteSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::orderBy('id')->get();
        $books = Book::orderBy('id')->get();

        $favorites = [
            [
                $books[0]->id,
                $books[2]->id,
                $books[4]->id,
            ],
            [
                $books[1]->id,
                $books[3]->id,
                $books[5]->id,
                $books[7]->id,
            ],
            [
                $books[6]->id,
                $books[8]->id,
                $books[10]->id,
            ],
            [
                $books[1]->id,
                $books[4]->id,
                $books[7]->id,
                $books[9]->id,
            ],
            [
                $books[0]->id,
                $books[1]->id,
                $books[2]->id,
                $books[3]->id,
                $books[4]->id,
            ],
        ];

        foreach ($favorites as $index => $bookIds) {
            $users[$index]->favoriteBooks()->syncWithoutDetaching($bookIds);
        }
    }
}
