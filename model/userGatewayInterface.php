<?php

interface UserGatewayInterface
{
    public function findAll(): array;
    public function findById(int $id): ?User;
    public function insert(User $user): int;
    public function update(User $user): bool;
    public function delete(int $id): bool;
    public function validate(int $id): bool;
}

?>
