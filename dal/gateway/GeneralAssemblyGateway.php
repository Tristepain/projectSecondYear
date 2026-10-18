<?php

declare(strict_types=1);

require_once __DIR__ . '/DefaultGateway.php';

class GeneralAssemblyGateway extends DefaultGateway
{
    protected string $table = 'general_assembly';
    protected string $primaryKey = 'general_assembly_id';
}

?>
