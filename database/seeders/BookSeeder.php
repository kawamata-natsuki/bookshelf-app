<?php

namespace Database\Seeders;

use App\Models\Genre;
use App\Models\User;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        $books = [
            [
                'title' => '吾輩は猫である',
                'author' => '夏目漱石',
                'isbn' => '9784101010014',
                'published_date' => '1905-01-01',
                'genres' => ['小説'],
                'description' => '名前のない猫の視点から、人間社会の矛盾や滑稽さをユーモラスに描いた夏目漱石の代表作。明治時代の知識人たちの日常を風刺する。',
                'image_url' => 'https://placehold.co/200x300/e2e8f0/475569?text=1',
            ],
            [
                'title' => '人を動かす',
                'author' => 'D・カーネギー',
                'isbn' => '9784422100524',
                'published_date' => '1936-10-01',
                'genres' => ['ビジネス', '自己啓発'],
                'description' => '良好な人間関係を築くための原則を、豊富な実例とともに紹介する一冊。相手の立場に立って考えることの大切さを説く。',
                'image_url' => 'https://placehold.co/200x300/e2e8f0/475569?text=2',
            ],
            [
                'title' => 'リーダブルコード',
                'author' => 'Dustin Boswell',
                'isbn' => '9784873115658',
                'published_date' => '2012-06-23',
                'genres' => ['技術書'],
                'description' => '読みやすく理解しやすいコードを書くための実践的な技術を解説。変数の命名やコメントの書き方、制御フローの改善方法などを紹介する。',
                'image_url' => 'https://placehold.co/200x300/e2e8f0/475569?text=3',
            ],
            [
                'title' => '7つの習慣',
                'author' => 'スティーブン・R・コヴィー',
                'isbn' => '9784863940246',
                'published_date' => '2013-08-30',
                'genres' => ['ビジネス', '自己啓発'],
                'description' => '人格の成長と人生の成功につながる七つの習慣を体系的に解説。主体的な行動や時間管理、他者との信頼関係の築き方を学べる。',
                'image_url' => 'https://placehold.co/200x300/e2e8f0/475569?text=4',
            ],
            [
                'title' => '坊っちゃん',
                'author' => '夏目漱石',
                'isbn' => '9784101010021',
                'published_date' => '1906-04-01',
                'genres' => ['小説'],
                'description' => '東京育ちで正義感の強い青年が、四国の中学校に数学教師として赴任。個性豊かな同僚や生徒たちとの騒動を痛快に描いた作品。',
                'image_url' => 'https://placehold.co/200x300/e2e8f0/475569?text=5',
            ],
            [
                'title' => 'サピエンス全史',
                'author' => 'ユヴァル・ノア・ハラリ',
                'isbn' => '9784309226712',
                'published_date' => '2016-09-08',
                'genres' => ['歴史', '科学'],
                'description' => 'ホモ・サピエンスの誕生から現代までの歴史をたどり、認知革命、農業革命、科学革命を通して人類の発展と社会の変化を読み解く。',
                'image_url' => 'https://placehold.co/200x300/e2e8f0/475569?text=6',
            ],
            [
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'isbn' => '9784048930598',
                'published_date' => '2017-12-18',
                'genres' => ['技術書'],
                'description' => '保守性が高く、読みやすいコードを書くための原則と実践方法を解説。命名、関数設計、エラー処理、テストなどを具体例から学べる。',
                'image_url' => 'https://placehold.co/200x300/e2e8f0/475569?text=7',
            ],
            [
                'title' => '嫌われる勇気',
                'author' => '岸見一郎・古賀史健',
                'isbn' => '9784478025819',
                'published_date' => '2013-12-13',
                'genres' => ['自己啓発'],
                'description' => '哲人と青年の対話を通してアドラー心理学をわかりやすく解説。他者の評価にとらわれず、自分らしく生きるための考え方を探る。',
                'image_url' => 'https://placehold.co/200x300/e2e8f0/475569?text=8',
            ],
            [
                'title' => '火花',
                'author' => '又吉直樹',
                'isbn' => '9784163902302',
                'published_date' => '2015-03-11',
                'genres' => ['小説'],
                'description' => '売れない若手芸人と独特の感性を持つ先輩芸人の出会いと交流を描く。笑いを追求する二人の葛藤や友情を通して芸人の生き様に迫る。',
                'image_url' => 'https://placehold.co/200x300/e2e8f0/475569?text=9',
            ],
            [
                'title' => 'FACTFULNESS',
                'author' => 'ハンス・ロスリング',
                'isbn' => '9784822289607',
                'published_date' => '2019-01-11',
                'genres' => ['ビジネス', '科学'],
                'description' => '思い込みや先入観によって世界を誤って認識してしまう人間の傾向を分析し、データに基づいて物事を正しく捉える方法を紹介する。',
                'image_url' => 'https://placehold.co/200x300/e2e8f0/475569?text=10',
            ],
            [
                'title' => 'コンテナ物語',
                'author' => 'マルク・レビンソン',
                'isbn' => '9784822251468',
                'published_date' => '2007-01-18',
                'genres' => ['ビジネス', '歴史'],
                'description' => '貨物輸送におけるコンテナの普及が、物流や貿易、世界経済に与えた影響を描く。輸送革命の歴史からグローバル化の背景を読み解く。',
                'image_url' => 'https://placehold.co/200x300/e2e8f0/475569?text=11',
            ],
        ];

        foreach ($books as $book) {
            $createdBook = $user->books()->firstOrCreate(
                ['isbn' => $book['isbn']],
                [
                    'title' => $book['title'],
                    'author' => $book['author'],
                    'published_date' => $book['published_date'],
                    'description' => $book['description'],
                    'image_url' => $book['image_url'],
                ],
            );

            $genreIds = Genre::whereIn('name', $book['genres'])->pluck('id');

            $createdBook->genres()->sync($genreIds);
        }
    }
}
