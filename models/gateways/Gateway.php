<?php

declare(strict_types=1);

namespace models\gateways;

use models\connection\Connection;

abstract class Gateway
{
    protected Connection $co;

    public function __construct()
    {
        $this->co = Connection::getInstance();
    }
}
