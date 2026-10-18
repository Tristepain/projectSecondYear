<?php

declare(strict_types=1);

require_once __DIR__ . '/DefaultGateway.php';

class AccountGateway extends DefaultGateway
{
    protected string $table = 'account';
    protected string $primaryKey = 'account_id';
}
