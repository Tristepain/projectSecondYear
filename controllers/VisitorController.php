<?php

declare(strict_types=1);

namespace controllers;

final class VisitorController
{
    public static function getActions(): array
    {
        return [
            // Navigation
            'view-login',
            'view-register',

            // Authentification
            'register',
            'login',
        ];
    }

    public function __construct()
    {
        global $action, $errors;

        $errors = $errors ?? [];

        if ($action === null || $action === '') {
            $action = 'view-login-page';
        }

        try {
            switch ($action) {

                // Navigation
                case 'view-login':
                    $this->viewLogin();
                    break;

                case 'view-register':
                    $this->viewRegister();
                    break;

                // Authentification
                case 'login':
                    $this->login();
                    break;

                case 'register':
                    $this->register();
                    break;

                default:
                    http_response_code(404);
                    $errors[] = 'Not Found';
                    require(__DIR__ . '/../view/error.html');
                    break;
            }

        } catch (Exception $e) {
            http_response_code(500);
            error_log($e->getMessage());
            $errors[] = $e->getMessage();
            require(__DIR__ . '/../view/error.html');
        }
    }

    // Navigation

    private function viewLoginPage()
    {
    }

    private function viewSignupPage()
    {
    }

    // Authentification

    private function login()
    {
    }

    private function register()
    {
    }
}

?>
