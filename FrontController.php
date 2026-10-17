<?php


class FrontController
{

    private $match;

    public function __construct()
    {
        global $rep, $vues, $router;

        $listeAction_Admin=array('deconnecter');
        $listeAction_User=array('deconnecter');
        $dVueErreur=array();
        session_start();

        $this->match = $router->match();

        if(!$this->match)
        {
            echo "404"; die;
        }

        $res = $this->match["target"]();
        $role = $res['role'];
        $action = $res['action'];
        $params = array();

        foreach($res['param'] as $i)
        {
            $params[$i] = $this->match['params'][$i];//id 899 
        }

        if ($this->match) {
            list($role, $action) = explode('#',$this->match['target']);
        }

        switch($role)
        {

            case "NULL":
                echo "";
            
            case "admin":
                $isAdmin = new MdlAdmin();
                $admin = NULL;

                if (in_array($action, $listeAction_Admin)) 
                {
                    if (!$isAdmin->idAdmin())
                    {
                        $dVueErreur[] = "403 - Vous n'avez pas les droits pour accéder à cette page.";
                        require('view/error.html');
                    }
                    else
                    {
                        $admin = new AdminController();
                    }
                    
                }

            case "user":
                $isUser = new MdlUser();
                $user = NULL;

                if (in_array($action, $listeAction_User)) 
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

            default:
                $dVueErreur[] = "404 - Le rôle n'a pas été identifié ou n'existe pas.";
                require('view/error.html');   
        }
    }
}


?>