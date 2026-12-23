<?php
/**
 * <<entity>> Subject（動作確認用の仮クラス）
 * 本物は他メンバーが実装する。データは固定。
 */
class Subject
{
    private const TITLES = [
        101 => 'ソフトウェア工学C',
        102 => 'データベース論',
        103 => '線形代数',
        104 => '英語コミュニケーション',
    ];

    /**
     * 科目IDから科目名を返す
     */
    public function GetTitle(int $id): string
    {
        return self::TITLES[$id] ?? '(不明な科目)';
    }
}
