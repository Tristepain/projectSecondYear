<?php

declare(strict_types=1);

namespace models\gateways;

final class ScheduleGateway extends Gateway
{
    /**
     * Find all schedules.
     * 
     * @return array We return all found schedules.
     */
    public function findAll(): array
    {
        $query = "SELECT * FROM schedule
            ORDER BY schedule_id DESC";

        $this->co->executeQuery($query);

        return $this->co->getResults();
    }

    /**
     * Find the opening hours of every room, sorted by room, day then opening time.
     *
     * @return array We return the schedules, each with its `room_id`.
     */
    public function findAllByRoom(): array
    {
        $query = "SELECT * FROM schedule
            ORDER BY room_id ASC, day_of_week ASC, open_time ASC";

        $this->co->executeQuery($query);

        return $this->co->getResults();
    }
}
