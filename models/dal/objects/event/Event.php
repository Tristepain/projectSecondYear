<?php

declare(strict_types=1);

namespace models\dal\objects\event;

use models\dal\objects\Data;

use DateTimeImmutable;

abstract class Event extends Data
{
    private DateTimeImmutable $startDate;
    private int $duration;

    public function getStartDate(): DateTimeImmutable
    {
        return $this->startDate;
    }

    public function getDuration(): int
    {
        return $this->duration;
    }

    public function setStartDate(DateTimeImmutable $startDate)
    {
        $this->startDate = $startDate;
    }

    public function setDuration(int $duration)
    {
        $this->duration = $duration;
    }
}

?>
