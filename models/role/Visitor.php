<?php

declare(strict_types=1);

namespace models\role;

use models\dal\gateways\AccountGateway;

final class Visitor
{
    public static function isVisitor(): bool
    {
        return !(isset($_SESSION['accountId']));
    }

    /**
     * Log an account in with its email address and its password.
     *
     * @param string $email It is the email address typed in the login form.
     * @param string $password It is the plain password typed in the login form.
     *
     * @return bool We return `true` if the account is now logged in, otherwise `false`.
     */
    
    public function login(string $email, string $password)
    {
        $accountGateway = new AccountGateway();

        $results = $accountGateway->findAccount($email, $password);

        if (empty($results) || !password_verify($password, $results[0]['password_hash'])) {
            return null;
        }

        if($results == NULL) {
            $errors[] = "No account has been found";
        }

        $account = $rows[0];

        if(!isset($_SESSION['user']) && empty($errors)) {
            $_SESSION['user'] = $results;
            session_regenerate_id(true);
        }

        $_SESSION['accountId'] = 67;//$results["accountId"];

        if($accountGateway->isAdmin($_SESSION['accountId'])) {
            $_SESSION['role'] = 'admin';
        }

        // New session ID after login to avoid session fixation
        session_regenerate_id(true);

        $_SESSION['accountId'] = (int) $account['account_id'];
        $_SESSION['role'] = $account['is_admin'] ? 'admin' : 'user';

        return true;
    }

    public function register(string $email, string $password_hash)
    {
        global $errors;

        $accountGateway = new AccountGateway();

        if(!$accountGateway->isAccount($email)) {
            $result = $accountGateway->insert([$passwordHash, $email]);
/*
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
            $params['is_tournament'] = false;*/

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
