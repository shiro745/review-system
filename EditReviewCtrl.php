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
    public function New(int $id): void
    {
        $title = Subject::GetTitle($id);
        $screen = new EditReview($id, $title, '');
        $screen->Show();
    }

    // 修正：科目名と保存済みのレビューを取得し、編集画面を表示する。
    public function Edit(int $id): void
    {
        $title = Subject::GetTitle($id);
        $text = $this->student->GetReviewText($id);
        $screen = new EditReview($id, $title, $text);
        $screen->Show();
    }

    // 保存：Student を通してレビューを更新した後、科目一覧に戻る。
    public function Save(int $id, string $text): void
    {
        $this->student->SetReviewText($id, $text);
        $this->subjectListCtrl->ShowList();
    }

    // キャンセル：レビューを変更せずに科目一覧に戻る。
    public function Cancel(): void
    {
        $this->subjectListCtrl->ShowList();
    }
}
