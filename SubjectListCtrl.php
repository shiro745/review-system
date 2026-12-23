<?php
/**
 * <<controller>> SubjectListCtrl
 *
 * entity（Student, Subject, Review）から情報を集めて SubjectList を表示し、
 * 画面での操作に応じて別の画面へ移動させる。
 */
require_once __DIR__ . '/SubjectList.php';
require_once __DIR__ . '/stub/Student.php';   // 本物ができたら読み込み先を差し替える
require_once __DIR__ . '/Subject.php';
require_once __DIR__ . '/stub/Review.php';

class SubjectListCtrl
{
    private Student $student;
    private Subject $subject;
    private Review $review;

    public function __construct(?Student $student = null)
    {
        $this->student = $student ?? new Student();
        $this->subject = new Subject();
        $this->review  = new Review();
    }

    /**
     * 一覧を表示する
     */
    public function ShowList(): void
    {
        // 1. Student.Subjects() : int[] で履修科目IDを受け取る
        $ids = $this->student->Subjects();

        $subjects = [];
        foreach ($ids as $id) {
            // 2. IDごとに Subject.GetTitle(id) : String で科目名を受け取る
            $title = $this->subject->GetTitle($id);

            // （補足）レビューの有無を Review.HasReview(id) で判定する
            $subjects[$id] = [
                'title'     => $title,
                'hasReview' => $this->review->HasReview($id),
            ];
        }

        // 3. 集めた科目名で SubjectList を生成して表示する
        $view = new SubjectList($subjects);
        $view->Display();
    }

    /**
     * レビュー表示画面へ移動する
     */
    public function Show(int $id): void
    {
        header('Location: ReviewView.php?id=' . $id);
        exit;
    }

    /**
     * レビュー作成画面へ移動する
     */
    public function New(int $id): void
    {
        header('Location: ReviewEdit.php?id=' . $id);
        exit;
    }
}
