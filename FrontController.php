<?php


class FrontController
{

    private $match;

    public function __construct()
    {
        global $rep, $vues, $router;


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



        switch($action)
        {

        case "NULL":
            echo "";


        }



    }

}


?>