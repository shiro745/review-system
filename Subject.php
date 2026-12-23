<?php
/**
 * <<entity>> Subject（科目）
 * stub/Subject.php の置き換え。今回の演習では永続化しないため、科目データは固定値。
 */
class Subject
{
    private int $id;
    private string $title;

    /**
     * 引数なしでも生成できる（SubjectListCtrl の new Subject() に対応）
     */
    public function __construct(int $id = 0, string $title = '')
    {
        $this->id    = $id;
        $this->title = $title;
    }

    /**
     * 全科目のデータ（科目名は画面設計に合わせる）
     * id は Student::subjects() が返す値と合わせる
     * @return Subject[]
     */
    private static function all(): array
    {
        return [
            new Subject(101, 'インターネット技術'),
            new Subject(102, '情報システム基盤技術'),
            new Subject(103, 'ウェブデザイン演習'),
            new Subject(104, 'プログラミング言語'),
            new Subject(105, 'HCIデザイン'),
        ];
    }

    /**
     * 科目IDから科目名を返す（クラス図で下線付き = static）
     * Subject::getTitle($id) と $subject->getTitle($id) のどちらでも呼べる
     * 該当する科目がなければ空文字を返す
     */
    public static function getTitle(int $id): string
    {
        foreach (self::all() as $s) {
            if ($s->id === $id) {
                return $s->title;
            }
        }
        return '';
    }
}
