<?php

declare(strict_types=1);

require_once __DIR__ . '/EditReview.php';
require_once __DIR__ . '/Subject.php';

class EditReviewCtrl
{
    private Student $student;
    private SubjectListCtrl $subjectListCtrl;

    // コンストラクタで Student と SubjectListCtrl のインスタンスを受け取り、保持する。
    public function __construct(Student $student, SubjectListCtrl $subjectListCtrl)
    {
        $this->student = $student;
        $this->subjectListCtrl = $subjectListCtrl;
    }

    // 新規作成：科目名を取得し、レビュー作成画面を表示する。
    public function new(int $id): void
    {
        $title = Subject::getTitle($id);
        $screen = new EditReview($id, $title, '');
        $screen->show();
    }

    // 修正：科目名と保存済みのレビューを取得し、編集画面を表示する。
    public function edit(int $id): void
    {
        $title = Subject::getTitle($id);
        $text = $this->student->getReviewText($id);
        $screen = new EditReview($id, $title, $text);
        $screen->show();
    }

    // 保存：Student を通してレビューを更新した後、科目一覧に戻る。
    public function save(int $id, string $text): void
    {
        $this->student->setReviewText($id, $text);
        $this->subjectListCtrl->showList();
    }

    // キャンセル：レビューを変更せずに科目一覧に戻る。
    public function cancel(): void
    {
        $this->subjectListCtrl->showList();
    }
}
