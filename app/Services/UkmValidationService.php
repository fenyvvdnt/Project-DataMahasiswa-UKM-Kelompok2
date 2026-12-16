<?php

namespace App\Services;

class UkmValidationService
{
    public const PERIODE_AKTIF = '2026/2027';
    public const MAX_UKM = 3;
    public const MAX_LEMBAGA = 1;
    public const MIN_ALASAN_LENGTH = 10;
    public const MAX_ALASAN_LENGTH = 500;

    public static function normalizeText(?string $value): string
    {
        return mb_strtolower(trim((string) preg_replace('/\s+/', ' ', (string) $value)));
    }

    public static function calculateSisaKuota(int $kuota, int $acceptedCount): int
    {
        return max(0, $kuota - max(0, $acceptedCount));
    }

    public static function isValidAlasan(string $alasan): bool
    {
        $length = mb_strlen(trim($alasan));

        return $length >= self::MIN_ALASAN_LENGTH && $length <= self::MAX_ALASAN_LENGTH;
    }

    public static function hasReachedCategoryLimit(string $jenis, int $activeUkmCount, int $activeLembagaCount): bool
    {
        if ($jenis === 'Lembaga') {
            return $activeLembagaCount >= self::MAX_LEMBAGA;
        }

        return $activeUkmCount >= self::MAX_UKM;
    }
}
