<?php

declare(strict_types=1);

require_once __DIR__ . '/DefaultGateway.php';

class ReportGateway extends DefaultGateway
{
    protected string $table = 'report';
    protected string $primaryKey = 'report_id';
}

?>
