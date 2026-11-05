<?php

declare(strict_types=1);

namespace models\dal\objects;

class Reservation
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

    public function setId(int $id)
    {
        $this->id = $id;
    }

    public function setStartDate(DateTimeImmutable $startDate)
    {
        $this->startDate = $startDate;
    }

    public function setDuration(int $duration)
    {
        $this->duration = $duration;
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
