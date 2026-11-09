<?php

declare(strict_types=1);

namespace models\dal\objects\accountElement;

use models\dal\objects\accountElement\AccountElement;

use DateTimeImmutable;

class Notification extends AccountElement
{
    private int $id;
    private ?string $description;
    private DateTimeImmutable $notificationDate;
    private bool $isRead;
    private int $accountId;

    public function __construct(array $params)
    {
        $this->id               = $params["id"];
        $this->description      = $params["description"];
        $this->notificationDate = $params["notificationDate"];
        $this->isRead           = $params["isRead"];
        $this->accountId        = $params["accountId"];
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

?>
