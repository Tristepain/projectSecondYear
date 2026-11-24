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
     * Delete a reservation with its ID.
     * 
     * @param int $id It is the ID of the reservation that we want to delete.
     * 
     * @return bool If the reservation is deleted, we return `true`, else we return `false`.
     */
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
        $format = 'Y-m-d H:i:s';

        $query = "SELECT * FROM reservation
            WHERE pool_table_id = :pool_table_id
                AND start_date < :end
                AND DATE_ADD(start_date, INTERVAL duration MINUTE) > :start";

        $this->co->executeQuery($query, [
            ':pool_table_id' => [$poolTableId, PDO::PARAM_INT],
            ':start' => [$start->format($format), PDO::PARAM_STR],
            ':end' => [$end->format($format), PDO::PARAM_STR]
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

    // Tournament
    // A tournament is the group of reservations flagged `is_tournament` that share the same organizer,
    // start date and duration, one reservation per table. It is identified by its first reservation ID.

    /**
     * Columns describing a tournament, computed from the reservations of its group.
     */
    private const TOURNAMENT_COLUMNS = "MIN(r.reservation_id) AS tournament_id,
            r.account_id,
            a.first_name,
            a.last_name,
            r.start_date,
            r.duration,
            STRING_AGG(pt.number::text, ', ' ORDER BY pt.number) AS table_numbers";

    private const TOURNAMENT_SOURCE = "FROM reservation r
            JOIN account a ON a.account_id = r.account_id
            JOIN pool_table pt ON pt.pool_table_id = r.pool_table_id";

    private const TOURNAMENT_GROUP = "GROUP BY r.account_id, a.first_name, a.last_name, r.start_date, r.duration";

    /**
     * Find the tournaments that have not started yet.
     *
     * @return array We return the upcoming tournaments, the soonest first.
     */
    public function findUpcomingTournaments(): array
    {
        $query = "SELECT " . self::TOURNAMENT_COLUMNS . "
            " . self::TOURNAMENT_SOURCE . "
            WHERE r.is_tournament AND r.start_date > NOW()
            " . self::TOURNAMENT_GROUP . "
            ORDER BY r.start_date ASC";

        $this->co->executeQuery($query);

        return $this->co->getResults();
    }

    /**
     * Find a tournament with its ID.
     *
     * @param int $tournamentId It is the ID of the tournament, or of any of its reservations.
     *
     * @return ?array We return the tournament, or `null` if no tournament has this ID.
     */
    public function findTournamentById(int $tournamentId): ?array
    {
        $query = "SELECT " . self::TOURNAMENT_COLUMNS . "
            " . self::TOURNAMENT_SOURCE . "
            JOIN reservation target ON target.reservation_id = :id
                AND target.is_tournament
                AND target.account_id = r.account_id
                AND target.start_date = r.start_date
                AND target.duration = r.duration
            WHERE r.is_tournament
            " . self::TOURNAMENT_GROUP;

        $this->co->executeQuery($query, [':id' => [$tournamentId, PDO::PARAM_INT]]);

        return $this->co->getResults()[0] ?? null;
    }

    /**
     * Find, among the given pool tables, the ones already reserved during a period.
     *
     * @param array $poolTableIds It is the IDs of the pool tables to check; it must not be empty.
     * @param \DateTimeImmutable $startDate It is the start of the period.
     * @param int $duration It is the length of the period, in minutes.
     *
     * @return array We return the numbers of the pool tables already reserved, without duplicates.
     */
    public function findBusyTableNumbers(array $poolTableIds, \DateTimeImmutable $startDate, int $duration): array
    {
        $placeholders = [];
        $parameters = [];

        foreach (array_values($poolTableIds) as $index => $poolTableId) {
            $placeholders[] = ":pool_table_id$index";
            $parameters[":pool_table_id$index"] = [$poolTableId, PDO::PARAM_INT];
        }

        $query = "SELECT DISTINCT pt.number
            FROM reservation r
            JOIN pool_table pt ON pt.pool_table_id = r.pool_table_id
            WHERE r.pool_table_id IN (" . implode(', ', $placeholders) . ")
                AND r.start_date < :end_date
                AND r.start_date + r.duration * INTERVAL '1 minute' > :start_date
            ORDER BY pt.number";

        $parameters[':start_date'] = [$startDate->format('Y-m-d H:i:s'), PDO::PARAM_STR];
        $parameters[':end_date'] = [$startDate->modify("+$duration minutes")->format('Y-m-d H:i:s'), PDO::PARAM_STR];

        $this->co->executeQuery($query, $parameters);

        return array_column($this->co->getResults(), 'number');
    }

    /**
     * Insert a tournament: one tournament reservation per pool table, all or nothing.
     *
     * @param int $accountId It is the ID of the organizer account.
     * @param \DateTimeImmutable $startDate It is the start date of the tournament.
     * @param int $duration It is the duration of the tournament, in minutes.
     * @param array $poolTableIds It is the IDs of the pool tables used by the tournament.
     *
     * @return int We return the ID of the new tournament.
     *
     * @throws \Throwable If a reservation can't be inserted; no reservation is kept in that case.
     */
    public function insertTournament(int $accountId, \DateTimeImmutable $startDate, int $duration, array $poolTableIds): int
    {
        $this->co->beginTransaction();

        try {
            $reservationIds = [];

            foreach ($poolTableIds as $poolTableId) {
                $reservationIds[] = $this->insert($startDate, $duration, true, $poolTableId, $accountId);
            }

            $this->co->commit();
        } catch (\Throwable $exception) {
            $this->co->rollBack();
            throw $exception;
        }

        return min($reservationIds);
    }

    /**
     * Delete a tournament with all its reservations.
     *
     * @param int $tournamentId It is the ID of the tournament.
     *
     * @return bool We return `true` if reservations were deleted, `false` if no tournament has this ID.
     */
    public function deleteTournament(int $tournamentId): bool
    {
        $query = "DELETE FROM reservation r
            USING reservation target
            WHERE target.reservation_id = :id
                AND target.is_tournament
                AND r.is_tournament
                AND r.account_id = target.account_id
                AND r.start_date = target.start_date
                AND r.duration = target.duration
            RETURNING r.reservation_id";

        $this->co->executeQuery($query, [':id' => [$tournamentId, PDO::PARAM_INT]]);

        return $this->co->getResults() !== [];
    }
}
