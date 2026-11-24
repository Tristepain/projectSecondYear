<?php

declare(strict_types=1);

namespace models\gateways;

use PDO;

final class PointGateway extends Gateway
{
    /**
     * Find all points.
     * 
     * @return array We return all found points.
     */
    public function findAll(): array
    {
        $query = "SELECT * FROM point
            ORDER BY point_id DESC";

        $this->co->executeQuery($query);

        return $this->co->getResults();
    }

    /**
     * Find the points of every room, sorted by room then by number (outline order).
     *
     * @return array We return the points, each with its `room_id`.
     */
    public function findAllByRoom(): array
    {
        $query = "SELECT * FROM point
            ORDER BY room_id ASC, number ASC, point_id ASC";

        $this->co->executeQuery($query);

        return $this->co->getResults();
    }

    /**
     * Delete a point with its ID.
     * 
     * @param int $id It is the ID of the point that we want to delete.
     * 
     * @return bool If the point is deleted, we return `true`, else we return `false`.
     */
    public function delete(int $id): bool
    {
        $query = "DELETE FROM point
            WHERE point_id = :id";

        return $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);
    }
}
