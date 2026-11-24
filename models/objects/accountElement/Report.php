<?php

declare(strict_types=1);

namespace models\objects\accountElement;

use DateTimeImmutable;

class Report extends AccountElement
{
    private ?string $description;
    private DateTimeImmutable $reportDate;
    private DateTimeImmutable $updateDate;
    private string $state;
    private int $poolTableId;
    private int $accountId;

    public function __construct(array $params)
    {
        $this->id           = $params["id"];
        $this->description  = $params["description"];
        $this->reportDate   = $params["reportDate"];
        $this->updateDate   = $params["updateDate"];
        $this->state        = $params["state"];
        $this->poolTableId  = $params["poolTableId"];
        $this->accountId    = $params["accountId"];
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
}
