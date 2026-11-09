<?php

declare(strict_types=1);

namespace controllers;

use models\role\Admin;
use models\role\User;

use config\Validation;
use PDOException;
use Exception;

final class UserController
{
    private User $modelUser = new User();

    public static function getActions(): array
    {
        return [
            // Navigation
            'view-reservation',
            'view-room',
            'view-calendar',
            'view-event',
            'view-profile',

            // Reservation
            'make-my-reservation',
            'cancel-my-reservation',

            // Report
            'report-table-issue',

            // Tournament
            'create-my-tournament',
            'cancel-my-tournament',

            // Account
            'update-my-account',
            'delete-my-account',

            // Notification
            'delete-notification',

            // Authentification
            'logout',
        ];
    }

    public static function defaultAction(): string
    {
        return 'view-room';
    }


    public function __construct()
    {
        global $action, $errors;

        $errors = $errors ?? [];

        if ($action === null || $action === '') {
            $action = self::defaultAction();

        }

        try {
            switch ($action) {

                // Navigation
                case 'view-reservation':
                    $this->viewReservation();
                    break;

                case 'view-room':
                    $this->viewRoom();
                    break;

                case 'view-calendar':
                    $this->viewCalendar();
                    break;

                case 'view-event':
                    $this->viewEvent();
                    break;

                case 'view-profile':
                    $this->viewProfile();
                    break;

                // Reservation
                case 'make-my-reservation':
                    $this->makeMyReservation();
                    break;

                case 'cancel-my-reservation':
                    $this->cancelMyReservation();
                    break;

                // Report
                case 'report-table-issue':
                    $this->reportTableIssue();
                    break;

                // Tournament
                case 'create-my-tournament':
                    $this->createMyTournament();
                    break;

                case 'cancel-my-tournament':
                    $this->cancelMyTournament();
                    break;

                // Account

                case 'update-my-account':
                    $this->updateMyAccount();
                    break;

                case 'delete-my-account':
                    $this->deleteMyAccount();
                    break;

                // Notification

                case 'delete-notification':
                    $this->deleteNotification();
                    break;

                // Authentication
                case 'logout':
                    $this->logout();
                    break;

                default:
                    http_response_code(404);
                    $errors[] = "The requested action isn't valid";
                    require(__DIR__ . '/../views/error.html');
                    exit;
            }

        } catch (\Throwable $e) {
            http_response_code(500);
            error_log($e->getMessage());
            $errors[] = "Internal server error";
            require(__DIR__ . '/../views/error.html');
            exit;

        }
    }

    // Navigation

    private function viewReservation()
    {
    }

    private function viewRoom()
    {
    }

    private function viewCalendar()
    {
    }

    private function viewEvent()
    {
    }

    private function viewProfile()
    {
        global $views;
        if (!isset($_SESSION['user'])) 
        {
            require(__DIR__.$views["login"]);
        }
        else
        {
            $params=$_SESSION['user']->toArray();
            require(__DIR__.$views["profile"]);
        }
    }

    // Reservation

    private function makeMyReservation()
    {
    }

    private function cancelMyReservation()
    {
    }

    // Report

    private function reportTableIssue()
    {
    }

    // Tournament

    private function createMyTournament()
    {
    }

    private function cancelMyTournament()
    {
    }

    // Table

    private function getTableData()
    {
    }

    // Calendar

    private function viewCalendarData()
    {
    }

    // Account
    private function updateMyAccount()
    {
        global $views, $errors;
        
        {
            try
            {
                $params = Validation::validate_update([$_REQUEST["login"]],$_REQUEST["password"],$_REQUEST["email"],$errors);
                //$result = $this->modelUser->update([$_SESSION['user']->getId(), $_REQUEST["login"], Validation::hash_password($_REQUEST["password"]), $_REQUEST["email"]]);
                $result = $this->modelUser->update($params);

                require(__DIR__.$views["profile"]);
            }
            catch(PDOException $e)
            {
                $dVueErreur[] = $e;
                require(__DIR__.$views["error"]);
            }
            catch(Exception $e)
            {
                $dVueErreur[] = $e;
                require(__DIR__.$views["error"]);
            }
        }
    }

    private function deleteMyAccount()
    {
        global $views;
        if (!isset($_SESSION['user'])) 
        {
            require(__DIR__.$views["login"]);
        }
        else
        {
            try
            {
                $result = $this->modelUser->delete($_SESSION['user']->getId());
                if (!$result)
                    {
                        throw new PDOException("La requete en base de donnée a échouée",500);
                    }
                require(__DIR__.$views["signup"]);
            }
            catch(PDOException $e)
            {
                $dVueErreur[] = $e;
                require(__DIR__.$views["error"]);
            }
            catch(Exception $e)
            {
                $dVueErreur[] = $e;
                require(__DIR__.$views["error"]);
            }
        }
    }

    // Notification

    private function getNotificationData()
    {
    }

    private function readNotification()
    {
    }

    // Authentication

    private function logout()
    {
        $u = new User();

        $u->logout();

    }
}

?>
