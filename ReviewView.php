<?php

declare(strict_types=1);

require_once __DIR__ . '/SubjectListCtrl.php';
require_once __DIR__ . '/EditReviewCtrl.php';
require_once __DIR__ . '/ShowReviewCtrl.php';

$student = new Student();
$list = new SubjectListCtrl($student);
$edit = new EditReviewCtrl($student, $list);
$ctrl = new ShowReviewCtrl($student, $list, $edit);
$action = $_GET['action'] ?? 'show';

// 閉じる場合は科目IDを使わずに一覧に戻る。
if ($action === 'close') {
    $ctrl->Close();
    exit;
}

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
if (!in_array($id, $student->Subjects(), true)) {
    http_response_code(400);
    exit('科目IDが正しくありません。');
}

if ($action === 'show') {
    $ctrl->Show($id);
} elseif ($action === 'edit') {
    $ctrl->Edit($id);
} else {
    http_response_code(400);
    exit('操作が正しくありません。');
}
