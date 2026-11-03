<?php

declare(strict_types=1);

namespace dal\gateways;

abstract class Gateway
{
    protected Connection $co;

    public function __construct(Connection $connection)
    {
        $this->co = $connection;
    }

    abstract public function findById(int $id): array;

    abstract public function findAll(): array;

    abstract public function deleteById(int $id): bool;
}

?>
