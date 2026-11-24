<?php

declare(strict_types=1);

namespace controllers;

use models\role\Visitor;
use config\Validation;
use controllers\ErrorMaker;

final class VisitorController
{
    /**
     * Return the visitor actions.
     *
     * @return array The visitor actions.
     */
    public static function getActions(): array
    {
        return [
            // Navigation
            'view-login',
            'view-register',
            'view-password-forgotten',

            // Authentification
            'register',
            'login',
            'password-forgotten',
        ];
    }

    /**
     * Return the default visitor action.
     *
     * @return string The default visitor action.
     */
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

                case 'view-password-forgotten':
                    $this->viewPasswordForgotten();
                    break;

                // Authentification
                case 'login':
                    $this->login();
                    break;

                case 'register':
                    $this->register();
                    break;

                case 'password-forgotten':
                    $this->passwordForgotten();
                    break;

                default:
                    ErrorMaker::renderError(404, "The requested action isn't valid");
            }

        } catch (\Throwable $e) {
            ErrorMaker::renderException($e);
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

        echo $twig->render('register.html');
    }

    private function viewPasswordForgotten()
    {
        global $twig;

        echo $twig->render('password-forgotten.html');
    }

    // Authentification

    private function login(): void
    {
        global $basePath;

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            error_log(sprintf(
                'Login reached with %s instead of POST: check for a redirect in front of the application',
                $_SERVER['REQUEST_METHOD']
            ));
            redirectTo('visitor', 'view-login');
        }

        $email = $_POST['email'] ?? null;
        $password = $_POST['password'] ?? null;

        $visitor = new Visitor();

        if (!Validation::validate_login_form($email, $password) || !$visitor->login($email, $password)) {
            http_response_code(401);
            $this->viewLogin([
                'loginFailed' => true,
                'email' => is_string($email) ? trim($email) : '',
            ]);
            return;
        }

        redirectTo();
        exit;
    }

    private function register()
    {
        global $errors;

        $visitor = new Visitor();

        Validation::val_form_register($_REQUEST["email"], $_REQUEST["password"]);

        if(empty($errors)) {
            $visitor->register($_REQUEST["email"], Validation::hash_password($_REQUEST["password"]));
            redirectTo('visitor', 'view-login');
        }
    }

    private function passwordForgotten()
    {
        // To code
    }
}
