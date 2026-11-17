<?php

declare(strict_types=1);

namespace controllers;

use models\role\Visitor;
use config\Validation;
use controllers\ErrorMaker;
use PDOException;
use Exception;
use ValueError;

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

    /**
     * Redirect on the correct page.
     * 
     * @param string $page The page we want to go.
     */
    private static function redirectTo(string $page): never
    {
        global $basePath;

        if($page == null || $page = '') {
            header('Location: ' . $basePath);
            exit;
        }

        header('Location: ' . $basePath . '/visitor/' . $page);
        exit;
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
                    if(!isset($_POST["email"]) || !isset($_POST["password"])) {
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

        echo $twig->render('signup.html');
    }

    // Authentification
    private function login()
    {
        global $twig, $basePath, $errors;

        $errors = [];

        $visitor = new Visitor();

        Validation::val_form_email($_REQUEST["email"], $_REQUEST["password"]);

        if ($visitor->login($_REQUEST["email"], $_REQUEST["password"])) {
            
            if ($_SESSION['role'] === 'admin') {
                header('Location: ' . $basePath . '/admin/view-members');
            } else {
                header('Location: ' . $basePath . '/user/view-room');
            }
            exit;
        }
        else {
            $this->viewLogin(['errors' => $errors]);
        }
    }

    private function register()
    {
        global $errors;

        $visitor = new Visitor();

        Validation::val_form_register($_REQUEST["email"], $_REQUEST["password"]);

        if(empty($errors)) {
            $visitor->register($_REQUEST["email"], Validation::hash_password($_REQUEST["password"]));
            self::redirectTo('view-login');
        }
    }

    private function passwordForgotten() // To code
    {
    }
}

?>
