<?php

declare(strict_types=1);

namespace models\objects\accountElement;

use models\objects\Data;

abstract class AccountElement extends Data
{
    private int $accountId;

    public function getAccountId(): int
    {
        return $this->accountId;
    }

    public function setAccountId(int $accountId)
    {
        $this->accountId = $accountId;
    }
}
