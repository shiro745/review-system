<?php
// common.php・html・style.css の確認用ドライバ（controller の代わりに画面を組み立てる）
//   driver_common.php?page=list / show / edit / new
// show・edit・new の書き方は、ShowReviewCtrl・EditReviewCtrl 担当者向けの使用例でもある
require_once __DIR__ . '/common.php';
require_once __DIR__ . '/Subject.php';

$id   = 101;
$text = "1行目：ネットワークの仕組みがよく分かった。\n2行目：<b>タグ</b> や & もそのまま表示される。";

switch ($_GET['page'] ?? 'list') {
    case 'show':   // ShowReviewCtrl.show(id) の 1.1.3 に相当
        $doc = load_html(__DIR__ . '/html/showreview.html');
        set_text(get_by_id($doc, 'title'), Subject::getTitle($id));
        set_text(get_by_id($doc, 'text'), $text);
        set_attr(get_by_id($doc, 'edit'), 'href', 'review_view.php?action=edit&id=' . $id);
        break;
    case 'edit':   // EditReviewCtrl.edit(id) の 2.1.3 に相当
    case 'new':    // EditReviewCtrl.new(id) の 1.1.2 に相当
        $doc = load_html(__DIR__ . '/html/editreview.html');
        set_text(get_by_id($doc, 'title'), Subject::getTitle($id));
        set_attr(get_by_id($doc, 'subject-id'), 'value', (string)$id);
        if ($_GET['page'] === 'edit') {
            set_text(get_by_id($doc, 'text'), $text);
        }
        break;
    default:       // SubjectList の確認（proposal/SubjectList.php と同じ処理）
        $doc  = load_html(__DIR__ . '/html/subjectlist.html');
        $list = get_by_id($doc, 'subjects');
        foreach ([101 => true, 102 => false, 103 => true, 104 => true, 105 => false] as $sid => $has) {
            $li = add_element($list, 'li');
            add_element($li, 'a', Subject::getTitle($sid), ['href' => 'index.php?action=' . ($has ? 'show' : 'new') . '&id=' . $sid]);
            if ($has) {
                add_element($li, 'span', 'レビューあり', ['class' => 'has-review']);
            }
        }
}
show_html($doc);
