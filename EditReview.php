<?php

declare(strict_types=1);

require_once __DIR__ . '/common.php';

class EditReview
{
    private int $id;
    private string $title;
    private string $text;

    // EditReviewCtrlから科目ID、科目名、レビュー本文を受け取る。
    public function __construct(int $id, string $title, string $text = '')
    {
        $this->id = $id;
        $this->title = $title;
        $this->text = $text;
    }

    // レビュー作成・編集画面を表示する。
    public function show(): void
    {
        $doc = load_html(__DIR__ . '/html/editreview.html');
        set_text(get_by_id($doc, 'title'), $this->title);

        // 保存時に科目IDも送信できるように、非表示の入力欄に設定する。
        set_attr(get_by_id($doc, 'subject-id'), 'value', (string)$this->id);

        // 新規作成時は空欄にし、修正時は保存済みの本文を入れる。
        set_text(get_by_id($doc, 'text'), $this->text);

        show_html($doc);
    }
}
