<?php

declare(strict_types=1);

namespace models\dal\factory;

use models\Dal\Database\Data;

interface IFactory{
    public static function create(String $type, array $params): Data;

}




?>