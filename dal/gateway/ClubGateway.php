
<?php

declare(strict_types=1);

require_once __DIR__ . '/DefaultGateway.php';

class ClubGateway extends DefaultGateway
{
    protected string $table = 'club';
    protected string $primaryKey = 'club_id';

    /**
     * Create a new club.
     * 
     * @param string $name It is the name of the created row.
     * 
     * @return int It is the ID of the created row.
     */
    public function create(string $name): int
    {
        $sql = "INSERT INTO club (name)
                VALUES (:name)
                RETURNING club_id";

        $stmt = $this->execute($sql, [
            'name' => trim($name),
        ]);

        $result = (int) $stmt->fetchColumn();

        return $result;
    }

    /**
     * Change the name of a existing club.
     * 
     * @param int $id It is the ID of the club that we want to change the name.
     * @param string $name It is the new name of the club.
     * 
     * @return bool If the name has been updated we return `true`, else we return `false`.
     */
    public function updateName(int $id, string $name): bool
    {
        $sql = "UPDATE club
                SET name = :name
                WHERE club_id = :id";

        $stmt = $this->execute($sql, [
            'name' => trim($name),
            'id' => $id,
        ]);

        $result = $stmt->rowCount() > 0;

        return $result;
    }

    /**
     * Find a club with its name.
     * 
     * @param string $name It is the name of the club that we are looking for.
     * 
     * @return array|false If the club is found, we return its row, else we return `false`.
     */
    public function findByName(string $name): array|false
    {
        $sql = "SELECT *
                FROM club
                WHERE name LIKE :name
                ORDER BY name";

        $result = $this->execute($sql, [
            'name' => '%' . trim($name) . '%',
        ])->fetchAll();

        return $result;
    }
}

?>
