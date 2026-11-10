<?php

declare(strict_types=1);

namespace models\dal\objects\accountElement;

use models\dal\objects\Data;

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

?>
