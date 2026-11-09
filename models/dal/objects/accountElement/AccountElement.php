<?php

declare(strict_types=1);

namespace models\dal\objects;

use models\dal\objects\Data;

abstract class AccountElement extends Data
{
    private int $accountId;

    public function getAccountId(): int
    {
        return $this->accountId;
    }
}

?>
