<?php

declare(strict_types=1);

namespace controllers;

use models\role\User;
use models\dal\gateways\ReservationGateway;
use models\dal\gateways\PoolTableGateway;
use config\Validation;

final class UserController
{
    private const TOURNAMENT_FORMATS = ['direct_elimination'];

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

        $user = new User();
        $accountId = isset($_SESSION['accountId']) ? (int) $_SESSION['accountId'] : 0;

        echo $twig->render('reservations.html', [
            'myReservations' => $user->getReservations($accountId),
            'tables' => $user->getTables(),
            'preselectDate' => $_GET['date'] ?? (new \DateTimeImmutable('now'))->format('Y-m-d'),
            'preselectTable' => isset($_GET['table']) ? (int) $_GET['table'] : null,
            'error' => $_GET['error'] ?? null,
            'notifications' => $this->getNotifications(),
        ]);
    }


    private function viewRoom()
    {
        global $twig;

        echo $twig->render('room-view.html', [
            'rooms' => [],
            'notifications' => $this->getNotifications(),
        ]);
    }

    private function viewCalendar()
    {
        global $twig;

        $user = new User();

        $reservations = $user->getCalendarReservations();

        // Conversion des réservations pour le JS du calendrier :
        // chaque réservation devient un événement { date, hour, title, desc, type }.
        $events = [];
        foreach ($reservations as $r) {
            $start = new \DateTimeImmutable((string) $r['start_date']);
            $events[] = [
                'date' => $start->format('Y-m-d'),
                'hour' => (int) $start->format('G'),
                'title' => 'Table ' . ($r['table_number'] ?? '') . ' · ' . ($r['first_name'] ?? '') . ' ' . ($r['last_name'] ?? ''),
                'desc' => $start->format('H:i') . ' - ' . $start->modify('+' . (int) $r['duration'] . ' minutes')->format('H:i'),
                'type' => ((int) $r['is_tournament']) === 1 ? 'tournament' : 'reservation',
            ];
        }

        echo $twig->render('calendar.html', [
            'tables' => $user->getTables(),
            'reservations' => $reservations,
            'reservationsJson' => json_encode($events),
        ]);
    }

    private function viewEvent()
    {
        global $twig;

        echo $twig->render('events.html', [
            'tournaments' => [],
            'assemblies' => [],
            'notifications' => $this->getNotifications(),
            'currentPage' => '/user/view-event',
        ]);
    }

    private function viewMyAccount()
    {
        global $twig;

        echo $twig->render('profile.html', [
            'notifications' => $this->getNotifications(),
        ]);
    }

    // Reservation

    private function makeMyReservation()
    {
        global $con;

        $user = new User();

        $accountId = isset($_SESSION['accountId']) ? (int) $_SESSION['accountId'] : 0;

        $date = Validation::validate_var($_POST['date'] ?? '');
        $time = Validation::validate_var($_POST['time'] ?? '');
        $duration = isset($_POST['duration']) ? (int) $_POST['duration'] : 0;
        $poolTableId = isset($_POST['pool_table_id']) ? (int) $_POST['pool_table_id'] : 0;

        if ($date === null || $time === null || $duration <= 0 || $poolTableId <= 0) {
            $this->redirectWithError('Réservation invalide : date, heure, durée et table sont obligatoires.');
        }

        $startDate = new \DateTimeImmutable($date . ' ' . $time);

        try {
            $user->makeReservation($startDate, $duration, $poolTableId, $accountId);
        } catch (\Exception $e) {
            $this->redirectWithError($e->getMessage());
        }

        $this->redirectToReservations();
    }


    private function cancelMyReservation()
    {
        $user = new User();

        $accountId = isset($_SESSION['accountId']) ? (int) $_SESSION['accountId'] : 0;
        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

        if ($id > 0) {
            $user->cancelReservation($id, $accountId);
        }

        $this->redirectToReservations();
    }

    private function redirectToReservations(): void
    {
        global $basePath;
        header('Location: ' . $basePath . '/user/view-reservation');
        exit;
    }

    private function redirectWithError(string $message): void
    {
        global $basePath;
        header('Location: ' . $basePath . '/user/view-reservation?error=' . urlencode($message));
        exit;
    }

    // Report

    private function reportTableIssue() // To code
    {
    }

    // Tournament

    private function viewTournament()
    {
        global $twig;
 
        $user = new User();
 
        echo $twig->render('events.html', [
            "tournaments" => $user->getTournaments(),
            "assemblies" => $user->getGeneralAssemblies(),
            "isAdmin" => Admin::isAdmin()
        ]);
    }

   private function createTournament()
    {
        $name = Validation::validate_string($_POST['name'] ?? null, 150);
        $format = Validation::validate_choice($_POST['format'] ?? 'direct_elimination', self::TOURNAMENT_FORMATS);

        $duration = Validation::validate_positive_int($_POST['duration'] ?? null);
        $startDate = Validation::validate_date_time($_POST['date'] ?? null, $_POST['start_time'] ?? null);
        $tables = Validation::validate_positive_int_list($_POST['tables'] ?? null);
 
        if ($name === null) {
            ErrorMaker::renderError(400, "Invalid tournament name");
        }
 
        if ($format === null) {
            ErrorMaker::renderError(400, "Invalid tournament format");
        }
 
        if ($duration === null) {
            ErrorMaker::renderError(400, "Invalid tournament duration");
        }
 
        if ($startDate === null) {
            ErrorMaker::renderError(400, "Invalid tournament date");
        }
 
        if ($tables === null) {
            ErrorMaker::renderError(400, "A tournament needs at least one table");
        }
 
        $user = new User();
        $user->createTournament($name, $format, $startDate, $duration);
 
        $this->redirectToTournaments();
    }

        private function redirectToTournaments()
    {
        global $basePath;
 
        header('Location: ' . $basePath . '/user/view-tournament');
        exit;
    }


    private function cancelMyTournament() // To code
    {
    }

    // Account

    private function updateMyAccount()
    {
        global $errors;

        $user = new User();

        $paramsA = Validation::validate_update($_REQUEST["password"],$_REQUEST["email"]);
        $result = $this->user->updateAccount($paramsA);

        echo $twig->render('profile.html');
    }

    private function deleteMyAccount()
    {
        global $twig;

        $user = new User();

        if (!isset($_SESSION['user'])) {
            echo $twig->render('login.html');
        }
        else {
            $result = $this->user->deleteAccount($_SESSION['user']->getId());

            if (!$result) {
                throw new PDOException("La requete en base de donnée a échouée",500);
            }

            echo $twig->render('register.html');
        }
    }

    // Notification

    private function readNotification() // To code
    {
        global $basePath, $router;

        $user = new User();

        $user->readNotification($_SESSION['accountId']);

        // Go back to the page
        $page = trim((string) filter_input(INPUT_POST, 'redirect'));

        // Only a page of this application is accepted (the same of route)
        $isValidPage = preg_match('#^/(admin|user)/[a-z0-9]+(?:-[a-z0-9]+)*$#', $page) === 1
            && $router->match($basePath . $page, 'GET') !== false;

        header('Location: ' . $basePath . ($isValidPage ? $page : '/'));
        exit;
    }

    /**
     * Get the unread notifications of the logged in account, displayed in the notifications panel.
     *
     * @return array The unread notifications of the account.
     */
    private function getNotifications(): array
    {
        $user = new User();

        return $user->getNotifications($_SESSION['accountId']);
    }

    // Authentication

    private function logout()
    {
        global $basePath;

        $user = new User();

        $user->logout();

        header('Location: ' . $basePath . '/visitor/view-login');
        exit;
    }
}

?>
