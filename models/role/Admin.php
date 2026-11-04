<?php

declare(strict_types=1);

namespace models\role;

final class Admin
{
    public static function isAdmin()
    {
        return true;
    }
}

?>
