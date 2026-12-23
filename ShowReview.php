<?php

declare(strict_types=1);

require_once __DIR__ . '/Common.php';

class ShowReview
{
    private int $id;
    private string $title;
    private string $text;

    // ShowReviewCtrlから科目ID、科目名、レビュー本文を受け取る。
    public function __construct(int $id, string $title, string $text)
    {
        $this->id = $id;
        $this->title = $title;
        $this->text = $text;
    }

    // レビュー表示画面を表示する。
    public function Show(): void
    {
        $doc = LoadHtml(__DIR__ . '/html/ShowReview.html');
        SetText(GetById($doc, 'title'), $this->title);
        SetText(GetById($doc, 'text'), $this->text);

        // 「編集」リンクの href に科目IDを付ける（ReviewView.php?action=edit&id=〇〇）
        SetAttr(GetById($doc, 'edit'), 'href', 'ReviewView.php?action=edit&id=' . $this->id);

        ShowHtml($doc);
    }
}