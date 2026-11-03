<?php

declare(strict_types=1);

namespace dal\gateways;

abstract class Gateway {
    protected Connection $co;

    public function __construct(Connection $connection)
    {
        $this->co = $connection;
    }
}

?>
