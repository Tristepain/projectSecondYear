<?php

declare(strict_types=1);

namespace models\dal\objects\event;

use models\dal\objects\event\Event;

use DateTimeImmutable;

class Reservation extends Event
{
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

    public function setIsTournament(bool $isTournament)
    {
        $this->isTournament = $isTournament;
    }

    public function setPoolTableId(int $poolTableId)
    {
        $this->poolTableId = $poolTableId;
    }

    public function setAccountId(int $accountId)
    {
        $this->accountId = $accountId;
    }
}

?>
