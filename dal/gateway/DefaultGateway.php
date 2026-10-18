
<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';

abstract class DefaultGateway
{
    protected PDO $db;
    protected string $table;
    protected string $primaryKey;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Find an element with its ID.
     * 
     * @param int $id It is the ID of the element that we are looking for.
     * 
     * @return array|false If the element is found, we return its row, else we return `false`.
     */
    public function findById(int $id): array|false
    {
        $query = "SELECT * FROM {$this->table}
                WHERE {$this->primaryKey} = :id";

        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);

        $result = $stmt->fetch();

        return $result;
    }

    /**
     * Find all elements.
     * 
     * @return array|false We return all found elements.
     */
    public function findAll(): array
    {
        $query = "SELECT * FROM {$this->table}
                ORDER BY {$this->primaryKey} DESC";

        $result = $this->db->query($query)->fetchAll();

        return $result;
    }

    /**
     * Delete an element with its ID.
     * 
     * @param int $id It is the ID of the element that we want to delete.
     * 
     * @return array|false If the element is deleted, we return `true`, else we return `false`.
     */
    public function deleteById(int $id): bool
    {
        $query = "DELETE FROM {$this->table}
                WHERE {$this->primaryKey} = :id";

        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);

        $result = $stmt->rowCount() > 0;

        return $result;
    }
}

?>
