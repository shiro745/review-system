<?php

declare(strict_types=1);

require_once __DIR__ . '/ShowReview.php';
require_once __DIR__ . '/Subject.php';

class ShowReviewCtrl
{
    private Student $student;
    private SubjectListCtrl $subjectListCtrl;
    private EditReviewCtrl $editReviewCtrl;

    // コンストラクタで Student, SubjectListCtrl, EditReviewCtrl を受け取り、保持する。
    public function __construct(
        Student $student,
        SubjectListCtrl $subjectListCtrl,
        EditReviewCtrl $editReviewCtrl
    ) {
        $this->student = $student;
        $this->subjectListCtrl = $subjectListCtrl;
        $this->editReviewCtrl = $editReviewCtrl;
    }

    // レビュー表示：科目名とレビュー本文を取得し、レビュー表示画面を表示する。(sd 2)
    public function show(int $id): void
    {
        $title = Subject::getTitle($id);
        $text = $this->student->getReviewText($id);
        $screen = new ShowReview($id, $title, $text);
        $screen->show();
    }

    // 編集：EditReviewCtrl に処理を渡して、レビュー作成・編集画面を表示する。(sd 4)
    public function edit(int $id): void
    {
        $this->editReviewCtrl->edit($id);
    }

    // 閉じる：SubjectListCtrl に処理を渡して、科目一覧画面に戻る。(sd 4)
    public function close(): void
    {
        $this->subjectListCtrl->showList();
    }
}