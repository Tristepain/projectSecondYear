<?php

namespace Models\Dal\Database\Event;

use Models\Dal\Database\Data;
use DateTimeImmutable;

abstract class Event extends Data{
    private DateTimeImmutable $startDate;
    private int $duration;

    private string $name;



    public function getStartDate(): DateTimeImmutable
    {
        return $this->startDate;
    }
    public function getDuration(): int
    {
        return $this->duration;
    }
    public function getTitre(): string
    {
        return $this->name;
    }
}


?>