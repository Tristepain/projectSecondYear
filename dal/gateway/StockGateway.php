<?php

declare(strict_types=1);

require_once __DIR__ . '/DefaultGateway.php';

class StockGateway extends DefaultGateway
{
    protected string $table = 'stock';
    protected string $primaryKey = 'stock_id';
}

?>
