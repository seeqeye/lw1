<?php

namespace App;

use DateTime;

class ParkingSession
{
    public DateTime $startedAt;
    public ?DateTime $endedAt;

    public function __construct(DateTime $startedAt, ?DateTime $endedAt = null)
    {
        $this->startedAt = $startedAt;
        $this->endedAt = $endedAt;
    }

    public function getDurationMinutes(): int
    {
        // Если ещё стоит (endedAt === null), берём текущее время
        $end = $this->endedAt ?? new DateTime();

        // Считаем разницу в секундах и переводим в минуты
        $seconds = $end->getTimestamp() - $this->startedAt->getTimestamp();

        if ($seconds <= 0) {
            return 0;
        }

        return (int) floor($seconds / 60);
    }

    public function calculatePrice(float $pricePerHour): float
    {
        $minutes = $this->getDurationMinutes();
        $hours = $minutes / 60;

        return round($hours * $pricePerHour, 2);
    }
}
