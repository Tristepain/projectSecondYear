<?php

declare(strict_types=1);

namespace controllers;

use models\role\Visitor;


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

    public static function defaultAction(): string
    {
        return 'view-login-page';
    }


    public function __construct()
    {
        global $action, $errors;

        $errors = $errors ?? [];

        if ($action === null || $action === '') {
            $action = self::defaultAction();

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
                    $errors[] = "The requested action isn't valid";
                    require(__DIR__ . '/../views/error.html');
                    exit;
            }

        } catch (\Throwable $e) {
            http_response_code(500);
            error_log($e->getMessage());
            $errors[] = "Internal server error";
            require(__DIR__ . '/../views/error.html');
            exit;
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
        $v = new Visitor();

        // To code

        $v->login(1);

    }

    private function register()
    {
    }
}

?>
