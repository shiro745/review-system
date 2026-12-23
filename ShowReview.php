<?php

declare(strict_types=1);

require_once __DIR__ . '/common.php';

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
    public function show(): void
    {
        $doc = load_html(__DIR__ . '/html/showreview.html');
        set_text(get_by_id($doc, 'title'), $this->title);
        set_text(get_by_id($doc, 'text'), $this->text);

        // 「編集」リンクの href に科目IDを付ける（review_view.php?action=edit&id=〇〇）
        set_attr(get_by_id($doc, 'edit'), 'href', 'review_view.php?action=edit&id=' . $this->id);

        show_html($doc);
    }
}