<?php

declare(strict_types=1);

namespace models\dal\database\event;

use models\dal\database\event\Event;

class Reservation extends Event
{
    private int $id;
    private DateTimeImmutable $startDate;
    private int $duration;
    private bool $isTournament;
    private int $poolTableId;
    private int $accountId;

    public function __construct(
        int $id,
        DateTimeImmutable $startDate,
        int $duration,
        bool $isTournament,
        int $poolTableId,
        int $accountId
    ) {
        $this->id = $id;
        $this->startDate = $startDate;
        $this->duration = $duration;
        $this->isTournament = $isTournament;
        $this->poolTableId = $poolTableId;
        $this->accountId = $accountId;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getStartDate(): DateTimeImmutable
    {
        return $this->startDate;
    }

    public function getDuration(): int
    {
        return $this->duration;
    }

    public function isTournament(): bool
    {
        return $this->isTournament;
    }

    public function getPoolTableId(): int
    {
        return $this->poolTableId;
    }

    public function getAccountId(): int
    {
        return $this->accountId;
    }
}
