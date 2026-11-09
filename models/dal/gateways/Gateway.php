<?php

declare(strict_types=1);

namespace models\dal\gateways;

use models\dal\connection\Connection;

abstract class Gateway
{
    protected Connection $co;

    public function __construct(?Connection $connection = null)
    {
        $this->co = $connection ?? Connection::getInstance();
    }

    abstract public function findById(int $id): array;

    abstract public function findAll(): array;

    abstract public function delete(int $id): bool;
}

?>
