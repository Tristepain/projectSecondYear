<?php

require_once(__DIR__."/AdminController.php");
require_once(__DIR__."/UserController.php");
require_once(__DIR__."/VisitorController.php");

require_once(__DIR__."/../model/MdlAdmin.php");
require_once(__DIR__."/../model/MdlUser.php");
require_once(__DIR__."/../model/MdlVisitor.php");

class FrontController
{

    private $match;

    public function __construct()
    {
        global $rep, $vues, $router, $action, $params;

        //Déclaration des actions possibles pour chaque rôle
        $listeAction_Admin = AdminController::getActions();
        $listeAction_User = UserController::getActions();
        $listeAction_Visitor = VisitorController::getActions();

        $dVueErreur=array();
        session_start();
        
        $this->match = $router->match();

        //Si aucune route match, alors url incorrect
        if(!$this->match)
        {
            $dVueErreur[] = "404 - La page n'existe pas.";
            require __DIR__ . "/../view/error.html";
            die;
        }

        //Création des données à passer au controleur suivant
        $res = $this->match["target"];
        //res contient un tableau avec des données qui permettent de :
        // - définir le rôle demandé
        // - définir l'action demandé
        // - définir les données à passer en paramètre de la méthode/action
        // - détecter si la route matché correspond à une détection d'erreur
        
        
        if( isset($res['error'])){
            $dVueErreur = $res['error'];
            require __DIR__ . "/../view/error.html";
            die;
        }

        //Role demandé ( peut être différent du role de l'utilisateur )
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
        
        //Paramètre nécessaire à passer à la méthode du controleur suivant pour effectuer l'action
        $params = array();


        if( isset( $res['paramsName'] ) )
        {
            foreach($res['paramsName'] as $i)
            {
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


        
        
        switch($role)
        {
            case "admin":
                $isAdmin = new MdlAdmin();
                $admin = NULL;

                //Si l'action demandée est dans la liste des actions possibles du rôle
                //ou si elle est nulle ( => appel de l'action default )
                if ($action === NULL || in_array($action, $listeAction_Admin)) 
                {
                    if (!$isAdmin->isAdmin())
                    {
                        $dVueErreur[] = "403 - Vous n'avez pas les droits pour accéder à cette page.";
                        require __DIR__ . "/../view/error.html";
                    }
                    else
                    {
                        $admin = new AdminController();
                    }
                    
                }
                else{
                    $dVueErreur[] = "404 - L'action demandée n'est pas valide.";
                    require __DIR__ . "/../view/error.html";
                }
                break;

            case "user":
                $isUser = new MdlUser();
                $user = NULL;

                if ($action === NULL || in_array($action, $listeAction_User)) 
                {
                    if (!$isUser->isUser())
                    {
                        $dVueErreur[] = "403 - Vous n'avez pas les droits pour accéder à cette page.";
                        require('view/error.html');
                    }
                    else
                    {
                        $user = new UserController();
                    }
                }
                else{
                    $dVueErreur[] = "404 - L'action demandée n'est pas valide.";
                    require __DIR__ . "/../view/error.html";
                }
                break;

            case "visitor":
                $isVisitor = new MdlVisitor();
                $Visitor = NULL;

                if ($action === NULL || in_array($action, $listeAction_Visitor)) 
                {
                    if (!$isVisitor->isVisitor())
                    {
                        
                        $dVueErreur[] = "403 - Vous n'avez pas les droits pour accéder à cette page.";
                        require __DIR__ . "/../view/error.html";
                    }
                    else
                    {
                        $user = new VisitorController();
                    }
                }
                else{
                    $dVueErreur[] = "404 - L'action demandée n'est pas valide.";
                    require __DIR__ . "/../view/error.html";
                }
                break;

            default:
            
                $dVueErreur[] = "Félicitation, vous venez de nous faire découvrir une erreur probablement relié au routage !\nPourriez-vous informer ceux chargés du système de routage ?";
                require('view/error.html');  
                
                break; 
        }
    }
}


?>