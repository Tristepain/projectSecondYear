<?php

namespace config;

use Exception;
use ValueError;

class Validation
{

    static function val_action($action)
    {
        if (!isset($action)) 
        {
            throw new Exception('pas d\'action');
            //on pourrait aussi utiliser
//$action = $_GET['action'] ?? 'no';
            // This is equivalent to:
            //$action =  if (isset($_GET['action'])) $action=$_GET['action']  else $action='no';
        }
    }

    static function val_form_signUp(string &$login, string &$password, string &$email, array &$dVueErreur) : array
    {
        $dVueErreur = self::validate_var($login, $dVueErreur);
        if ($dVueErreur !== []) 
        {
            $login = "";
        }

        $dVueErreur = self::validate_password($password, $dVueErreur);
        if ($dVueErreur !== []) 
        {
            $password = "";
        }

        $dVueErreur = self::validate_email($email, $dVueErreur);
        if ($dVueErreur !== []) 
        {
            $email = "";
        }

        return $dVueErreur;
    }


    static function val_form_login(string &$login, string &$password, array &$dVueErreur) : array
    {
        $dVueErreur = self::validate_var($login, $dVueErreur);
        if ($dVueErreur !== []) 
        {
            $login = "";
        }

        $dVueErreur = self::validate_password($password, $dVueErreur);
        if ($dVueErreur !== []) 
        {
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

    static function validate_password(string $password, $dVueErreur): array
    {

        if (!isset($password) || $password === "") 
        {
            $dVueErreur[] = "Pas de password";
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

    static function validate_email(string $email, array $dVueErreur) : array
    {
        if (!isset($email) || $email == "") 
        {
            $dVueErreur[] = "pas de email";
            return $dVueErreur;
        }

        if ($email !== filter_var($email, FILTER_VALIDATE_EMAIL)) 
        {
            $dVueErreur[] = "mauvais format pour email";
        }
        return $dVueErreur;
    }

    static function validate_var(string $var, array $dVueErreur) : array
    {
        if (!isset($var) || $var == "") 
        {
            $dVueErreur[] = "information manquante";
            return $dVueErreur;
        }

        if ($var !== filter_var($var, FILTER_SANITIZE_FULL_SPECIAL_CHARS)) 
        {
            $dVueErreur[] = "tentative d'injection de code (attaque sécurité)";
        }

        return $dVueErreur;
    }

    static function validate_update_var(string $var, array $dVueErreur) : array
    { 
        if ($var !== filter_var($var, FILTER_SANITIZE_FULL_SPECIAL_CHARS)) 
        {
            $dVueErreur[] = "tentative d'injection de code (attaque sécurité)";
        }

        return $dVueErreur;
    }

    static function validate_update_email(string $email, array $dVueErreur) : array
    { 
        if ($email !== filter_var($email, FILTER_VALIDATE_EMAIL)) 
        {
            $dVueErreur[] = "mauvais format pour email";
        }

        return $dVueErreur;
    }

    static function validate_update_password(string $password, array $dVueErreur) : array
    { 
        $options = [
            'options' => [
                // Au moins 8 caractères, au moins une lettre et un chiffre
                'regexp' => '/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d!@#$%^&*()_+={}\[\]|:;"<>,.?\/~`-]{8,}$/']
        ];

        if (!filter_var($password, FILTER_VALIDATE_REGEXP, $options)) 
        {
            $dVueErreur[] = "Le mot de passe doit contenir au moins 8 caractères, incluant des lettres et des chiffres.";
        }
        return $dVueErreur;
    }

    static function validate_update(array $params, string &$password, string &$email, array &$dVueErreur) : array
    {
        try
        {
            foreach($params as $key => $value)
            {
                $dVueErreur = self::validate_update_var($value, $dVueErreur);
            }

            $dVueErreur = self::validate_update_password($password, $dVueErreur);
            $dVueErreur = self::validate_update_email($email, $dVueErreur);

            if (!empty($dVueErreur)) {
                throw new Exception(implode(', ', $dVueErreur));
            }
            
            $params["password_hash"] = self::hash_password($password);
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