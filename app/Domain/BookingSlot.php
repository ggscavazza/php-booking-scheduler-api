<?php

declare(strict_types=1);

namespace App\Domain;

use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;

final readonly class BookingSlot
{
    public DateTimeImmutable $startsAt;
    public DateTimeImmutable $endsAt;

    public function __construct(DateTimeImmutable $startsAt, DateTimeImmutable $endsAt)
    {
        $utc = new DateTimeZone('UTC');
        $start = $startsAt->setTimezone($utc);
        $end = $endsAt->setTimezone($utc);

        if ($end <= $start) {
            throw new InvalidArgumentException('Booking end time must be strictly after start time.');
        }

        $this->startsAt = $start;
        $this->endsAt = $end;
    }

    public function overlaps(self $other): bool
    {
        return $this->startsAt < $other->endsAt && $this->endsAt > $other->startsAt;
    }

    public function durationMinutes(): int
    {
        return (int) round(($this->endsAt->getTimestamp() - $this->startsAt->getTimestamp()) / 60);
    }
}
