<?php

declare(strict_types=1);

namespace models\dal\objects\accountElement;

use models\dal\objects\Data;
use models\dal\objects\accountElement\AccountElement;

use DateTimeImmutable;

class Adhesion extends AccountElement
{
    private int $clubId;
    private int $accountId;
    private DateTimeImmutable $adhesionDate;
    private ?string $adhesionForm; // !!! It's a BYTEA content
    private ?string $adhesionFileName;
    private string $state;

    public function __construct(array $params)
    {
        $this->clubId           = $params["clubId"];
        $this->accountId        = $params["accountId"];
        $this->adhesionDate     = $params["adhesionDate"];
        $this->adhesionForm     = $params["adhesionForm"];
        $this->adhesionFileName = $params["adhesionFileName"];
        $this->state            = $params["state"];
    }

    public function getClubId(): int
    {
        return $this->clubId;
    }

    public function getAccountId(): int
    {
        return $this->accountId;
    }

    public function getAdhesionDate(): DateTimeImmutable
    {
        return $this->adhesionDate;
    }

    public function getAdhesionForm(): ?string
    {
        return $this->adhesionForm;
    }

    public function getAdhesionFileName(): ?string
    {
        return $this->adhesionFileName;
    }

    public function getState(): string
    {
        return $this->state;
    }

    public function setClubId(int $clubId)
    {
        $this->clubId = $clubId;
    }

    public function setAccountId(int $accountId)
    {
        $this->accountId = $accountId;
    }

    public function setAdhesionDate(DateTimeImmutable $adhesionDate)
    {
        $this->adhesionDate = $adhesionDate;
    }

    public function setAdhesionForm(?string $adhesionForm)
    {
        $this->adhesionForm = $adhesionForm;
    }

    public function setAdhesionFileName(?string $adhesionFileName)
    {
        $this->adhesionFileName = $adhesionFileName;
    }

    public function setState(string $state)
    {
        $this->state = $state;
    }
}

?>
