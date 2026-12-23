
<?php

require_once __DIR__ . "/review.php";

class Student {

    // プロパティの宣言
    private int $studentNo;

    // 履修済み科目IDの配列
    private array $subjects;

    // 科目IDに対応するReviewインスタンスの配列
    private array $reviews = [];

    // コンストラクタ
    public function __construct(int $studentNo = 1001) {

        $this->studentNo = $studentNo;

        // 履修済み科目のダミーデータ
        $this->subjects = [1, 2, 3, 4, 5];

        // レビューのダミーデータ
        $this->reviews[1] = new Review(
            1, "インターネットの仕組みについて学んだ。"
        );

        $this->reviews[3] = new Review(
            3, "HTMLやCSSを用いたWebページ制作を学んだ。"
        );

        $this->reviews[4] = new Review(
            4, "プログラミング言語の特徴について学んだ。"
        );
    }

    // 履修済み科目IDの一覧を取得
    public function subjects(): array {
        return $this->subjects;
    }

    // 指定された科目のレビュー文章を取得
    public function getReviewText(int $id): string {

        // レビューが存在しない場合
        if (!isset($this->reviews[$id])) {
            return "";
        }

        // Reviewクラスから文章を取得
        return $this->reviews[$id]->getText();
    }

    // 指定された科目のレビュー文章を保存・更新
    public function setReviewText(int $id, string $text): void {

        // 履修していない科目の場合
        if (!in_array($id, $this->subjects, true)) {
            return;
        }

        // レビューが存在しない場合は新規作成
        if (!isset($this->reviews[$id])) {
            $this->reviews[$id] = new Review($id);
        }

        // Reviewクラスの文章を更新
        $this->reviews[$id]->setText($text);
    }
}
