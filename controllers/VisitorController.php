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

    /**
     * Redirect on the correct page.
     *
     * Accepts either an absolute path (starting with '/') like '/admin/view-members'
     * or a relative visitor path like 'view-login' (will be prefixed with '/visitor/').
     *
     * @param string $page The page we want to go.
     */
    private static function redirectTo(string $page): never
    {
        global $basePath;

        if($page == null || $page == '') {
            header('Location: ' . $basePath);
            exit;
        }

        // Chemin absolu (ex: '/admin/view-members') → on le prend tel quel
        if (str_starts_with($page, '/')) {
            header('Location: ' . $basePath . $page);
            exit;
        }

        // Chemin relatif (ex: 'view-login') → préfixe /visitor/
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
        $email    = trim($_REQUEST['email']    ?? '');
        $password = trim($_REQUEST['password'] ?? '');

        // Vérification basique : champs non vides
        if ($email === '' || $password === '') {
            $this->viewLogin(['loginFailed' => true, 'email' => $email]);
            return;
        }

        $visitor = new Visitor();

        if ($visitor->login($email, $password)) {

            if ($_SESSION['role'] === 'admin') {
                self::redirectTo('/admin/view-members');
            } else {
                self::redirectTo('/user/view-room');
            }

        } else {
            $this->viewLogin(['loginFailed' => true, 'email' => $email]);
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
