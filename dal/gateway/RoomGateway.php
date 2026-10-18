<?php

declare(strict_types=1);

require_once __DIR__ . '/DefaultGateway.php';

class RoomGateway extends DefaultGateway
{
    protected string $table = 'room';
    protected string $primaryKey = 'room_id';
}

?>
