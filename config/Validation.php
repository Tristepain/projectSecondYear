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

    static function val_form_signUp(string &$login, string &$password, string $email, array &$dVueErreur) : array
    {
        $errLogin = validate_var($login);
        if ($errLogin !== []) {
            $dVueErreur = array_merge($dVueErreur, $errLogin);
            $login = "";
        }

        $errPassword = validate_password($password);
        if ($errPassword !== []) {
            $dVueErreur = array_merge($dVueErreur, $errPassword);
            $password = "";
        }

        $errEmail = validate_email($email);
        if ($errEmail !== []) {
            $dVueErreur = array_merge($dVueErreur, $errEmail);
            $email = "";
        }

        return $dVueErreur;
    }


    static function val_form_login(string &$login, string &$password, array &$dVueErreur) : array
    {
        $errLogin = validate_var($login);
        if ($errLogin !== []) {
            $dVueErreur = array_merge($dVueErreur, $errLogin);
            $login = "";
        }

        $errPassword = validate_password($password);
        if ($errPassword !== []) {
            $dVueErreur = array_merge($dVueErreur, $errPassword);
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

    static function validate_password(string $password): array
    {
        $dVueErreur = [];

        if (!isset($password) || $password === "") 
        {
            $dVueErreur[] = "pas de password";
        } 
        else 
        {
            $options = [
                'options' => [
                    // Au moins 8 caractères, au moins une lettre et un chiffre
                    'regexp' => '/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d!@#$%^&*()_+={}\[\]|:;"<>,.?\/~`-]{8,}$/'
                ]
            ];

            if (!filter_var($password, FILTER_VALIDATE_REGEXP, $options)) 
            {
                $dVueErreur[] = "Le mot de passe doit contenir au moins 8 caractères, incluant des lettres et des chiffres.";
            }
        }

        return $dVueErreur;
    }

    static validate_email(string $email) : array
    {
        if (!isset($email) || $email == "") 
        {
            $dVueErreur[] = "pas de email";
        }

        if (validate_update_email($email) !== []) 
        {
            $dVueErreur[] = "mauvais format pour email";
        }
        return $dVueErreur;
    }

    static validate_var(string $var) : array
    {
        if (!isset($var) || $var == "") 
        {
            $dVueErreur[] = "information manquante";
        }

        if (validate_update_var($var) !== [])
        {
            $dVueErreur[] = "tentative d'injection de code (attaque sécurité)";
        }

        return $dVueErreur;
    }

    static validate_update_var(string $var) : array
    { 
        if ($var != filter_var($var, FILTER_SANITIZE_FULL_SPECIAL_CHARS)) 
        {
            $dVueErreur[] = "tentative d'injection de code (attaque sécurité)";
        }

        return $dVueErreur;
    }

    static validate_update_email(string $email) : array
    { 
        if ($var != filter_email($email)) 
        {
            $dVueErreur[] = "tentative d'injection de code (attaque sécurité)";
        }

        return $dVueErreur;
    }

    static function validate_update(array $params, string &$password, string &$email, array &$dVueErreur) : array
    {
        try
        {
            foreach($params as $key => $value)
            {
                $dVueErreur[] = self::validate_update_var($value);
            }

            $dVueErreur[] = self::validate_update_var($password);
            $dVueErreur[] = self::validate_update_email($email);

            if($dVueErreur !== [])
            {
                throw new Exception($dVueErreur);
            }
            $params["password_hash"] = Validation::hash_password($password);
            $params["email"] = $email;
            return $params;   
        }
        catch(Exception $e)
        {
            throw $e;
        }
    }
}

?>