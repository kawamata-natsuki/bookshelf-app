<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::orderBy('id')->get();
        $books = Book::orderBy('id')->get();

        $reviews = [
            [
                'user_id' => $users[0]->id,
                'book_id' => $books[0]->id,
                'rating' => 5,
                'comment' => '猫の視点から人間社会を風刺する表現が面白かったです。',
            ],
            [
                'user_id' => $users[2]->id,
                'book_id' => $books[0]->id,
                'rating' => 4,
                'comment' => '猫の冷静な観察と人間たちの滑稽なやり取りが印象的でした。',
            ],
            [
                'user_id' => $users[3]->id,
                'book_id' => $books[0]->id,
                'rating' => 3,
                'comment' => '昔の言葉遣いに苦戦しましたが、独特のユーモアを楽しめました。',
            ],
            [
                'user_id' => $users[1]->id,
                'book_id' => $books[0]->id,
                'rating' => 4,
                'comment' => '明治時代の生活や文化を知ることができました。',
            ],
            [
                'user_id' => $users[1]->id,
                'book_id' => $books[1]->id,
                'rating' => 5,
                'comment' => '相手の話を聞くことの大切さを改めて実感しました。',
            ],
            [
                'user_id' => $users[2]->id,
                'book_id' => $books[1]->id,
                'rating' => 5,
                'comment' => '職場でのコミュニケーションにすぐに活かせる内容でした。',
            ],
            [
                'user_id' => $users[4]->id,
                'book_id' => $books[1]->id,
                'rating' => 5,
                'comment' => '昔に書かれた本ですが、現代にも通じる考え方が多くありました。',
            ],
            [
                'user_id' => $users[0]->id,
                'book_id' => $books[2]->id,
                'rating' => 5,
                'comment' => '変数名を付ける際に意識するポイントが具体的で参考になりました。',
            ],
            [
                'user_id' => $users[3]->id,
                'book_id' => $books[2]->id,
                'rating' => 5,
                'comment' => '改善前後のコードが比較できるので、初心者にも理解しやすいです。',
            ],
            [
                'user_id' => $users[4]->id,
                'book_id' => $books[2]->id,
                'rating' => 5,
                'comment' => '自分の書いたコードを読み返してリファクタリングしたくなりました。',
            ],
            [
                'user_id' => $users[0]->id,
                'book_id' => $books[3]->id,
                'rating' => 4,
                'comment' => '緊急度と重要度を区別する考え方が特に役立ちました。',
            ],
            [
                'user_id' => $users[2]->id,
                'book_id' => $books[3]->id,
                'rating' => 5,
                'comment' => '自分の行動を見直すきっかけになりました。定期的に読み返したいです。',
            ],
            [
                'user_id' => $users[3]->id,
                'book_id' => $books[3]->id,
                'rating' => 3,
                'comment' => '内容は充実していますが、すべてを実践するには時間がかかりそうです。',
            ],
            [
                'user_id' => $users[1]->id,
                'book_id' => $books[4]->id,
                'rating' => 5,
                'comment' => '主人公のまっすぐな性格が気持ちよく、一気に読めました。',
            ],
            [
                'user_id' => $users[3]->id,
                'book_id' => $books[4]->id,
                'rating' => 4,
                'comment' => '登場人物のあだ名が個性的で、覚えやすかったです。',
            ],
            [
                'user_id' => $users[4]->id,
                'book_id' => $books[4]->id,
                'rating' => 3,
                'comment' => '清と坊っちゃんの関係に心が温まりました。',
            ],
            [
                'user_id' => $users[0]->id,
                'book_id' => $books[5]->id,
                'rating' => 5,
                'comment' => '人類の歴史をこれまでとは違った視点で考えることができました。',
            ],
            [
                'user_id' => $users[1]->id,
                'book_id' => $books[5]->id,
                'rating' => 4,
                'comment' => '農業革命に対する見方が大きく変わりました。',
            ],
            [
                'user_id' => $users[2]->id,
                'book_id' => $books[5]->id,
                'rating' => 4,
                'comment' => '情報量が多く読むのに時間がかかりましたが、知的好奇心を刺激されました。',
            ],
            [
                'user_id' => $users[0]->id,
                'book_id' => $books[6]->id,
                'rating' => 5,
                'comment' => '関数の責務を小さく保つことの重要性がよく分かりました。',
            ],
            [
                'user_id' => $users[2]->id,
                'book_id' => $books[6]->id,
                'rating' => 4,
                'comment' => 'チーム開発で意識したい設計の考え方が多く紹介されています。',
            ],
            [
                'user_id' => $users[4]->id,
                'book_id' => $books[6]->id,
                'rating' => 5,
                'comment' => 'エラー処理やテストコードの書き方について学び直すことができました。',
            ],
            [
                'user_id' => $users[1]->id,
                'book_id' => $books[7]->id,
                'rating' => 5,
                'comment' => '課題の分離という考え方を知り、人間関係の悩みが少し軽くなりました。',
            ],
            [
                'user_id' => $users[2]->id,
                'book_id' => $books[7]->id,
                'rating' => 3,
                'comment' => '共感できない部分もありましたが、自分の価値観を見直す機会になりました。',
            ],
            [
                'user_id' => $users[3]->id,
                'book_id' => $books[7]->id,
                'rating' => 4,
                'comment' => '対話形式で進むため、心理学に詳しくなくても読みやすかったです。',
            ],
            [
                'user_id' => $users[0]->id,
                'book_id' => $books[8]->id,
                'rating' => 4,
                'comment' => '芸人として夢を追い続ける二人の姿に引き込まれました。',
            ],
            [
                'user_id' => $users[4]->id,
                'book_id' => $books[8]->id,
                'rating' => 3,
                'comment' => '独特の文章表現が印象的でした。読み終えた後に切なさが残ります。',
            ],
            [
                'user_id' => $users[1]->id,
                'book_id' => $books[9]->id,
                'rating' => 5,
                'comment' => '自分がいかに思い込みで世界を見ていたかに気づかされました。',
            ],
            [
                'user_id' => $users[3]->id,
                'book_id' => $books[9]->id,
                'rating' => 5,
                'comment' => 'グラフや統計データが豊富で、説得力のある内容でした。',
            ],
            [
                'user_id' => $users[4]->id,
                'book_id' => $books[9]->id,
                'rating' => 4,
                'comment' => 'ニュースを見るときに情報の背景まで考えるようになりました。',
            ],
            [
                'user_id' => $users[0]->id,
                'book_id' => $books[10]->id,
                'rating' => 4,
                'comment' => '身近なコンテナが世界経済を変えたという事実に驚きました。',
            ],
            [
                'user_id' => $users[2]->id,
                'book_id' => $books[10]->id,
                'rating' => 3,
                'comment' => '物流の歴史に興味がある人にはおすすめです。専門的な部分は少し難しかったです。',
            ],
        ];

        foreach ($reviews as $reviewData) {
            Review::create($reviewData);
        }
    }
}
