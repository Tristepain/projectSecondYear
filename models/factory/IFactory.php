<?php

declare(strict_types=1);

namespace models\factory;

use models\objects\Data;

interface IFactory
{
    public static function create(String $type, array $params): Data;
}
