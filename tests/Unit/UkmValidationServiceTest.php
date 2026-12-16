<?php

namespace Tests\Unit;

use App\Services\UkmValidationService;
use PHPUnit\Framework\TestCase;

class UkmValidationServiceTest extends TestCase
{
    public function test_calculate_sisa_kuota_returns_remaining_slots_and_never_negative(): void
    {
        // Arrange
        $kuotaNormal = 30;
        $acceptedNormal = 12;
        $kuotaPenuh = 15;
        $acceptedOver = 20;

        // Act
        $sisaNormal = UkmValidationService::calculateSisaKuota($kuotaNormal, $acceptedNormal);
        $sisaPenuh = UkmValidationService::calculateSisaKuota($kuotaPenuh, $acceptedOver);

        // Assert
        $this->assertSame(18, $sisaNormal);
        $this->assertSame(0, $sisaPenuh);
    }

    public function test_is_valid_alasan_checks_10_to_500_characters_after_trim(): void
    {
        // Arrange
        $validAlasan = 'Saya ingin aktif berorganisasi dan belajar bersama.';
        $shortWithSpaces = '   pendek   ';
        $tooLong = str_repeat('a', 501);

        // Act & Assert
        $this->assertTrue(UkmValidationService::isValidAlasan($validAlasan));
        $this->assertFalse(UkmValidationService::isValidAlasan($shortWithSpaces));
        $this->assertFalse(UkmValidationService::isValidAlasan($tooLong));
    }

    public function test_has_reached_category_limit_separates_ukm_and_lembaga_rules(): void
    {
        // Arrange
        $activeUkm = 3;
        $activeLembaga = 0;

        // Act
        $ukmBlocked = UkmValidationService::hasReachedCategoryLimit('UKM', $activeUkm, $activeLembaga);
        $lembagaAllowed = UkmValidationService::hasReachedCategoryLimit('Lembaga', $activeUkm, $activeLembaga);
        $lembagaBlocked = UkmValidationService::hasReachedCategoryLimit('Lembaga', $activeUkm, 1);

        // Assert
        $this->assertTrue($ukmBlocked);
        $this->assertFalse($lembagaAllowed);
        $this->assertTrue($lembagaBlocked);
    }

    public function test_normalize_text_trims_lowercases_and_collapses_spaces(): void
    {
        // Arrange
        $rawName = '   Tesa   SULISTIA  ';

        // Act
        $normalized = UkmValidationService::normalizeText($rawName);

        // Assert
        $this->assertSame('tesa sulistia', $normalized);
    }
}
