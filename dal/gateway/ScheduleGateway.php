<?php

declare(strict_types=1);

require_once __DIR__ . '/DefaultGateway.php';

class ScheduleGateway extends DefaultGateway
{
    protected string $table = 'schedule';
    protected string $primaryKey = 'schedule_id';
}

?>
