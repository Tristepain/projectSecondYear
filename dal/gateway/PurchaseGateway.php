<?php

declare(strict_types=1);

require_once __DIR__ . '/DefaultGateway.php';

class PurchaseGateway extends DefaultGateway
{
    protected string $table = 'purchase';
    protected string $primaryKey = 'purchase_id';
}

?>
