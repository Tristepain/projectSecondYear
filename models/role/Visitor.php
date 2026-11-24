<?php

declare(strict_types=1);

namespace models\role;

use models\gateways\AccountGateway;
use models\gateways\AdhesionGateway;

final class Visitor
{
    /**
     * ID of the club whose membership grants access. The application manages only one club for now.
     */
    private const CLUB_ID = 1;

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

        $account = $accountGateway->findByEmail($email)[0] ?? null;

        if ($account === null || !password_verify($password, $account['password_hash'])) {
            return false;
        }

        // The rights live on the membership of the club, not on the account
        $adhesionGateway = new AdhesionGateway();
        $adhesion = $adhesionGateway->findByAccount((int) $account['account_id'], self::CLUB_ID);

        $isAdmin = (bool) ($adhesion['is_admin'] ?? false);
        $membershipState = $adhesion['state'] ?? null;

        // Administrators skip the membership check so the club can never be locked out of its back office.
        if (!$isAdmin && $membershipState !== 'validated') {
            return false;
        }

        // A new session ID prevents session fixation
        session_regenerate_id(true);

        $_SESSION['accountId'] = (int) $account['account_id'];
        $_SESSION['role'] = $isAdmin ? 'admin' : 'user';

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
