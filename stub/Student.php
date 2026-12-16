<?php
/**
 * <<entity>> Student（動作確認用の仮クラス）
 * 本物は他メンバーが実装する。データは固定。
 */
class Student
{
    /**
     * 履修科目IDの一覧を返す
     * @return int[]
     */
    public function subjects(): array
    {
        return [101, 102, 103, 104];
    }
}
