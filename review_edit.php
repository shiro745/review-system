<?php

declare(strict_types=1);

require_once __DIR__ . '/EditReviewCtrl.php';

require_once __DIR__ . '/Student.php';
require_once __DIR__ . '/SubjectListCtrl.php';

$student = new Student();
$subjectListCtrl = new SubjectListCtrl($student);
$ctrl = new EditReviewCtrl($student, $subjectListCtrl);
$action = $_GET['action'] ?? '';

if ($action === 'cancel') {
    $ctrl->cancel();
} elseif ($action === 'save') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        http_response_code(405);
        exit;
    }

    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
    $text = $_POST['text'] ?? null;
    if ($id === false || Subject::getTitle($id) === '' || !is_string($text)) {
        http_response_code(400);
        exit('科目またはレビューの入力が正しくありません。');
    }
    $ctrl->save($id, $text);
} else {
    http_response_code(400);
    exit('操作が正しくありません。');
}
