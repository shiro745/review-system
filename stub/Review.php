<?php
/**
 * <<entity>> Review（動作確認用の仮クラス）
 * 本物は他メンバーが実装する。データは固定。
 */
class Review
{
    /** レビューが存在する科目ID */
    private const REVIEWED_IDS = [101, 103];

    /**
     * 指定した科目にレビューがあるか
     */
    public function hasReview(int $id): bool
    {
        return isset($_SESSION['reviews'][$id]) || in_array($id, self::REVIEWED_IDS, true);
    }
}
