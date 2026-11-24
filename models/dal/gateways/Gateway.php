<?php

declare(strict_types=1);

namespace models\dal\gateways;

use models\dal\connection\Connection;

abstract class Gateway
{
    protected Connection $co;

    public function __construct()
    {
        $this->co = Connection::getInstance();
    }
}
