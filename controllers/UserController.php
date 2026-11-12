<?php

declare(strict_types=1);

namespace controllers;

use models\role\User;
use config\Validation;

final class UserController
{
    public static function getActions(): array
    {
        return [
            // Navigation
            'view-reservation',
            'view-room',
            'view-calendar',
            'view-event',
            'view-my-account',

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
            'read-notification',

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
        global $action;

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

                case 'view-my-account':
                    $this->viewMyAccount();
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

                case 'read-notification':
                    $this->readNotification();
                    break;

                // Authentication
                case 'logout':
                    $this->logout();
                    break;

                default:
                    ErrorMaker::render(404, "The requested action isn't valid");
            }

        } catch (\Throwable $e) {
            ErrorMaker::renderException($e);
        }
    }

    // Navigation

    private function viewReservation()
    {
        global $twig;

        echo $twig->render('reservations.html');
    }

    private function viewRoom()
    {
        global $twig;

        echo $twig->render('room-view.html', ['rooms' => []]);
    }

    private function viewCalendar()
    {
        global $twig;

        echo $twig->render('calendar.html');
    }

    private function viewEvent()
    {
        global $twig;

        echo $twig->render('events.html', ['tournaments' => [], 'assemblies' => []]);
    }

    private function viewMyAccount()
    {
        global $twig;

        echo $twig->render('profile.html');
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

    // Account

    private function updateMyAccount()
    {
        global $errors;
        
        $user = new User();

        $paramsA = Validation::validate_update($_REQUEST["password"],$_REQUEST["email"]);
        $result = $this->user->update($paramsA);

        $twig->render('profile.html');
    }

    private function deleteMyAccount()
    {
        global $twig;

        $user = new User();

        if (!isset($_SESSION['user'])) {
            $twig->render('login.html');
        }
        else {
            $result = $this->user->delete($_SESSION['user']->getId());

            if (!$result) {
                throw new PDOException("La requete en base de donnée a échouée",500);
            }

            $twig->render('register.html');
        }
    }

    // Notification

    private function readNotification()
    {
    }

    // Authentication

    private function logout()
    {
        $user = new User();

        $user->logout();

        $twig->render('login.html');
    }
}

?>
