<?php

declare(strict_types=1);

namespace models\objects;

use DateTimeImmutable;

class Adhesion extends Data
{
    private int $clubId;
    private int $accountId;
    private DateTimeImmutable $adhesionDate;
    private ?string $adhesionForm; // !!! It's a BYTEA content
    private ?string $adhesionFileName;
    private string $state;
    private bool $isAdmin;
    private bool $isTournament;

    public function __construct(array $params)
    {
        $this->clubId           = $params["clubId"];
        $this->accountId        = $params["accountId"];
        $this->adhesionDate     = $params["adhesionDate"];
        $this->adhesionForm     = $params["adhesionForm"];
        $this->adhesionFileName = $params["adhesionFileName"];
        $this->state            = $params["state"];
        $this->isAdmin          = $params["isAdmin"];
        $this->isTournament     = $params["isTournament"];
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

    public function isAdmin(): bool
    {
        return $this->isAdmin;
    }

    public function isTournament(): bool
    {
        return $this->isTournament;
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

    public function setIsAdmin(bool $isAdmin)
    {
        $this->isAdmin = $isAdmin;
    }

    public function setIsTournament(bool $isTournament)
    {
        $this->isTournament = $isTournament;
    }
}
