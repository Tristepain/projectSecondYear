<?php

declare(strict_types=1);

namespace models\dal\objects\event;

use models\dal\objects\event\Event;

use DateTimeImmutable;

class Reservation extends Event
{
    private int $id;
    private DateTimeImmutable $startDate;
    private int $duration;
    private bool $isTournament;
    private int $poolTableId;
    private int $accountId;

    public function __construct(array $params)
    {
        $this->id               = $params["id"];
        $this->startDate        = $params["startDate"];
        $this->duration         = $params["duration"];
        $this->isTournament     = $params["isTournament"];
        $this->poolTableId      = $params["poolTableId"];
        $this->accountId        = $params["accountId"];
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

?>
