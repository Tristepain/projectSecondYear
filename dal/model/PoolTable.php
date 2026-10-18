
<?php

declare(strict_types=1);

class PoolTable
{
    private PoolTableGateway $gateway;

    public function __construct(PoolTableGateway $gateway)
    {
        $this->gateway = $gateway;
    }

    public function findById(int $id): array|false
    {
        return $this->gateway->findById($id);
    }

    public function findAll(): array
    {
        return $this->gateway->findAll();
    }

    public function deleteById(): bool
    {
        return $this->gateway->deleteByID($id);
    }
}

?>
