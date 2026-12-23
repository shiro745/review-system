
<?php

class Review {

    // プロパティの宣言
    private int $subjectId;
    private string $text;

    // コンストラクタ
    public function __construct(int $subjectId, string $text = "") {
        $this->subjectId = $subjectId;
        $this->text = $text;
    }

    // レビュー文章の取得
    public function GetText(): string {
        return $this->text;
    }

    // レビュー文章の設定・更新
    public function SetText(string $text): void {
        $this->text = $text;
    }
}
