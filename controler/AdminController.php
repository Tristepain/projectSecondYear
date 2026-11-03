<?php

declare(strict_types=1);

//require_once __DIR__ . '/../dal/connection/Connection.php';
//require_once __DIR__ . '/../gateway/ReservationGateway.php';
//require_once __DIR__ . '/../model/Reservation.php';

class AdminController
{
    public static function getActions(): array
    {
        return [
            "supprimerUser",
            "ajouterUser",
            "voirUser",
            "voirReservations",
            "supprimerReservation",

            "demoAction1",
            "demoAction2Num",

            "deconnecter"
        ];
    } 

    public function __construct()
    {
        global $action, $params;

        /*
        $connection = new Connection();
        $reservationGateway = new ReservationGateway($connection);
        $modelReservation = new Reservation($reservationGateway);
        */

        $controName = "ADMIN";

        switch ($action) {

            // Actions de gestion des réservations
            case "voirReservations":
                //$reservations = $modelReservation->findAll();
                //require(__DIR__ . "/../reservations.php");

                $action = $controName . "__" . $action;
                require(__DIR__ . "/../viewDemo.php");
                break;

            case "supprimerReservation":
                /*
                $id = $_POST['id'] ?? ($_GET['id'] ?? null);
                if ($id && is_numeric($id)) {
                    $modelReservation->deleteById((int)$id);
                }
                header('Location: index.php?action=voirReservations');
                exit();
                */
                $action = $controName . "__" . $action;
                require(__DIR__ . "/../viewDemo.php");
                break;

            case "voirUser":
                $action = $controName . "__" . $action;
                require(__DIR__ . "/../viewDemo.php");
                break;

            case "deconnecter":
                $action = $controName . "__" . $action;
                require(__DIR__ . "/../viewDemo.php");
                break;

            case "supprimerUser":
                $action = $controName . "__" . $action;
                require(__DIR__ . "/../viewDemo.php");
                break;

            case "ajouterUser":
                $action = $controName . "__" . $action;
                require(__DIR__ . "/../viewDemo.php");
                break;

            case "demoAction1":
                $action = $controName . "__" . $action;
                require(__DIR__ . "/../viewDemo.php");
                break;

            case "demoAction2Num":
                $action = $controName . "__" . $action;
                require(__DIR__ . "/../viewDemo.php");
                break;

            default:
                $allactions = $this->getActions();
                $action = $controName . "__voirUser/";
                require(__DIR__ . "/../viewDemo.php");
                break;
        }
    }
}
?>