<?php

interface UserGatewayInterface
{
    public function findAll(): array;          // tableau de User, dans l'ordre d'affichage
    public function findById(int $id): ?User;
    public function insert(User $user): int;
    public function update(User $user): bool;
    public function delete(int $id): bool;
    public function validate(int $id): bool;   // passe en "valid" et place l'adhérent en fin de liste
}

?>