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
    public function login(string $email, string $password): bool
    {
        $accountGateway = new AccountGateway();

        $rows = $accountGateway->findByEmail($email);

        if ($rows === []) {
            return false;
        }

        $account = $rows[0];

        // The hash stored in the database is checked against the typed password
        if (!password_verify($password, $account['password_hash'])) {
            return false;
        }

        // Accounts waiting for validation can't log in yet
        if (($account['status'] ?? null) !== 'valid') {
            return false;
        }

        // New session ID after login to avoid session fixation
        session_regenerate_id(true);

        $_SESSION['accountId'] = (int) $account['account_id'];
        $_SESSION['role'] = $account['is_admin'] ? 'admin' : 'user';

        return true;
    }

    public function register(string $email, string $passwordHash)
    {
        global $errors;

        $accountGateway = new AccountGateway();

        if(!$accountGateway->isAccount($email)) {
            $result = $accountGateway->insert([$passwordHash, $email]);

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
