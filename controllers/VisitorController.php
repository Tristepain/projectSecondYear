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
        global $action, $dVueErreur, $con, $view;

        $dVueErreur = $dVueErreur ?? [];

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
                    $dVueErreur[] = "The requested action isn't valid.";
                    viewErrorPage();
                    exit;
            }

        } catch (Exception $e) {
            http_response_code(500);
            error_log($e->getMessage());
            $dVueErreur[] = "Internal server error.";
            viewErrorPage();
            exit;
        }
    }

    // Navigation

    private function viewLobbyPage()
    {
        require(__DIR__.$views["room-view"]);
    }

    private function viewErrorPage()
    {
        global $dVueErreur;
        require(__DIR__.$views["error"]);
    }

    private function viewLoginPage()
    {
        require(__DIR__.$views["login"]);
    }

    private function viewSignupPage()
    {
        require(__DIR__.$views["signup"]);
    }

    // Authentification
    private function login()
    {
        try{
            $this->viewLoginPage();

            $dVueErreur[]=Validation::val_form_login($_REQUEST["login"],$_REQUEST["password"],$dVueErreur);

            if(count($dVueErreur) > 0)
                    throw new Exception($dVueErreur);
        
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
        try
        {
            if(Validation::validate_signUp($login, $password, $email) == [])
            {
                $this->modelVisitor->signUp($login, Validation::hash_password($password), $email);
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
