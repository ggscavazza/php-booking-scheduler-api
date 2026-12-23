<?php

declare(strict_types=1);

namespace Tests;

use App\Domain\BookingSlot;
use DateTimeImmutable;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class BookingSlotTest extends TestCase
{
    public function testDetectsOverlappingAndAdjacentSlots(): void
    {
        $a = new BookingSlot(
            new DateTimeImmutable('2026-12-23T10:00:00Z'),
            new DateTimeImmutable('2026-12-23T11:00:00Z'),
        );
        $overlap = new BookingSlot(
            new DateTimeImmutable('2026-12-23T10:30:00Z'),
            new DateTimeImmutable('2026-12-23T11:30:00Z'),
        );
        $adjacent = new BookingSlot(
            new DateTimeImmutable('2026-12-23T11:00:00Z'),
            new DateTimeImmutable('2026-12-23T12:00:00Z'),
        );

        self::assertTrue($a->overlaps($overlap));
        self::assertFalse($a->overlaps($adjacent));
        self::assertSame(60, $a->durationMinutes());
    }

    public function testRejectsInvertedSlot(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new BookingSlot(
            new DateTimeImmutable('2026-12-23T12:00:00Z'),
            new DateTimeImmutable('2026-12-23T11:00:00Z'),
        );
    }
}
