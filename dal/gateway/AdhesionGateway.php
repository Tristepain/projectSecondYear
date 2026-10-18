<?php

declare(strict_types=1);

require_once __DIR__ . '/DefaultGateway.php';

class AdhesionGateway extends DefaultGateway
{
    protected string $table = 'adhesion';
    protected string $primaryKey = 'adhesion_id';
}

?>
