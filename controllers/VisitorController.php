<?php

declare(strict_types=1);

namespace controllers;

final class VisitorController
{
    public static function getActions(): array
    {
        return [
            // Navigation
            'view-login-page',
            'view-signup-page',

            // Authentification
            'login',
            'signup',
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
                case 'view-login-page':
                    $this->viewLoginPage();
                    break;
                
                case 'view-signup-page':
                    $this->viewSignupPage();
                    break;
                
                // Authentification
                case 'login':
                    $this->login();
                    break;

                case 'signup':
                    $this->signup();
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

    private function viewLoginPage(): void
    {
    }

    private function viewSignupPage(): void
    {
    }

    // Authentification
    
    private function login(): void
    {
    }

    private function signup(): void
    {
    }
}

?>
