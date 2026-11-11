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

    public function login(string $email, string $passwordHash)
    {
        $accountGateway = new AccountGateway();

        $result = $this->accountGateway->findAccount($email, $passwordHash);

        if($result == NULL) {
            $errors[] = "No account has been found";
        }

        // A finir

        if(!isset($_SESSION['user']) && empty($errors)) {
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
            $params=[];
            $params['first_name'] = "";
            $params['last_name'] = "";
            $params['birth_date'] = NULL;
            $params['street'] = NULL;
            $params['city'] = NULL;
            $params['postal_code'] = NULL;
            $params['phone_number'] = NULL;
            $params['email'] = $email;
            $params['passwordHash'] = $passwordHash;
            $params['is_email'] = false;
            $params['is_admin'] = false;
            $params['is_tournament'] = false;

            $result = NULL;
            $result = $this->accountGateway->insert($params);

            if($result == NULL) {
                $errors[] = "An error occurred while creating the account";
                
            }
            $_SESSION['accountId'] = $result;

        }
        else {
            
            $errors[] = "This email address is already in use by another account.";
        }
    }
}

?>
