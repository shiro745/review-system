<?php
/**
 * 入口（クラスではない）
 * 画面からのリクエストを SubjectListCtrl のメソッドに振り分ける。
 *   index.php                    → showList()
 *   index.php?action=list        → showList()  （再読込）
 *   index.php?action=show&id=〇  → show(id)
 *   index.php?action=new&id=〇   → new(id)
 */
require_once __DIR__ . '/SubjectListCtrl.php';

$ctrl   = new SubjectListCtrl();
$action = $_GET['action'] ?? 'list';
$id     = (int)($_GET['id'] ?? 0);

switch ($action) {
    case 'show':
        $ctrl->show($id);
        break;
    case 'new':
        $ctrl->new($id);
        break;
    default:
        $ctrl->showList();
        break;
}
