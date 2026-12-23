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
    public function showList(): void
    {
        // 1. Student.subjects() : int[] で履修科目IDを受け取る
        $ids = $this->student->subjects();

        $subjects = [];
        foreach ($ids as $id) {
            // 2. IDごとに Subject.getTitle(id) : String で科目名を受け取る
            $title = $this->subject->getTitle($id);

            // （補足）レビューの有無を Review.hasReview(id) で判定する
            $subjects[$id] = [
                'title'     => $title,
                'hasReview' => $this->review->hasReview($id),
            ];
        }

        // 3. 集めた科目名で SubjectList を生成して表示する
        $view = new SubjectList($subjects);
        $view->display();
    }

    /**
     * レビュー表示画面へ移動する
     */
    public function show(int $id): void
    {
        header('Location: review_view.php?id=' . $id);
        exit;
    }

    /**
     * レビュー作成画面へ移動する
     */
    public function new(int $id): void
    {
        header('Location: review_edit.php?id=' . $id);
        exit;
    }
}
