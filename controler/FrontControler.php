<?php
require_once(__DIR__."/AdminControler.php");
require_once(__DIR__."/UserControler.php");
require_once(__DIR__."/VisitorControler.php");

require_once(__DIR__."/../model/MdlAdmin.php");
require_once(__DIR__."/../model/MdlUser.php");
require_once(__DIR__."/../model/MdlVisitor.php");

class FrontControler
{

    private $match;

    public function __construct()
    {
        global $rep, $vues, $router, $action, $params;

        //Déclaration des actions possibles pour chaque rôle
        $listeAction_Admin = AdminControler::getActions();
        $listeAction_User = UserControler::getActions();
        $listeAction_Visitor = VisitorControler::getActions();



        $dVueErreur=array();
        session_start();

        /*
        echo "hi3 <br/>";
        echo __DIR__."<br/>";
        echo $_SERVER['REQUEST_URI']."<br/>";
        */

        /*
        foreach($_SERVER as $key => $value){
            echo $key."\n => ".$value."\n" ;
        }
            */

        //echo $_SERVER['REQUEST_URI']."\n";

        /*
        foreach( $router->getRoutes() as $k => $v){
            var_dump( $v ) ; 
            echo "<br/><br/>";
        }
        die;
        */
        
        $this->match = $router->match();

        //var_dump($this->match);

        //Si aucune route match, alors url incorrect
        if(!$this->match)
        {
            echo "404 route"; die;
        }

        //echo "200"; //die;

        //Création des données à passer au controleur suivant
        $res = $this->match["target"];

        $role = isset($res['role']) ? $res['role'] : ( isset($_SESSION['role']) ? $_SESSION['role'] : 'visitor' );
        $action = isset($this->match['params']['action']) ?  $this->match['params']['action'] : ( isset($res['action']) ? $res['action'] : NULL );
        $params = array();

        //echo "FRONT: $action<br/>";

        if( isset( $res['paramsName'] ) )
        {
            foreach($res['paramsName'] as $i)
            {
                $params[$i] = isset($this->match['params'][$i]) ? $this->match['params'][$i] : NULL ;
            }
        }
        

        /* //Ne fonctionne pas puisque target n'est pas un string
        if ($this->match) {
            list($role, $action) = explode('#',$this->match['target']);
        }
            */

        switch($role)
        {

            case "NULL":
                echo "";
            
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
                        require('view/error.html');
                    }
                    else
                    {
                        $admin = new AdminControler();
                    }
                    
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
                        $user = new UserControler();
                    }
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
                        require('view/error.html');
                    }
                    else
                    {
                        $user = new VisitorControler();
                    }
                }
                break;

            default:
                $dVueErreur[] = "404 - Le rôle n'a pas été identifié ou n'existe pas.";
                require('view/error.html');  
                break; 
        }
    }
}


?>