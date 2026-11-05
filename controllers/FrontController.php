<?php

namespace controllers;

use controllers\AdminController;
use controllers\UserController;
use controllers\VisitorController;

use models\role\Admin;
use models\role\User;
use models\role\Visitor;

class FrontController
{
    private $match;

    public function __construct()
    {
        global $router, $action, $params;

        // Déclaration des actions possibles pour chaque rôle
        $actionAdmin = AdminController::getActions();
        $actionUser = UserController::getActions();
        $actionVisitor = VisitorController::getActions();

        $errors = array();
        session_start();
        
        $this->match = $router->match();

        // Si aucune route match alors URL incorrect
        if(!$this->match) {
            http_response_code(404);
            $errors[] = "Page not found.";
            require(__DIR__ . '/../views/error.html');
            exit;
        }

        // Création des données à passer au controleur suivant
        $res = $this->match["target"];
        // $res contient un tableau avec des données qui permettent de :
        // - définir le rôle demandé
        // - définir l'action demandé
        // - définir les données à passer en paramètre de la méthode/action
        // - détecter si la route matché correspond à une détection d'erreur
        
        
        if(isset($res['error'])) {
            http_response_code(500);
            error_log($res['error']);
            $errors[] = "Internal server error.";
            require(__DIR__ . '/../views/error.html');
            exit;
        }

        // Role demandé ( peut être différent du role de l'utilisateur )
        $role = isset($res['role']) ? $res['role'] : ( isset($_SESSION['role']) ? $_SESSION['role'] : 'visitor' );

        /* EXPLICATTION : role
            Si le rôle est défini dans $res, alors on l'associe      => role est définie dans la route -> un role est demandé

            Sinon, on regarde si les sessions indique le rôle,       => role n'est pa définie dans la route (par défaut du site) -> on demande le role de l'user
                   si elle y est, alors on l'utilise                 => L'utilisateur est déjà connecté au site
                   sinon, on le met par visiteur                     => L'utilisateur ne l'est pas et est donc visiteur
        */

        // Action demandé, si demande action par défaut -> NULL
        $action = isset($this->match['params']['action']) ?  $this->match['params']['action'] : ( isset($res['action']) ? $res['action'] : NULL );

        /* EXPLICATION : action
            Si l'action est définie DIRECTEMENT par la route, alors on l'associe => Utilisation d'une route par défaut d'une catégorie de routes -> appel action par défaut du rôle demandé

            Sinon, on regarde si elle y est défini dans $res,                    
                   si elle y est, on la récupère,                                => Définie en dur dans la route $et donc le target
                   sinon, on appelle l'action par défaut (via NULL) du ctrl      => Utilisation d'une route par défaut du site -> appel action par défaut du rôle de l'user

        */
        
        // Paramètre nécessaire à passer à la méthode du controleur suivant pour effectuer l'action
        $params = array();

        if(isset( $res['paramsName'])) {
            foreach($res['paramsName'] as $i) {
                $params[$i] = isset($this->match['params'][$i]) ? $this->match['params'][$i] : NULL ;
            }
        }

        /* EXPLICATION : params

            $res['paramsName'] indique le nom des paramètres à récupérer depuis le routage.
                Si elle n'existe pas ou est vide, alors il n'y a aucun paramètre à récupérer.

            Pour chaque nom de paramètre ($i):
                On crée une entrée dans le tableau $params avec comme clé le nom.
                Si le routage a permis de récupérer le paramètre, on l'associe à l'entrée.
                Sinon, alors le paramètre n'a pas été passé à travers l'URL, on met l'entrée à NULL

        */

        switch($role) {
            case "admin":
                // Si l'action demandée est dans la liste des actions possibles du rôle
                // ou si elle est nulle (=> appel de l'action default)
                if ($action === NULL || in_array($action, $actionAdmin) || in_array($action, $actionUser)) {
                    if (!Admin::isAdmin()) {
                        http_response_code(403);
                        $errors = "You don't have permission to access this page.";
                        require(__DIR__ . '/../views/error.html');
                        exit;
                    }
                    else {
                        if(in_array($action, $actionAdmin)) {
                            $adminController = new AdminController();
                        }
                        else {
                            $userController = new UserController();
                        }
                    }
                    
                }
                else {
                    http_response_code(404);
                    $errors = "The requested action isn't valid.";
                    require(__DIR__ . '/../views/error.html');
                    exit;
                }
                break;

            case "user":
                if ($action === NULL || in_array($action, $actionUser)) {
                    if (!User::isUser()) {
                        http_response_code(403);
                        $errors = "You don't have permission to access this page.";
                        require(__DIR__ . '/../views/error.html');
                        exit;
                    }
                    else {
                        $userController = new UserController();
                    }
                }
                else {
                    http_response_code(404);
                    $errors = "The requested action isn't valid.";
                    require(__DIR__ . '/../views/error.html');
                    exit;
                }
                break;

            case "visitor":
                if ($action === NULL || in_array($action, $actionVisitor)) {
                    if (Admin::isAdmin()) {
                        $action = AdminController::defaultAction();
                        $adminController = new AdminController();
                    }
                    elseif (User::isUser()) {
                        $action = UserController::defaultAction();
                        $userController = new UserController();
                    }
                    else {
                        $visitorController = new VisitorController();
                    }
                }
                else {
                    http_response_code(404);
                    $errors = "The requested action isn't valid.";
                    require(__DIR__ . '/../views/error.html');
                    exit;
                }
                break;

            default:
                http_response_code(500);
                error_log("Server routing system error.");
                $errors[] = "Internal server error.";
                require(__DIR__ . '/../views/error.html');
                exit;
        }
    }
}

?>
