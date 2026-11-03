<?php

declare(strict_types=1);

namespace models\database;

class Notification
{
    private int $id;
    private ?string $description;
    private DateTimeImmutable $notificationDate;
    private bool $isRead;
    private int $accountId;

    public function __construct(
        int $id,
        ?string $description,
        DateTimeImmutable $notificationDate,
        bool $isRead = false,
        int $accountId
    ) {
        $this->id = $id;
        $this->description = $description;
        $this->notificationDate = $notificationDate;
        $this->isRead = $isRead;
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

    public function getNotificationDate(): DateTimeImmutable
    {
        return $this->notificationDate;
    }

    public function getAccountId(): int
    {
        return $this->accountId;
    }

    public function isRead(): bool
    {
        return $this->isRead;
    }
}
