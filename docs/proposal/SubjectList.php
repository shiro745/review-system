<?php
/**
 * <<boundary>> SubjectList：科目一覧画面
 *
 * 【変更案】HTML を PHP の中に直接書く代わりに、html/SubjectList.html を
 * Common.php の LoadHtml() で読み込み、科目の li を追加して出力する。
 * コンストラクタの引数は元のままなので、SubjectListCtrl は変更不要。
 */
require_once __DIR__ . '/Common.php';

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
    public function Display(): void
    {
        $doc  = LoadHtml(__DIR__ . '/html/SubjectList.html');
        $list = GetById($doc, 'subjects');

        foreach ($this->subjects as $id => $s) {
            $li = AddElement($list, 'li');
            if ($s['hasReview']) {
                // レビューあり → Show(id)
                AddElement($li, 'a', $s['title'], ['href' => 'Index.php?action=show&id=' . (int)$id]);
                AddElement($li, 'span', 'レビューあり', ['class' => 'has-review']);
            } else {
                // レビューなし → New(id)
                AddElement($li, 'a', $s['title'], ['href' => 'Index.php?action=new&id=' . (int)$id]);
            }
        }
        ShowHtml($doc);
    }
}
