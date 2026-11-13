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

    public function login(string $email, string $password)
    {
        $accountGateway = new AccountGateway();

        $results = $accountGateway->findAccount($email, $password);

        /*var_dump(
            $email,
            $results,
            password_verify($password, $results['password_hash'] ?? '')
        );
        die();*/
        if (empty($results) || !password_verify($password, $results[0]['password_hash'])) {
            return null;
        }

        if($results == NULL) {
            $errors[] = "No account has been found";
        }

        // A finir

        if(!isset($_SESSION['user']) && empty($errors)) {
            $_SESSION['user'] = $results;
            session_regenerate_id(true);
        }

        $_SESSION['accountId'] = 67;//$results["accountId"];

        if($accountGateway->isAdmin($_SESSION['accountId'])) {
            $_SESSION['role'] = 'admin';
        }
    }

    public function register(string $email, string $password_hash)
    {
        global $errors;

        $accountGateway = new AccountGateway();

        if(!$accountGateway->isAccount($email)) {
            $params=[];
            $params['first_name'] = "";
            $params['last_name'] = "";
            $params['birth_date'] = NULL;
            $params['street'] = NULL;
            $params['city'] = NULL;
            $params['postal_code'] = NULL;
            $params['phone_number'] = NULL;
            $params['email'] = $email;
            $params['password_hash'] = $password_hash;
            $params['is_email'] = false;
            $params['is_admin'] = false;
            $params['is_tournament'] = false;

            $result = NULL;
            $result = $accountGateway->insert($params);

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
