<?php

namespace App\Support\Identity;

/**
 * The S1-T01 email normalization rule (D54; data-model.md — users).
 *
 * Surrounding whitespace is removed and the whole address is lowercased with
 * Unicode-aware case mapping. No other transformation is applied: no
 * provider-specific folding (dots, "+" tags), no IDN conversion and no
 * validation. The normalized value is what is stored and what the unique(email)
 * constraint compares.
 */
final class EmailNormalizer
{
    public static function normalize(string $email): string
    {
        return mb_strtolower((string) preg_replace('/^\s+|\s+$/u', '', $email), 'UTF-8');
    }
}
