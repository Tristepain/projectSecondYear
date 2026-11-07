<?php

declare(strict_types=1);

namespace models\dal\database\accountElement;

use models\dal\database\accountElement\AccountElement;
use DateTimeImmutable;

class Adhesion extends AccountElement
{
    private int $clubId;
    private int $accountId;
    private DateTimeImmutable $adhesionDate;
    private ?string $adhesionForm; // !!! It's a BYTEA content
    private ?string $adhesionFileName;
    private string $state;

    /*public function __construct(
        int $clubId,
        int $accountId,
        DateTimeImmutable $adhesionDate,
        ?string $adhesionForm,
        ?string $adhesionFileName,
        string $state = 'pending'
    ) {
        $this->clubId = $clubId;
        $this->accountId = $accountId;
        $this->adhesionDate = $adhesionDate;
        $this->adhesionForm = $adhesionForm;
        $this->adhesionFileName = $adhesionFileName;
        $this->state = $state;
    }*/

    public function __construct(
        array $params
    ) {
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
}
