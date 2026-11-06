<?php

declare(strict_types=1);

namespace controllers;

use models\role\Visitor;
use config\Validation;
use PDOException;
use Exception;

final class VisitorController
{
    private Visitor $modelVisitor = new Visitor();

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
        global $action, $errors, $con, $view, $viewError;

        $errors = $errors ?? [];

        if ($action === null || $action === '') {
            $action = self::defaultAction();
        }

        try {
            switch ($action) {

                // Navigation
                case 'view-login':
                    $this->viewLoginPage();
                    break;

                case 'view-register':
                    $this->viewRegister();
                    break;

                // Authentification
                case 'login':
                    if(!isset($_REQUEST["login"]) || !isset($_REQUEST["password"]))
                        {
                            $this->viewLoginPage();
                        }
                    else{
                        $this->login();
                    }
                    
                    break;

                case 'register':
                    $this->register();
                    break;

                default:
                    http_response_code(404);
                    $errors[] = "The requested action isn't valid.";
                    require(__DIR__ . '/../views/error.html');
                    exit;
            }

        } catch (Exception $e) {
            http_response_code(500);
            error_log($e->getMessage());
            $errors[] = "Internal server error.";
            require(__DIR__ . '/../views/error.html');
            exit;
        }
    }

    // Navigation

    private function viewLoginPage()
    {
        require(__DIR__.$views["login"]);
    }

    private function viewSignupPage()
    {
    }

    // Authentification

    private function login()
    {

        $this->viewLoginPage();


        Validation::val_form_login($_REQUEST["login"],$_REQUEST["password"],$viewError);


        

        // To code
        try{
            $this->modelVisitor->login(1);
        }
        catch(PDOException $e)
        {

        }
        catch(Exception $e)
        {

        }

        
    }

    private function register()
    {
    }
}

?>
