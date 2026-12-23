<?php
/**
 * <<entity>> Student（動作確認用の仮クラス）
 * 本物は他メンバーが実装する。データは固定。
 */
class Student
{
    public function __construct()
    {
        // 画面を移動してもレビューを読み出せるようにする。
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function GetReviewText(int $id): string
    {
        return $_SESSION['reviews'][$id] ?? '';
    }

    public function SetReviewText(int $id, string $text): void
    {
        $_SESSION['reviews'][$id] = $text;
    }

    /**
     * 履修科目IDの一覧を返す
     * @return int[]
     */
    public function Subjects(): array
    {
        return [101, 102, 103, 104];
    }
}
