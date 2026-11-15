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

    /**
     * Log an account in with its email address and its password.
     *
     * @param string $email It is the email address typed in the login form.
     * @param string $password It is the plain password typed in the login form.
     *
     * @return bool We return `true` if the account is now logged in, otherwise `false`.
     */
    public function login(string $email, string $password): bool
    {
        $accountGateway = new AccountGateway();

        $rows = $accountGateway->findByEmail($email);

        
        /*var_dump(
            $email,
            $rows,
            password_verify($password, $results['password_hash'] ?? '')
        );*/
        

        if (empty($rows) /*|| !password_verify($password, $results[0]['password_hash'])*/) {
            return false;
        }

        if($rows == NULL) {
            $errors[] = "No account has been found";
            return false;
        }

        // A finir

        // The hash stored in the database is checked against the typed password
        if (!password_verify($password, $rows[0]['password_hash'])) {
            return false;
        }

        // Accounts waiting for validation can't log in yet
        if (($rows[0]['status'] ?? null) !== 'valid') {
            return false;
        }

        $_SESSION['accountId'] = $rows[0]['account_id'] ?? null;

        if (!empty($rows[0]['is_admin'])) {
            $_SESSION['role'] = 'admin';
        } else {
            $_SESSION['role'] = 'user';
        }
        return true;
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
