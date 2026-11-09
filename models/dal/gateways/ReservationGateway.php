<?php

declare(strict_types=1);

namespace models\dal\gateways;

use PDO;

final class ReservationGateway extends Gateway
{
    /**
     * Find a reservation with its ID.
     * 
     * @param int $id It is the ID of the reservation that we are looking for.
     * 
     * @return array We return the found row, otherwise an empty array.
     */
    public function findById(int $id): array
    {
        $query = "SELECT * FROM reservation
            WHERE reservation_id = :id";

        $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);

        return $this->co->getResults();
    }

    /**
     * Find all reservations.
     * 
     * @return array We return all found reservations.
     */
    public function findAll(): array
    {
        $query = "SELECT * FROM reservation
            ORDER BY reservation_id DESC";

        $this->co->executeQuery($query);

        return $this->co->getResults();
    }

    /**
     * Delete a reservation with its ID.
     * 
     * @param int $id It is the ID of the reservation that we want to delete.
     * 
     * @return bool If the reservation is deleted, we return `true`, else we return `false`.
     */
    /**
     * Find every reservation made by a given account.
     *
     * @param int $accountId It is the ID of the account that we are looking for.
     *
     * @return array We return the reservations of the account.
     */
    public function findByUser(int $accountId): array
    {
        $query = "SELECT * FROM reservation
            WHERE account_id = :account_id
            ORDER BY start_date DESC";

        $this->co->executeQuery($query, [':account_id' => [$accountId, PDO::PARAM_INT]]);

        return $this->co->getResults();
    }

    /**
     * Find the reservations of a given pool table on a given day.
     *
     * @param int $poolTableId It is the ID of the pool table.
     * @param string $date It is the day we look at, in `Y-m-d` format.
     *
     * @return array We return the reservations of the day.
     */
    public function findByTableAndDate(int $poolTableId, string $date): array
    {
        $query = "SELECT * FROM reservation
            WHERE pool_table_id = :pool_table_id
                AND DATE(start_date) = :date
            ORDER BY start_date ASC";

        $this->co->executeQuery($query, [
            ':pool_table_id' => [$poolTableId, PDO::PARAM_INT],
            ':date' => [$date, PDO::PARAM_STR]
        ]);

        return $this->co->getResults();
    }

    /**
     * Find the reservations of a given pool table that overlap a given period.
     *
     * @param int $poolTableId It is the ID of the pool table.
     * @param \DateTimeImmutable $start It is the start of the checked period.
     * @param int $duration It is the duration of the checked period, in minutes.
     *
     * @return array We return the overlapping reservations.
     */
    public function findOverlapping(int $poolTableId, \DateTimeImmutable $start, int $duration): array
    {
        $end = $start->modify('+' . $duration . ' minutes');

        $query = "SELECT * FROM reservation
            WHERE pool_table_id = :pool_table_id
                AND start_date < :end
                AND DATE_ADD(start_date, INTERVAL duration MINUTE) > :start";

        $this->co->executeQuery($query, [
            ':pool_table_id' => [$poolTableId, PDO::PARAM_INT],
            ':start' => [$start->format('Y-m-d H:i:s'), PDO::PARAM_STR],
            ':end' => [$end->format('Y-m-d H:i:s'), PDO::PARAM_STR]
        ]);

        return $this->co->getResults();
    }

    /**
     * Find all reservations, enriched with the pool table number and the
     * account name, usable to render the calendar.
     *
     * @return array We return the enriched reservations.
     */
    public function findForCalendar(): array
    {
        $query = "SELECT r.*, pt.number AS table_number, a.first_name, a.last_name
            FROM reservation r
            LEFT JOIN pool_table pt ON pt.pool_table_id = r.pool_table_id
            LEFT JOIN account a ON a.account_id = r.account_id
            ORDER BY r.start_date ASC";

        $this->co->executeQuery($query);

        return $this->co->getResults();
    }

    /**
     * Find reservations matching a set of filters used by the search bar.
     *
     * Supported filters (all optional) :
     *   - `table_id` : only the reservations of this pool table.
     *   - `date`     : only the reservations of this day (`Y-m-d`).
     *   - `user_id`  : only the reservations of this account.
     *   - `search`   : free text, matched against the table number, the room
     *                  name or the account name. It also accepts `table=X`
     *                  to target a table by its number.
     *
     * @param array $filters The filters to apply.
     *
     * @return array We return the matching reservations.
     */
    public function findByFilters(array $filters = []): array
    {
        $conditions = [];
        $parameters = [];

        if (isset($filters['table_id']) && $filters['table_id'] !== null && $filters['table_id'] !== '') {
            $conditions[] = 'r.pool_table_id = :table_id';
            $parameters[':table_id'] = [(int) $filters['table_id'], PDO::PARAM_INT];
        }

        if (isset($filters['date']) && $filters['date'] !== null && $filters['date'] !== '') {
            $conditions[] = 'DATE(r.start_date) = :date';
            $parameters[':date'] = [$filters['date'], PDO::PARAM_STR];
        }

        if (isset($filters['user_id']) && $filters['user_id'] !== null && $filters['user_id'] !== '') {
            $conditions[] = 'r.account_id = :user_id';
            $parameters[':user_id'] = [(int) $filters['user_id'], PDO::PARAM_INT];
        }

        if (isset($filters['search']) && $filters['search'] !== null && trim((string) $filters['search']) !== '') {
            $search = trim((string) $filters['search']);

            // Syntaxe « table=N » : cible une table précise par son numéro.
            if (preg_match('/^table\s*=\s*([0-9]+)$/i', $search, $matches) === 1) {
                $conditions[] = 'pt.number = :search_table';
                $parameters[':search_table'] = [(int) $matches[1], PDO::PARAM_INT];
            } else {
                $conditions[] = '(pt.number LIKE :search
                    OR a.first_name LIKE :search
                    OR a.last_name LIKE :search
                    OR room.name LIKE :search)';
                $parameters[':search'] = ['%' . $search . '%', PDO::PARAM_STR];
            }
        }

        $where = count($conditions) > 0 ? 'WHERE ' . implode(' AND ', $conditions) : '';

        $query = "SELECT r.*, pt.number AS table_number, a.first_name, a.last_name, room.name AS room_name
            FROM reservation r
            LEFT JOIN pool_table pt ON pt.pool_table_id = r.pool_table_id
            LEFT JOIN account a ON a.account_id = r.account_id
            LEFT JOIN room ON room.room_id = pt.room_id
            $where
            ORDER BY r.start_date DESC";

        $this->co->executeQuery($query, $parameters);

        return $this->co->getResults();
    }

    /**
     * Insert a new reservation.
     *
     * @param \DateTimeImmutable $startDate It is the start date of the reservation.
     * @param int $duration It is the duration of the reservation, in minutes.
     * @param bool $isTournament Whether the reservation is a tournament.
     * @param int $poolTableId It is the ID of the pool table.
     * @param int $accountId It is the ID of the account that made the reservation.
     *
     * @return int We return the ID of the inserted reservation.
     */
    public function insert(
        \DateTimeImmutable $startDate,
        int $duration,
        bool $isTournament,
        int $poolTableId,
        int $accountId
    ): int {
        $query = "INSERT INTO reservation (start_date, duration, is_tournament, pool_table_id, account_id)
            VALUES (:start_date, :duration, :is_tournament, :pool_table_id, :account_id)";

        $this->co->executeQuery($query, [
            ':start_date' => [$startDate->format('Y-m-d H:i:s'), PDO::PARAM_STR],
            ':duration' => [$duration, PDO::PARAM_INT],
            ':is_tournament' => [$isTournament, PDO::PARAM_BOOL],
            ':pool_table_id' => [$poolTableId, PDO::PARAM_INT],
            ':account_id' => [$accountId, PDO::PARAM_INT]
        ]);

        return (int) $this->co->lastInsertId();
    }
    public function delete(int $id): bool
    {
        $query = "DELETE FROM reservation
            WHERE reservation_id = :id";

        return $this->co->executeQuery($query, [':id' => [$id, PDO::PARAM_INT]]);
    }
}

?>
