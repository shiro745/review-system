<?php
// Common.php・html・Style.css の確認用ドライバ（controller の代わりに画面を組み立てる）
//   DriverCommon.php?page=list / show / edit / new
// show・edit・new の書き方は、ShowReviewCtrl・EditReviewCtrl 担当者向けの使用例でもある
require_once __DIR__ . '/Common.php';
require_once __DIR__ . '/Subject.php';

$id   = 101;
$text = "1行目：ネットワークの仕組みがよく分かった。\n2行目：<b>タグ</b> や & もそのまま表示される。";

switch ($_GET['page'] ?? 'list') {
    case 'show':   // ShowReviewCtrl.Show(id) の 1.1.3 に相当
        $doc = LoadHtml(__DIR__ . '/html/ShowReview.html');
        SetText(GetById($doc, 'title'), Subject::GetTitle($id));
        SetText(GetById($doc, 'text'), $text);
        SetAttr(GetById($doc, 'edit'), 'href', 'ReviewView.php?action=edit&id=' . $id);
        break;
    case 'edit':   // EditReviewCtrl.Edit(id) の 2.1.3 に相当
    case 'new':    // EditReviewCtrl.New(id) の 1.1.2 に相当
        $doc = LoadHtml(__DIR__ . '/html/EditReview.html');
        SetText(GetById($doc, 'title'), Subject::GetTitle($id));
        SetAttr(GetById($doc, 'subject-id'), 'value', (string)$id);
        if ($_GET['page'] === 'edit') {
            SetText(GetById($doc, 'text'), $text);
        }
        break;
    default:       // SubjectList の確認（proposal/SubjectList.php と同じ処理）
        $doc  = LoadHtml(__DIR__ . '/html/SubjectList.html');
        $list = GetById($doc, 'subjects');
        foreach ([101 => true, 102 => false, 103 => true, 104 => true, 105 => false] as $sid => $has) {
            $li = AddElement($list, 'li');
            AddElement($li, 'a', Subject::GetTitle($sid), ['href' => 'Index.php?action=' . ($has ? 'show' : 'new') . '&id=' . $sid]);
            if ($has) {
                AddElement($li, 'span', 'レビューあり', ['class' => 'has-review']);
            }
        }
}
ShowHtml($doc);
