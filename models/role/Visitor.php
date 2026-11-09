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
     * Check the credentials of an account.
     *
     * @param string $email It is the email address typed by the visitor.
     * @param string $password It is the plain password typed by the visitor.
     *
     * @return ?int We return the ID of the account if the credentials are valid, otherwise `null`.
     */
    public function authenticate(string $email, string $password): ?int
    {
        $g = new AccountGateway();

        $accounts = $g->findByEmail($email);

        if (count($accounts) !== 1 || !password_verify($password, $accounts[0]['password_hash'])) {
            return null;
        }

        return (int) $accounts[0]['account_id'];
    }

    public function login(int $accountId)
    {
        $g = new AccountGateway();

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        session_regenerate_id(true);

        $_SESSION['accountId'] = $accountId;

        if($g->isAdmin($accountId)) {
            $_SESSION['role'] = 'admin';
        }
        else {
            $_SESSION['role'] = 'user';
        }
    }
}

?>
