<?php

declare(strict_types=1);

namespace models\dal\objects;

class Adhesion
{
    private int $clubId;
    private int $accountId;
    private DateTimeImmutable $adhesionDate;
    private ?string $adhesionForm; // !!! It's a BYTEA content
    private ?string $adhesionFileName;
    private string $state;

    public function __construct(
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
