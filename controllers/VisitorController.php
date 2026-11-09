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
        return 'view-login';
    }

    public function __construct()
    {
        global $action;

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
                    ErrorController::render(404, "The requested action isn't valid");
            }

        } catch (\Throwable $e) {
            ErrorController::renderException($e);
        }
    }

    // Navigation

    private function viewLogin(array $data = [])
    {
        global $twig;

        echo $twig->render('login.html', $data);
    }

    private function viewRegister()
    {
        global $twig;

        echo $twig->render('signup.html');
    }

    // Authentification

    private function login()
    {
        global $basePath;

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->viewLogin();
            return;
        }

        $email = trim((string) filter_input(INPUT_POST, 'email'));
        $password = (string) filter_input(INPUT_POST, 'password');

        $v = new Visitor();

        $accountId = ($email !== '' && $password !== '') ? $v->authenticate($email, $password) : null;

        if ($accountId === null) {
            http_response_code(401);
            $this->viewLogin(['loginFailed' => true, 'email' => $email]);
            return;
        }

        $v->login($accountId);

        header('Location: ' . $basePath . '/');
        exit;
    }

    private function register()
    {
    }
}

?>
