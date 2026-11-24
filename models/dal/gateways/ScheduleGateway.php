<?php

declare(strict_types=1);

namespace models\dal\gateways;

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
}
