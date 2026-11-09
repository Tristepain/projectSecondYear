<?php

declare(strict_types=1);

namespace models\dal\factory;

use models\dal\objects\Data;

interface IFactory
{
    public static function create(String $type, array $params): Data;
}

?>
