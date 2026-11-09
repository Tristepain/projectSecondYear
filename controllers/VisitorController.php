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
    private Visitor $modelVisitor = new Visitor();

    public static function getActions(): array
    {
        return [
            // Navigation
            'view-login',
            'view-signup',

            // Authentification
            'signup',
            'login',
        ];
    }

    public static function defaultAction(): string
    {
        return 'view-login-page';
    }


    public function __construct()
    {
        global $action, $errors, $con, $views;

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

                case 'view-signup':
                    $this->viewSignupPage();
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

                case 'signup':
                    $this->signUp();
                    break;

                default:
                    http_response_code(404);
                    $errors[] = "The requested action isn't valid.";
                    viewErrorPage();
                    exit;
            }

        } catch (\Throwable $e) {
            http_response_code(500);
            error_log($e->getMessage());
            $errors[] = "Internal server error.";
            viewErrorPage();
            exit;
        }
    }

    // Navigation

    private function viewLobbyPage()
    {
        global $views;
        require(__DIR__.$views["room-view"]);
    }

    private function viewErrorPage()
    {
        global $errors,$views;
        require(__DIR__.$views["error"]);
    }

    private function viewLoginPage()
    {
        global $views;
        require(__DIR__.$views["login"]);
    }

    private function viewSignupPage()
    {
        global $views;
        require(__DIR__.$views["signup"]);
    }

    // Authentification
    private function login()
    {
        global $errors;
        try{

            $errors[]=Validation::val_form_login($_REQUEST["login"],$_REQUEST["password"],$errors);

            if(count($errors) > 0)
                {
                    $this->viewErrorPage();
                }
            $this->modelVisitor->login($_REQUEST["login"], Validation::hash_password($_REQUEST["password"]));

            $this->viewLobbyPage();
        }
        catch(ValueError $e)
        {
            $this->viewErrorPage();
        }
        catch(PDOException $e)
        {
            $this->viewErrorPage();
        }
        catch(Exception $e)
        {
            $this->viewErrorPage();
        }

    }

    private function signUp()
    {
        global $errors;
        try
        {
            if(Validation::val_form_signUp($_REQUEST["login"], $_REQUEST["password"], $_REQUEST["email"], $errors) == [])
            {
                $this->modelVisitor->signUp($_REQUEST["login"], Validation::hash_password($_REQUEST["password"]), $_REQUEST["email"]);
                $this->viewLoginPage();
            }
        }
        catch(ValueError $e)
        {
            throw $e;
        }
        catch(PDOException $e)
        {
            throw $e;
        }
        catch(Exception $e)
        {
            throw $e;
        }
    }
}

?>
