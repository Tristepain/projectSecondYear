<?php

declare(strict_types=1);

require_once __DIR__ . '/DefaultGateway.php';

class NotificationGateway extends DefaultGateway
{
    protected string $table = 'notification';
    protected string $primaryKey = 'notification_id';
}

?>
