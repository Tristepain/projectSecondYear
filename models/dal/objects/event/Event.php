<?php

declare(strict_types=1);

namespace models\dal\objects\event;

use models\dal\objects\Data;

use DateTimeImmutable;

abstract class Event extends Data
{
    abstract public function getStartDate(): DateTimeImmutable;

    abstract public function getDuration(): int;
}

?>
