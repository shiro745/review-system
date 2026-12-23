# subject-common（Subject クラス・共通処理・CSS）

授業レビュー機能（シンクライアント型 PHP）のうち、次の3つを担当する成果物です。

- `<<entity>> Subject` クラス
- HTML を読み込んで書き換え・出力する共通処理（`common.php`）
- 全画面の HTML（boundary）と、表示デザインを統一する CSS

サンプルコード `thin/` の形式（controller が HTML ファイルを `load_html()` で読み込み、書き換えて出力する）に合わせています。
画面の文言・ボタン・色は「画面設計.pdf」に合わせています。

---

## 0. チームの担当分け

モジュール設計のクラスを、関連の強いものごとに5つに分けて担当します。**この文書は⑤の成果物の説明です。**

| 担当 | クラス | 種類 | 役割 |
|---|---|---|---|
| ① | SubjectList | boundary | 科目一覧表示画面。履修科目の一覧と「レビューあり」を表示し、科目名・再読込の操作を SubjectListCtrl に渡す |
| ① | SubjectListCtrl | controller | `showList()`：Student・Subject から科目名とレビューの有無を集めて SubjectList を生成する（sd1）<br>`show(id)`：ShowReviewCtrl.show(id) を呼ぶ（sd2）<br>`new(id)`：EditReviewCtrl.new(id) を呼ぶ（sd3） |
| ② | ShowReview | boundary | レビュー表示画面。科目名とレビュー本文を表示し、閉じる・編集の操作を ShowReviewCtrl に渡す |
| ② | ShowReviewCtrl | controller | `show(id)`：科目名とレビュー本文を取得して ShowReview を生成する（sd2）<br>`close()`：SubjectListCtrl.showList() を呼ぶ（sd4）<br>`edit(id)`：EditReviewCtrl.edit(id) を呼ぶ（sd4） |
| ③ | EditReview | boundary | レビュー作成画面。入力欄を表示し、保存・キャンセルの操作を EditReviewCtrl に渡す |
| ③ | EditReviewCtrl | controller | `new(id)`：科目名を取得し、空の EditReview を生成する（sd3）<br>`edit(id)`：科目名と保存済みの本文を取得し、本文入りの EditReview を生成する（sd4）<br>`save(id, text)`：Student.setReviewText() で保存し、SubjectListCtrl.showList() を呼ぶ（sd5）<br>`cancel()`：保存せずに SubjectListCtrl.showList() を呼ぶ（sd5） |
| ④ | Student | entity | `subjects()`：履修科目 ID の一覧を返す<br>`getReviewText(id)`：科目のレビュー本文を Review から取得して返す<br>`setReviewText(id, text)`：科目のレビュー本文を Review に保存する |
| ④ | Review | entity | 1科目分のレビュー。`getText()`・`setText(text)` で本文を読み書きする。Student が保持する（コンポジション） |
| ⑤ | Subject | entity | `getTitle(id)`（static）：科目 ID から科目名を返す |
| ⑤ | 共通処理 | （クラスではない） | `common.php`：HTML の読み込み・書き換え・出力。`html/`：3画面の HTML。`style.css`：全画面のデザインの統一 |

### ⑤と他の担当との関係

| 担当 | ⑤の成果物で使うもの |
|---|---|
| ① | `Subject::getTitle()`、`html/subjectlist.html`、`common.php`、`style.css` |
| ② | `Subject::getTitle()`、`html/showreview.html`、`common.php`、`style.css` |
| ③ | `Subject::getTitle()`、`html/editreview.html`、`common.php`、`style.css` |
| ④ | なし（科目 ID を Subject のデータと合わせる必要がある） |

---

## 1. ファイル一覧と置き場所

リポジトリ `review-system` の一番上に、次のとおり置きます。

```
review-system/
├─ Subject.php            … <<entity>> Subject（stub/Subject.php の代わり）
├─ common.php             … 共通処理（load_html ほか）
├─ style.css              … 全画面共通のデザイン
├─ html/
│   ├─ subjectlist.html   … <<boundary>> SubjectList：科目一覧表示画面
│   ├─ showreview.html    … <<boundary>> ShowReview：レビュー表示画面
│   └─ editreview.html    … <<boundary>> EditReview：レビュー作成画面
├─ driver_subject.php     … Subject の単体テスト用ドライバ
├─ driver_common.php      … 共通処理・HTML・CSS の表示確認用ドライバ
└─ docs/
    ├─ subject-common.md  … この文書
    └─ proposal/          … ①への変更案（プログラムとしては使わない）
```

ドライバは `style.css` を URL からの相対パスで読むため、一番上に置きます。`docs/proposal/` の中身は①への変更案です（「6. 既存コードとの接続」を参照）。

---

## 2. Subject クラス（Subject.php）

| 項目 | 内容 |
|---|---|
| 属性 | `- id : int`、`- title : String` |
| メソッド | `+ getTitle(id : int) : String`（クラス図で下線付き = static） |
| 戻り値 | 科目名。存在しない id のときは空文字 `''` |

呼び方は次のどちらでも動きます（既存の `SubjectListCtrl` は下の書き方）。

```php
$title = Subject::getTitle($id);

$subject = new Subject();
$title = $subject->getTitle($id);
```

科目データ（固定値、画面設計に合わせたもの）

| id | 科目名 |
|---|---|
| 101 | インターネット技術 |
| 102 | 情報システム基盤技術 |
| 103 | ウェブデザイン演習 |
| 104 | プログラミング言語 |
| 105 | HCIデザイン |

---

## 3. 共通処理（common.php）

サンプルの `load_html()` に、書き換え用の関数を追加したものです。

| 関数 | 用途 |
|---|---|
| `load_html($file)` | HTML ファイルを読み込む（サンプルと同じ。戻り値は SimpleXMLElement） |
| `get_by_id($doc, 'id')` | id を指定して要素を取り出す |
| `set_text($要素, $文字)` | 要素の中の文字を書き換える |
| `set_attr($要素, '属性名', '値')` | `href` や `value` などの属性を設定する |
| `add_element($親, 'タグ', $文字, ['属性' => '値'])` | 子要素を追加する（一覧の `li` など） |
| `show_html($doc)` | ブラウザに出力する（サンプルの `echo $doc->asXML()` の代わり） |

### サンプルから変えた理由

| サンプルの問題 | 対策 |
|---|---|
| 日本語が文字化けする | HTML に `<meta http-equiv="Content-Type" content="text/html; charset=utf-8">` を入れる |
| `asXML()` だと空の入力欄が `<textarea/>` になり、以降が欄の中に入って画面が崩れる | `show_html()` で `saveHTML()` を使って出力する |
| `addChild()` に `&` を含む文字を渡すと中身が消える | `set_text()` で文字を代入する |
| `<b>` などを含む文字がタグとして解釈されないか | `set_text()` は自動でエスケープするので、そのまま文字として表示される |

### controller での使い方（例：ShowReviewCtrl.show）

```php
require_once __DIR__ . '/common.php';
require_once __DIR__ . '/Subject.php';

$doc = load_html(__DIR__ . '/html/showreview.html');
set_text(get_by_id($doc, 'title'), Subject::getTitle($id));
set_text(get_by_id($doc, 'text'), $student->getReviewText($id));
set_attr(get_by_id($doc, 'edit'), 'href', 'review_view.php?action=edit&id=' . $id);
show_html($doc);
```

他の画面の書き方は `driver_common.php` を見てください。

---

## 4. HTML（boundary）

### controller が書き換える id

| ファイル | id | 書き換える内容 |
|---|---|---|
| subjectlist.html | `subjects` | 科目ごとに `li` を追加（科目名のリンク＋レビューありなら「レビューあり」） |
| showreview.html | `title` | 科目名 |
| showreview.html | `text` | レビュー本文 |
| showreview.html | `edit` | 「編集」ボタンの `href`（id を付ける） |
| editreview.html | `title` | 科目名 |
| editreview.html | `subject-id` | 隠し項目の `value`（科目 ID） |
| editreview.html | `text` | 修正のときだけ保存済みの本文を入れる（新規作成は空のまま） |

### HTML に書いてある URL（他の担当者が入口を作る）

| 画面 | 操作 | URL | 呼ばれるメソッド |
|---|---|---|---|
| 科目一覧 | 科目名（レビューあり） | `index.php?action=show&id=〇` | SubjectListCtrl.show(id) |
| 科目一覧 | 科目名（レビューなし） | `index.php?action=new&id=〇` | SubjectListCtrl.new(id) |
| 科目一覧 | 再読込 | `index.php?action=list` | SubjectListCtrl.showList() |
| レビュー表示 | 閉じる | `review_view.php?action=close` | ShowReviewCtrl.close() |
| レビュー表示 | 編集 | `review_view.php?action=edit&id=〇` | ShowReviewCtrl.edit(id) |
| レビュー作成 | 保存 | `review_edit.php?action=save`（POST：`id`、`text`） | EditReviewCtrl.save(id, text) |
| レビュー作成 | キャンセル | `review_edit.php?action=cancel` | EditReviewCtrl.cancel() |

`index.php` は①の既存のものをそのまま使えます。`review_view.php` は②、`review_edit.php` は③が作成します。

---

## 5. CSS（style.css）

HTML を直接書く場合も、次の `link` と `class` を付ければ同じデザインになります。

```html
<link rel="stylesheet" href="style.css">
```

| class | 付ける場所 | 見た目 |
|---|---|---|
| `screen` | `body` 直下の `main` | 画面の幅と余白 |
| `subject-list` | 科目一覧の `ul` | 大きめの文字・下線付きリンク |
| `has-review` | 「レビューあり」の `span` | 赤字 |
| `button` | `a` または `button` | 青の角丸ボタン |
| `actions` | ボタンを囲む `div`・`form` | ボタンを横に並べる |
| `review-box` | レビュー本文の `div`・`textarea` | 黒枠の本文欄（表示と作成で同じ大きさ） |

色は `style.css` 先頭の `:root` の値を直すと全画面に反映されます。

---

## 6. 既存コードとの接続

### 必ず必要な変更（①：SubjectListCtrl.php、1行）

```php
// 変更前
require_once __DIR__ . '/stub/Subject.php';
// 変更後
require_once __DIR__ . '/Subject.php';
```

### SubjectList.php（①：どちらかを選ぶ）

既存の `SubjectList.php` は HTML を PHP の中に直接書いていて、`style.css` を読み込んでおらず `class` も付いていないため、**今のままでは CSS が当たりません**。

| 案 | 内容 | ファイル |
|---|---|---|
| A. 最小の修正 | 今の書き方のまま、`link` と `class` を6か所追加する | `docs/proposal/SubjectList-css.diff` |
| B. サンプル形式に合わせる | `html/subjectlist.html` を `load_html()` で読み込む形に書き換える。コンストラクタは同じなので SubjectListCtrl は変更不要 | `docs/proposal/SubjectList.php` |

どちらも画面設計どおりに表示されることを確認済みです。他の画面と同じ作り方にそろえるなら B を勧めます。

### ②・③が画面を作るとき

`html/showreview.html`・`html/editreview.html` を `load_html()` で読み込み、「4. HTML」の id を書き換えて `show_html()` で出力してください。書き方の見本は `driver_common.php` の `show`・`edit`・`new` です。

### チームで決めること

| 内容 | 関係する担当 |
|---|---|
| 存在しない科目 ID のとき、`getTitle()` は空文字を返す（stub は `'(不明な科目)'`）。どちらにそろえるか | ①②③⑤ |
| 科目 ID は 101〜105 でよいか。`Student::subjects()` に 105（HCIデザイン）を含めるか | ④⑤ |
| 画面設計では 101・103・104 が「レビューあり」だが、`stub/Review.php` は 101・103 のみ | ④ |
| レビューの有無の判定方法。既存の SubjectListCtrl は `Review.hasReview()` を使っているが、クラス図にはない。`Student.getReviewText(id)` が空かどうかで判定するか | ①④ |
| まだ書かれていない科目に保存するとき、Review を誰が作るか（`Student.setReviewText()` の中で作る案） | ③④ |

---

## 7. 動作確認

フォルダで次を実行し、ブラウザで開きます。

```
php -S localhost:8000
```

| URL | 確認できること |
|---|---|
| `http://localhost:8000/driver_subject.php` | Subject.getTitle の単体テスト（8件すべて OK になる） |
| `http://localhost:8000/driver_common.php?page=list` | 科目一覧表示画面 |
| `http://localhost:8000/driver_common.php?page=show` | レビュー表示画面 |
| `http://localhost:8000/driver_common.php?page=new` | レビュー作成画面（新規） |
| `http://localhost:8000/driver_common.php?page=edit` | レビュー作成画面（修正：本文入り） |

ドライバは controller を通さないため、画面のボタンを押しても先には進みません。

動作環境：PHP 7.4 以上（型宣言・`??` を使用）。`dom` と `SimpleXML` 拡張が必要（通常は標準で有効）。
