<?php
/**
 * 入口（クラスではない）
 * 画面からのリクエストを SubjectListCtrl のメソッドに振り分ける。
 *   Index.php                    → ShowList()
 *   Index.php?action=list        → ShowList()  （再読込）
 *   Index.php?action=show&id=〇  → Show(id)
 *   Index.php?action=new&id=〇   → New(id)
 */
require_once __DIR__ . '/SubjectListCtrl.php';

$ctrl   = new SubjectListCtrl();
$action = $_GET['action'] ?? 'list';
$id     = (int)($_GET['id'] ?? 0);

switch ($action) {
    case 'show':
        $ctrl->Show($id);
        break;
    case 'new':
        $ctrl->New($id);
        break;
    default:
        $ctrl->ShowList();
        break;
}
