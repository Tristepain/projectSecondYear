<?php
namespace models\dal\database\accountElement;

use models\dal\database\Data;

abstract class AccountElement extends Data{
    private int $accountId;

    public function getAccountId(): int
    {
        return $this->accountId;
    }
}

?>