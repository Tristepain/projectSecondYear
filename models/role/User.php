<?php

declare(strict_types=1);

namespace models\role;


use models\dal\gateways\AccountGateway;

use models\dal\gateways\NotificationGateway;
use DateTimeImmutable;
use Exception;
use PDOException;
final class User
{
    public static function isUser()
    {
        global $con;
        $g = new AccountGateway($con);

        return isset($_SESSION['accountId']);
    }

    public function logout()
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION = [];
            session_destroy();
        }

        header('Location: index.php');
        exit;

    }

    public function createNotification(string $description, DateTimeImmutable $date, int $accountId): int
    {
        global $con;
        $g = new NotificationGateway($con);

        return $g->insert($description, $date, FALSE, $accountId);
    }

    public function readNotification(int $id)
    {
        global $con;
        $g = new NotificationGateway($con);

        if(!$g->read($id)) {
            throw new Exception("Notification id not found");
        }
    }

    public function delete(int $id) : bool
    {
        global $con;
        try
        {
            $g = new AccountGateway($con);
            return($g->delete($id));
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

    public function update(array $params) : bool
    {
        global $con;
        try
        {
            $paramsUser = $_SESSION['user']->toArray();
            $g = new AccountGateway($con);
            foreach($paramsUser as $key => $value)
            {
                if($value != $params[$key] && $params[$key] != "")
                {
                    $paramsUser[$key] = $params[$key];
                }
            }
            return($g->update($paramsUser));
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
