<?php

declare(strict_types=1);

namespace models\dal\objects;

class Report
{
    private int $id;
    private ?string $description;
    private DateTimeImmutable $reportDate;
    private string $state;
    private int $poolTableId;
    private int $accountId;

    public function __construct(
        int $id,
        ?string $description,
        DateTimeImmutable $reportDate,
        string $state,
        int $poolTableId,
        int $accountId
    ) {
        $this->id = $id;
        $this->description = $description;
        $this->reportDate = $reportDate;
        $this->state = $state;
        $this->poolTableId = $poolTableId;
        $this->accountId = $accountId;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getReportDate(): DateTimeImmutable
    {
        return $this->reportDate;
    }

    public function getState(): string
    {
        return $this->state;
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

    public function setDescription(?string $description)
    {
        $this->description = $description;
    }

    public function setReportDate(DateTimeImmutable $reportDate)
    {
        $this->reportDate = $reportDate;
    }

    public function setState(string $state)
    {
        $this->state = $state;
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
