<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';

class ClubGateway
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Find a club with its ID.
     * 
     * @param int $id It is the ID of the club that we are looking for.
     * 
     * @return array|false If the club is found, we return its row, else we return `false`.
     */
    public function findById(int $id) : array|false
    {
        $query = "SELECT * FROM club
            WHERE club_id = :id";

        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    /**
     * Find all clubs.
     * 
     * @return array We return all found clubs.
     */
    public function findAll() : array
    {
        $query = "SELECT * FROM club
            ORDER BY club_id DESC";

        return $this->db->query($query)->fetchAll();
    }

    /**
     * Delete an element with its ID.
     * 
     * @param int $id It is the ID of the element that we want to delete.
     * 
     * @return bool If the element is deleted, we return `true`, else we return `false`.
     */
    public function deleteById(int $id) : bool
    {
        $query = "DELETE FROM club
            WHERE club_id = :id";

        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }

    /**
     * Create a new club.
     * 
     * @param string $name It is the name of the created row.
     * 
     * @return int It is the ID of the created row.
     */
    public function create(string $name) : int
    {
        $sql = "INSERT INTO club (name)
            VALUES (:name)
            RETURNING club_id";

        $stmt = $this->execute($sql, [
            'name' => trim($name),
        ]);

        return (int) $stmt->fetchColumn();
    }

    /**
     * Change the name of a existing club.
     * 
     * @param int $id It is the ID of the club that we want to change the name.
     * @param string $name It is the new name of the club.
     * 
     * @return bool If the name has been updated we return `true`, else we return `false`.
     */
    public function updateName(int $id, string $name) : bool
    {
        $sql = "UPDATE club
            SET name = :name
            WHERE club_id = :id";

        $stmt = $this->execute($sql, [
            'name' => trim($name),
            'id' => $id,
        ]);

        return $stmt->rowCount() > 0;
    }

    /**
     * Find a club with its name.
     * 
     * @param string $name It is the name of the club that we are looking for.
     * 
     * @return array|false If the club is found, we return its row, else we return `false`.
     */
    public function findByName(string $name) : array|false
    {
        $sql = "SELECT *
            FROM club
            WHERE name LIKE :name
            ORDER BY name";

        return $this->execute($sql, [
            'name' => '%' . trim($name) . '%',
        ])->fetchAll();
    }
}

?>
