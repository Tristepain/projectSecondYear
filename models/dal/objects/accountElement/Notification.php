<?php

declare(strict_types=1);

namespace models\dal\objects\accountElement;

use models\dal\objects\accountElement\AccountElement;

use DateTimeImmutable;

class Notification extends AccountElement
{
    private ?string $description;
    private DateTimeImmutable $notificationDate;
    private bool $isRead;

    public function __construct(array $params)
    {
        $this->id               = $params["id"];
        $this->description      = $params["description"];
        $this->notificationDate = $params["notificationDate"];
        $this->isRead           = $params["isRead"];
        $this->accountId        = $params["accountId"];
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getNotificationDate(): DateTimeImmutable
    {
        return $this->notificationDate;
    }

    public function isRead(): bool
    {
        return $this->isRead;
    }

    public function setDescription(?string $description)
    {
        $this->description = $description;
    }

    public function setNotificationDate(DateTimeImmutable $notificationDate)
    {
        $this->notificationDate = $notificationDate;
    }

    public function setIsRead(bool $isRead)
    {
        $this->isRead = $isRead;
    }
}

?>
