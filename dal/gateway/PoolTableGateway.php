<?php

declare(strict_types=1);

require_once __DIR__ . '/DefaultGateway.php';

class PoolTableGateway extends DefaultGateway
{
    protected string $table = 'pool_table';
    protected string $primaryKey = 'pool_table_id';
}

?>
