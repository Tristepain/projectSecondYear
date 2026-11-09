<?php

declare(strict_types=1);

namespace models\role;


use models\dal\gateways\AccountGateway;


final class Admin
{
    public static function isAdmin()
    {

        $g = new AccountGateway();

        return $g->isAdmin($_SESSION['accountId']);

    }

    private function deleteUserAccount(int $id)
    {
        try
        {
            $g = new AccountGateway();

            if ($id !== null) 
            {
                $g->deleteAccount($id);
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
