<?php

declare(strict_types=1);

namespace models\dal\objects\accountElement;

use models\dal\objects\accountElement\AccountElement;

use DateTimeImmutable;

class Report extends AccountElement
{
    private int $id;
    private ?string $description;
    private DateTimeImmutable $reportDate;
    private string $state;
    private int $poolTableId;
    private int $accountId;

    public function __construct(array $params)
    {
        $this->id           = $params["id"];
        $this->description  = $params["description"];
        $this->reportDate   = $params["reportDate"];
        $this->state        = $params["state"];
        $this->poolTableId  = $params["poolTableId"];
        $this->accountId    = $params["accountId"];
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

?>
