<?php
/**
 * <<boundary>> SubjectList：科目一覧画面
 *
 * 【変更案】HTML を PHP の中に直接書く代わりに、html/subjectlist.html を
 * common.php の load_html() で読み込み、科目の li を追加して出力する。
 * コンストラクタの引数は元のままなので、SubjectListCtrl は変更不要。
 */
require_once __DIR__ . '/common.php';

class SubjectList
{
    /** @var array<int, array{title: string, hasReview: bool}> 科目ID => 表示用データ */
    private array $subjects;

    /**
     * 3. 集めた科目名で SubjectList を生成する
     * @param array<int, array{title: string, hasReview: bool}> $subjects
     */
    public function __construct(array $subjects)
    {
        $this->subjects = $subjects;
    }

    /**
     * 3. 画面を表示する
     */
    public function display(): void
    {
        $doc  = load_html(__DIR__ . '/html/subjectlist.html');
        $list = get_by_id($doc, 'subjects');

        foreach ($this->subjects as $id => $s) {
            $li = add_element($list, 'li');
            if ($s['hasReview']) {
                // レビューあり → show(id)
                add_element($li, 'a', $s['title'], ['href' => 'index.php?action=show&id=' . (int)$id]);
                add_element($li, 'span', 'レビューあり', ['class' => 'has-review']);
            } else {
                // レビューなし → new(id)
                add_element($li, 'a', $s['title'], ['href' => 'index.php?action=new&id=' . (int)$id]);
            }
        }
        show_html($doc);
    }
}
