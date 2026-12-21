<?php
/**
 * 共通処理（クラスではない）
 * サンプルコード thin/common.php の load_html を元に、
 * boundary（HTMLファイル）を読み込んで書き換え、出力するための関数をまとめる。
 *
 * 使い方：
 *   $doc = load_html(__DIR__ . '/html/showreview.html');
 *   set_text(get_by_id($doc, 'title'), Subject::getTitle($id));
 *   show_html($doc);
 */

/**
 * HTMLファイルを読み込む（サンプルと同じ名前・同じ戻り値 SimpleXMLElement）
 * 日本語を含むHTMLには、次のmetaタグが必要（ないと文字化けする）
 *   <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
 */
function load_html(string $file): SimpleXMLElement
{
    if (!is_file($file)) {
        throw new Exception('load_html: ' . $file . ' が見つかりません');
    }
    $dom = new DOMDocument();
    libxml_use_internal_errors(true);   // main などHTML5のタグで出る警告を抑える
    $dom->loadHTMLFile($file);
    libxml_clear_errors();
    return simplexml_import_dom($dom);
}

/**
 * id を指定して要素を取り出す（サンプルの xpath(...)[0] をまとめたもの）
 */
function get_by_id(SimpleXMLElement $doc, string $id): SimpleXMLElement
{
    $found = $doc->xpath('//*[@id="' . $id . '"]');
    if (!$found) {
        throw new Exception('get_by_id: id=' . $id . ' の要素がHTMLにありません');
    }
    return $found[0];
}

/**
 * 要素の中の文字を書き換える（& や < を含んでいてもそのまま表示される）
 */
function set_text(SimpleXMLElement $element, string $text): void
{
    $element[0] = $text;
}

/**
 * 要素の属性を設定する（すでにあれば上書き）
 */
function set_attr(SimpleXMLElement $element, string $name, string $value): void
{
    $element[$name] = $value;
}

/**
 * 子要素を追加する。$attributes は ['属性名' => '値']
 */
function add_element(SimpleXMLElement $parent, string $tag, string $text = '', array $attributes = []): SimpleXMLElement
{
    $child = $parent->addChild($tag);
    set_text($child, $text);
    foreach ($attributes as $name => $value) {
        set_attr($child, $name, (string)$value);
    }
    return $child;
}

/**
 * HTMLとしてブラウザに出力する（サンプルの echo $doc->asXML() の代わり）
 * asXML() だと空の textarea が <textarea/> になり、画面が崩れるため
 */
function show_html(SimpleXMLElement $doc): void
{
    header('Content-Type: text/html; charset=UTF-8');
    echo dom_import_simplexml($doc)->ownerDocument->saveHTML();
}
