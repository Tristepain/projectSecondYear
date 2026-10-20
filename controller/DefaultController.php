<?php

declare(strict_types=1);

abstract class DefaultController
{
    private function logout() : void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION = [];

            if (ini_get('session.use_cookies')) {
                $params = session_get_cookie_params();

                setcookie(session_name(), '', [
                    'expires'  => time() - 100,
                    'path'     => $params['path'],
                    'domain'   => $params['domain'],
                    'secure'   => $params['secure'],
                    'httponly' => $params['httponly'],
                    'samesite' => $params['samesite'] ?? '',
                ]);
            }

            session_destroy();
        }

        header('Location: index.php');
        exit;
    }
}

?>
