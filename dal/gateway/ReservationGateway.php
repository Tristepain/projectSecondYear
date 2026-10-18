<?php

declare(strict_types=1);

require_once __DIR__ . '/DefaultGateway.php';

class ReservationGateway extends DefaultGateway
{
    protected string $table = 'reservation';
    protected string $primaryKey = 'reservation_id';
}

?>
