<?php

declare(strict_types=1);

namespace controllers;

use models\role\Admin;
use models\role\User;
use config\Validation;
use PDOException;

final class UserController
{
    /**
     * Return the user actions.
     *
     * @return array The user actions.
     */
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

    /**
     * Return the default user action.
     *
     * @return string The default user action.
     */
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
        global $twig, $errors;

        $user = new User();
        $accountId = $_SESSION['accountId'];

        echo $twig->render('reservations.html', [
            'myReservations' => $user->getReservations($accountId),
            'tables' => $user->getTables(),
            'preselectDate' => $_GET['date'] ?? (new \DateTimeImmutable('now'))->format('Y-m-d'),
            'preselectTable' => isset($_GET['table']) ? (int) $_GET['table'] : null,
            'error' => $errors ?? null,
        ]);
    }


    private function viewRoom()
    {
        global $twig;

        echo $twig->render('room-view.html', [
            'rooms' => [],
        ]);
    }

    private function viewCalendar()
    {
        global $twig;

        $user = new User();

        $reservations = $user->getCalendarReservations();

        // Chaque réservation devient un événement { date, hour, title, desc, type }.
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

        $user = new User();

        $accountId = (int) $_SESSION['accountId'];
        $isAdmin = Admin::isAdmin();

        echo $twig->render('events.html', [
            "tournaments" => $user->getTournaments(),
            "assemblies" => $user->getGeneralAssemblies(),
            "tables" => $user->getTables(),
            "accountId" => $accountId,
            "isAdmin" => $isAdmin,
            "canOrganizeTournaments" => $isAdmin || $user->canOrganizeTournaments($accountId),
            'currentPage' => '/user/view-event',
        ]);
    }

    private function viewMyAccount()
    {
        global $twig;

        echo $twig->render('profile.html');
    }

    // Reservation

    private function makeMyReservation()
    {
        global $con, $errors;

        $user = new User();

        $accountId = $_SESSION['accountId'];

        $date = Validation::validate_var($_POST['date'] ?? '');
        $time = Validation::validate_var($_POST['time'] ?? '');
        $duration = isset($_POST['duration']) ? (int) $_POST['duration'] : 0;
        $poolTableId = isset($_POST['pool_table_id']) ? (int) $_POST['pool_table_id'] : 0;

        if ($date === null || $time === null || $duration <= 0 || $poolTableId <= 0) {
            $errors[] = "Réservation invalide : date, heure, durée et table sont obligatoires";
        }

        $startDate = new \DateTimeImmutable($date . ' ' . $time);

        try {
            $user->makeReservation($startDate, $duration, $poolTableId, $accountId);
        } catch (\Exception $e) {
            $errors[] = $e->getMessage();
        }

        $this->viewReservation();
    }

    private function cancelMyReservation()
    {
        $user = new User();

        $accountId = $_SESSION['accountId'];

        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

        if ($id > 0) {
            $user->cancelReservation($id, $accountId);
        }

        redirectTo('user', 'view-reservation');
    }

    // Report

    private function reportTableIssue()
    {
        // To code
    }

    // Tournament

    /**
     * Create a tournament organized by the logged in member, then go back to the events page.
     */
    private function createMyTournament(): void
    {
        $form = Validation::validate_tournament_form($_POST);

        if ($form === null) {
            ErrorMaker::render(400, "Invalid tournament data");
        }

        $user = new User();

        try {
            $user->createMyTournament(
                (int) $_SESSION['accountId'],
                $form['startDate'],
                $form['duration'],
                $form['poolTableIds']
            );
        } catch (\DomainException $e) {
            ErrorMaker::render($e->getCode(), $e->getMessage());
        }

        redirectTo('user', 'view-event');
    }

    /**
     * Cancel a tournament organized by the logged in member, then go back to the events page.
     */
    private function cancelMyTournament(): void
    {
        $id = Validation::validate_int($_POST['id'] ?? null, 1);

        if ($id === null) {
            ErrorMaker::render(400, "Invalid or missing tournament ID");
        }

        $user = new User();

        try {
            $user->cancelMyTournament((int) $_SESSION['accountId'], $id);
        } catch (\DomainException $e) {
            ErrorMaker::render($e->getCode(), $e->getMessage());
        }

        redirectTo('user', 'view-event');
    }

    // Account

    private function updateMyAccount()
    {
        global $errors;

        $user = new User();

        $paramsA = Validation::validate_update($_REQUEST["password"],$_REQUEST["email"]);
        $result = $this->user->updateAccount($paramsA);

        redirectTo('user', 'view-profile');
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

            redirectTo('user', '');
        }
    }

    // Notification

    private function readNotification()
    {
        global $basePath, $router;

        $user = new User();

        $user->readNotification($_SESSION['accountId']);

        // Go back to the page
        $page = trim((string) filter_input(INPUT_POST, 'redirect'));

        // Only a page of this application is accepted (the same of route)
        $isValidPage = preg_match('#^/(admin|user)/[a-z0-9]+(?:-[a-z0-9]+)*$#', $page) === 1
            && $router->match($basePath . $page, 'GET') !== false;

        redirectTo('user', $isValidPage ? $page : '');
    }

    // Authentication

    private function logout()
    {
        global $basePath;

        $user = new User();

        $user->logout();

        redirectTo('user', 'view-login');
    }
}
