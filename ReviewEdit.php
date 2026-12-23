<?php

declare(strict_types=1);

require_once __DIR__ . '/EditReviewCtrl.php';

require_once __DIR__ . '/stub/Student.php';
require_once __DIR__ . '/SubjectListCtrl.php';

$student = new Student();
$subjectListCtrl = new SubjectListCtrl($student);
$ctrl = new EditReviewCtrl($student, $subjectListCtrl);
// 科目一覧からは科目IDだけが送られてくる。
$action = $_GET['action'] ?? 'new';

if ($action === 'new') {
    $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
    if (!in_array($id, $student->subjects(), true)) {
        http_response_code(400);
        exit('科目IDが正しくありません。');
    }
    $ctrl->new($id);
} elseif ($action === 'cancel') {
    $ctrl->cancel();
} elseif ($action === 'save') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        http_response_code(405);
        exit;
    }

    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
    $text = $_POST['text'] ?? null;
    if (!in_array($id, $student->subjects(), true) || !is_string($text)) {
        http_response_code(400);
        exit('科目またはレビューの入力が正しくありません。');
    }
    $ctrl->save($id, $text);
} else {
    http_response_code(400);
    exit('操作が正しくありません。');
}
