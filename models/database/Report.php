<?php

declare(strict_types=1);

namespace models\database;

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
}
