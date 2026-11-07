<?php

namespace config;

use Exception;
class Validation
{

    static function val_action($action)
    {
        if (!isset($action)) {
            throw new Exception('pas d\'action');
            //on pourrait aussi utiliser
//$action = $_GET['action'] ?? 'no';
            // This is equivalent to:
            //$action =  if (isset($_GET['action'])) $action=$_GET['action']  else $action='no';
        }
    }

    static function val_form_signUp(string &$login, string &$password, string $email, array &$dVueErreur) :array
    {

        if (!isset($login) || $login == "") {
            $dVueErreur[] = "pas de login";
            $login = "";
        }

        if ($login != filter_var($login, FILTER_SANITIZE_FULL_SPECIAL_CHARS)) {
            $dVueErreur[] = "testative d'injection de code (attaque sécurité)";
            $login = "";
        }

        /*verfification fausse du mot de passe, il faudra faire le hashage avec password_hash()*/
        if (!isset($password) || $password == "") {
            $dVueErreur[] = "pas de password";
            $password = "";
        }

        if ($password != filter_var($password, FILTER_SANITIZE_FULL_SPECIAL_CHARS)) {
            $dVueErreur[] = "testative d'injection de code (attaque sécurité)";
            $password = "";
        }

        if (!isset($email) || $email == "") {
            $dVueErreur[] = "pas de email";
            $email = "";
        }

        if ($email != filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $dVueErreur[] = "mauvais format pour email";
            $email = "";
        }

        return $dVueErreur;

    }


    static function val_form_login(string &$login, string &$password, array &$dVueErreur) :array
    {

        if (!isset($login) || $login == "") {
            $dVueErreur[] = "pas de login";
            $login = "";
        }

        if ($login != filter_var($login, FILTER_SANITIZE_FULL_SPECIAL_CHARS)) {
            $dVueErreur[] = "testative d'injection de code (attaque sécurité)";
            $login = "";
        }

        if (!isset($password) || $password == "") {
            $dVueErreur[] = "pas de password";
            $password = "";
        }

        if ($password != filter_var($password, FILTER_SANITIZE_FULL_SPECIAL_CHARS)) {
            $dVueErreur[] = "testative d'injection de code (attaque sécurité)";
            $password = "";
        }

        return $dVueErreur;
    }

    static function hash_password(string &$password) : string
    {
        try
        {
            return password_hash($password, PASSWORD_DEFAULT);
        }
        catch(ValueError $e)
        {
            throw $e;
        }
        
    }
}

?>