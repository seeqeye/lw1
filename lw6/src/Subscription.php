<?php

namespace App;

use DateTime;

class Subscription
{
    public DateTime $startedAt;
    public DateTime $expiresAt;

    public function __construct(DateTime $startedAt, DateTime $expiresAt)
    {
        $this->startedAt = $startedAt;
        $this->expiresAt = $expiresAt;
    }

    public function isExpired(): bool
    {
        $now = new DateTime();
        return $now > $this->expiresAt;
    }

    public function getRemainingDays(): int
    {
        if ($this->isExpired()) {
            return 0;
        }

        $now = new DateTime();
        $diff = $now->diff($this->expiresAt);

        return (int) $diff->days;
    }

    public function extend(int $days): void
    {
        // Если подписка уже истекла, продлеваем от текущего момента; если активна — от даты окончания
        if ($this->isExpired()) {
            $this->expiresAt = (new DateTime())->modify("+{$days} days");
        } else {
            $this->expiresAt = (clone $this->expiresAt)->modify("+{$days} days");
        }
    }
}
