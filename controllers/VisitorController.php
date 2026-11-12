<?php

declare(strict_types=1);

namespace controllers;

use models\role\Visitor;
use config\Validation;
use PDOException;
use Exception;
use ValueError;

final class VisitorController
{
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
                    if(!isset($_REQUEST["email"]) || !isset($_REQUEST["password"]))
                    {
                        $this->viewLogin();
                    }
                    else {
                        $this->login();
                    }
                    break;

                case 'register':
                    $this->register();
                    break;

                case 'password-forgotten':
                    $this->passwordForgotten();
                    break;

                default:
                    ErrorMaker::render(404, "The requested action isn't valid");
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

        echo $twig->render('signup.html');
    }

    // Authentification

    private function login()
    {
        global $basePath;

        $visitor = new Visitor();

        $email = trim((string) $_POST["email"]);
        $password = (string) $_POST["password"];

        var_dump($visitor->login($email, $password));

        if ($email === '' || $password === '' || !$visitor->login($email, $password)) {
            $this->viewLogin(['loginFailed' => true, 'email' => $email]);
            return;
        }

        // Each role lands on the default page of its controller
        $home = $_SESSION['role'] === 'admin' ? '/admin/' : '/user/';

        header('Location: ' . $basePath . $home);
        exit;
    }

    private function register()
    {
        global $errors;

        $visitor = new Visitor();

        Validation::val_form_register($_REQUEST["email"], $_REQUEST["password"]);

        if(empty($errors)) {
            $this->visitor->register($_REQUEST["email"], Validation::hash_password($_REQUEST["password"]), $_REQUEST["email"]);
            $this->viewLogin();
        }
    }

    private function passwordForgotten()
    {
    }
}

?>
