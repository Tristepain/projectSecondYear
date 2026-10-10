<?php

class UserGatewayStub implements UserGatewayInterface
{
    private string $jsonFilePath;

    public function __construct(string $jsonFilePath = './DAL/stub/users.json')
    {
        $this->jsonFilePath = $jsonFilePath;
    }

    public function readData(): array
    {
        $content = file_get_contents($this->jsonFilePath);
        $data = json_decode($content, true);
        return is_array($data) ? $data : [];
    }

    public function writeData(array $data): void
    {
        file_put_contents(
            $this->jsonFilePath,
            json_encode(array_values($data), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            LOCK_EX
        );
    }

    private function toUser(array $row): User
    {
        return new User(
            (int) $row['id'],
            $row['firstName'],
            $row['email'],
            $row['role'] ?? 'Sous-utilisateur',
            $row['status'] ?? 'valid'   // une entrée sans statut est considérée comme déjà validée
        );
    }

    public function findAll(): array
    {
        return array_map(fn(array $row) => $this->toUser($row), $this->readData());
    }

    public function findById(int $id): ?User
    {
        foreach ($this->readData() as $row) {
            if ((int) $row['id'] === $id) {
                return $this->toUser($row);
            }
        }
        return null;
    }

    public function insert(User $user): int
    {
        $users = $this->readData();
        $newId = empty($users) ? 1 : max(array_column($users, 'id')) + 1;

        $users[] = [
            'id'        => $newId,
            'firstName' => $user->getFirstName(),
            'email'     => $user->getEmail(),
            'role'      => $user->getRole(),
            'status'    => $user->getStatus(),
        ];
        $this->writeData($users);

        return $newId;
    }

    public function update(User $user): bool
    {
        $users = $this->readData();

        foreach ($users as &$row) {
            if ((int) $row['id'] === $user->getId()) {
                $row['firstName'] = $user->getFirstName();
                $row['email']     = $user->getEmail();
                $row['role']      = $user->getRole();
                $row['status']    = $user->getStatus();
                unset($row);
                $this->writeData($users);
                return true;
            }
        }
        unset($row);

        return false;
    }

    public function delete(int $id): bool
    {
        $users = $this->readData();
        $remaining = array_filter($users, fn(array $row) => (int) $row['id'] !== $id);

        if (count($remaining) === count($users)) {
            return false;
        }
        $this->writeData($remaining);
        return true;
    }

    public function validate(int $id): bool
    {
        $users = $this->readData();

        foreach ($users as $key => $row) {
            if ((int) $row['id'] === $id) {
                $row['status']      = 'valid';
                $row['role']        = 'Utilisateur';
                $row['validatedAt'] = date('Y-m-d H:i:s');

                unset($users[$key]);
                $users[] = $row;            // remis à la fin de la liste
                $this->writeData($users);
                return true;
            }
        }
        return false;
    }
}

?>