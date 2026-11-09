<?php

declare(strict_types=1);

namespace models\role;


use Exception;
use models\dal\gateways\AccountGateway;
use models\dal\objects\Account;
use PDOException;


final class Visitor
{
    private AccountGateway $accountGateway;


    public function __construct()
    {
        global $con;

        $this->accountGateway = new AccountGateway($con);
    }

    public static function isVisitor(): bool
    {
        return !(isset($_SESSION['accountId']));
    }

    public function login(string $login, string $passwordHash)
    {
        try
        {
            $result=$this->accountGateway->findAccount($login, $passwordHash);

            if($result == NULL)
                {
                    throw new PDOException("Aucun compte n'a été trouvé");
                }

            if (session_status() === PHP_SESSION_NONE) 
            {
                session_start();
            }

            if (!isset($_SESSION['user'])) 
            {
                $_SESSION['user'] = $result;
            }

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



    public function signUp(string $login, string $passwordHash, string $email)
    {
        try
        {
            if(!$this->accountGateway->isAccount($login))
            {
                $result = $this->accountGateway->createAccount($login, $passwordHash, $email);
                
                if(!$result)
                {
                    throw new PDOException("Une erreur est survenue dans la creation du compte");
                }
            }
            else
            {
            throw new PDOException("Ce compte existe deja");
            }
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
