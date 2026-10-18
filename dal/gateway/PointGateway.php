<?php

declare(strict_types=1);

require_once __DIR__ . '/DefaultGateway.php';

class PointGateway extends DefaultGateway
{
    protected string $table = 'point';
    protected string $primaryKey = 'point_id';
}

?>
