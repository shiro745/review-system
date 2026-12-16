<?php
/**
 * <<boundary>> SubjectList：科目一覧画面
 *
 * SubjectListCtrl から受け取った科目の一覧をHTMLで表示する。
 * クリックや「再読込」はすべて index.php 経由で SubjectListCtrl に渡す。
 */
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
        $h = fn(string $s): string => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
        ?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>履修科目一覧</title>
    <style>
        .has-review { color: red; margin-left: 0.5em; }
    </style>
</head>
<body>
    <h1>履修科目一覧</h1>
    <ul>
<?php foreach ($this->subjects as $id => $s): ?>
<?php   if ($s['hasReview']): ?>
        <!-- レビューあり → show(id) -->
        <li>
            <a href="index.php?action=show&amp;id=<?= (int)$id ?>"><?= $h($s['title']) ?></a>
            <span class="has-review">レビューあり</span>
        </li>
<?php   else: ?>
        <!-- レビューなし → new(id) -->
        <li>
            <a href="index.php?action=new&amp;id=<?= (int)$id ?>"><?= $h($s['title']) ?></a>
        </li>
<?php   endif; ?>
<?php endforeach; ?>
    </ul>

    <!-- 「再読込」 → showList() -->
    <form action="index.php" method="get">
        <input type="hidden" name="action" value="list">
        <button type="submit">再読込</button>
    </form>
</body>
</html>
<?php
    }
}
