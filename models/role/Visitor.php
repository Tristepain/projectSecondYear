<?php

declare(strict_types=1);

namespace models\role;

use models\dal\gateways\AccountGateway;
use models\dal\objects\Account;

use PDOException;
use Exception;

final class Visitor
{
    public static function isVisitor(): bool
    {
        return !(isset($_SESSION['accountId']));
    }

    public function login(string $login, string $passwordHash)
    {
        $accountGateway = new AccountGateway();

        $result = $this->accountGateway->findAccount($login, $passwordHash);

        if($result == NULL) {
            $errors[] = "Aucun compte n'a été trouvé";
        }

        // A finir

        if(!isset($_SESSION['user'])) {
            $_SESSION['user'] = $result;
            session_regenerate_id(true);
        }

        $_SESSION['accountId'] = $accountId;

        if($accountGateway->isAdmin($accountId)) {
            $_SESSION['role'] = 'admin';
        }
    }

    public function register(string $email, string $passwordHash)
    {
        global $errors;

        $accountGateway = new AccountGateway();

        if(!$this->accountGateway->isAccount($email)) {
            $result = $this->accountGateway->insert([$passwordHash, $email]);

            if(!$result) {
                $errors[] = "Une erreur est survenue dans la création du compte";
            }
        }
        else {
            $errors[] = "Cette email est déjà utilisé par un autre compte";
        }
    }
}

?>
