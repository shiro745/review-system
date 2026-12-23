<?php
/**
 * <<entity>> Review（動作確認用の仮クラス）
 * セッションに保存されたレビュー本文から有無を判定する。
 */
class Review
{
    /**
     * 指定した科目にレビューがあるか
     */
    public function HasReview(int $id): bool
    {
        $text = $_SESSION['reviews'][$id] ?? '';
        return preg_match('/\S/u', $text) === 1;
    }
}
