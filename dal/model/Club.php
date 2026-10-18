
<?php

declare(strict_types=1);

class Club
{
    private ClubGateway $gateway;

    public function __construct(ClubGateway $gateway)
    {
        $this->gateway = $gateway;
    }

    public function findById(int $id): array|false
    {
        return $this->gateway->findById($id);
    }

    public function findByName(string $name): array|false
    {
        return $this->gateway->findByName($name);
    }

    public function findAll(): array
    {
        return $this->gateway->findAll();
    }

    public function create(string $name): int
    {
        return $this->gateway->create($name);
    }

    public function deleteById(): bool
    {
        return $this->gateway->deleteByID($id);
    }

    public function updateName(int $id, string $name): bool
    {
        return $this->gateway->updateName($id, $name);
    }
}

?>
