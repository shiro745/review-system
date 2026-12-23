<?php
// Subject の単体テスト用ドライバ（ブラウザで driver_subject.php を開く）
header('Content-Type: text/html; charset=UTF-8');
require_once __DIR__ . '/Subject.php';

// [渡すid, 期待する戻り値]
$cases = [
    [101, 'インターネット技術'],
    [105, 'HCIデザイン'],
    [999, ''],   // 存在しないid
    [0,   ''],   // URLのidが数字でないと (int) で 0 になる
];

echo '<!DOCTYPE html><html lang="ja"><meta charset="UTF-8"><title>Subject ドライバ</title>';
echo '<h1>Subject::getTitle(id)</h1>';
echo '<table border="1" cellpadding="6"><tr><th>呼び方</th><th>引数</th><th>期待値</th><th>戻り値</th><th>結果</th></tr>';
$instance = new Subject();   // SubjectListCtrl と同じ呼び方も確認する
foreach ($cases as [$arg, $expected]) {
    foreach (['static' => Subject::getTitle($arg), 'instance' => $instance->getTitle($arg)] as $how => $result) {
        echo '<tr><td>' . $how . '</td><td>' . $arg . '</td>';
        echo '<td>' . htmlspecialchars(var_export($expected, true)) . '</td>';
        echo '<td>' . htmlspecialchars(var_export($result, true)) . '</td>';
        echo '<td>' . ($result === $expected ? 'OK' : 'NG') . '</td></tr>';
    }
}
echo '</table></html>';
