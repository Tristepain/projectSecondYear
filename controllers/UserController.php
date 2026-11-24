<?php

declare(strict_types=1);

namespace controllers;

use models\role\Admin;
use models\role\User;
use config\Validation;
use PDOException;

final class UserController
{
    private const PLAN_PADDING = 80;
    private const PLAN_MIN_WIDTH = 640;
    private const PLAN_MIN_HEIGHT = 440;
    private const PLAN_COLUMNS = 4;
    private const PLAN_SPACING_X = 170;
    private const PLAN_SPACING_Y = 130;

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

    private function viewReservation(): void
    {
        global $twig, $errors;

        $user = new User();
        $accountId = (int) $_SESSION['accountId'];

        $preselectDate = Validation::validate_string($this->readQuery('date'), 10, '/^\d{4}-\d{2}-\d{2}$/');

        echo $twig->render('reservations.html', [
            'rooms' => $user->getRooms(),
            'myReservations' => $user->getReservations($accountId),
            'tables' => $user->getTables(),
            'preselectDate' => $preselectDate ?? (new \DateTimeImmutable('now'))->format('Y-m-d'),
            'preselectTable' => Validation::validate_int($this->readQuery('table'), 1, Validation::INT_MAX),
            'error' => $errors ?? null,
        ]);
    }

    private function viewRoom(): void
    {
        global $twig;

        $user = new User();
        $rooms = $user->getRooms();
        $tables = $user->getTables();
        $points = $user->getPoints();

        $plans = [];
        foreach ($rooms as $room) {
            $roomTables = array_filter($tables, fn(array $table): bool => (int) $table['room_id'] === $room->getId());
            $roomPoints = array_filter($points, fn(array $point): bool => (int) $point['room_id'] === $room->getId());
            $plans[$room->getId()] = $this->buildRoomPlan($roomTables, $roomPoints);
        }

        echo $twig->render('room-view.html', [
            'rooms' => $rooms,
            'plans' => $plans,
        ]);
    }

    private function viewCalendar(): void
    {
        global $twig;

        $user = new User();
        $reservations = $user->getCalendarReservations();

        // Each reservation becomes a calendar event with { roomId, date, hour, minute, duration, title, desc, type }
        $events = [];
        foreach ($reservations as $r) {
            $start = new \DateTimeImmutable((string) $r['start_date']);
            $events[] = [
                'roomId' => (int) $r['room_id'],
                'date' => $start->format('Y-m-d'),
                'hour' => (int) $start->format('G'),
                'minute' => (int) $start->format('i'),
                'duration' => (int) $r['duration'],
                'title' => 'Table ' . ($r['table_number'] ?? '') . ' · ' . ($r['first_name'] ?? '') . ' ' . ($r['last_name'] ?? ''),
                'desc' => $start->format('H:i') . ' - ' . $start->modify('+' . (int) $r['duration'] . ' minutes')->format('H:i'),
                'type' => filter_var($r['is_tournament'], FILTER_VALIDATE_BOOLEAN) ? 'tournament' : 'reservation',
            ];
        }

        // Each opening slot becomes { roomId, day (0 = Sunday), open, close } with times in minutes since midnight
        $schedules = [];
        foreach ($user->getSchedules() as $s) {
            [$openHour, $openMinute] = array_map('intval', explode(':', (string) $s['open_time']));
            [$closeHour, $closeMinute] = array_map('intval', explode(':', (string) $s['close_time']));
            $schedules[] = [
                'roomId' => (int) $s['room_id'],
                'day' => (int) $s['day_of_week'],
                'open' => $openHour * 60 + $openMinute,
                'close' => $closeHour * 60 + $closeMinute,
            ];
        }

        echo $twig->render('calendar.html', [
            'rooms' => $user->getRooms(),
            'reservationsJson' => json_encode(
                $events,
                JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR
            ),
            'schedulesJson' => json_encode($schedules, JSON_THROW_ON_ERROR),
        ]);
    }

    private function viewEvent(): void
    {
        global $twig;

        $user = new User();
        $accountId = (int) $_SESSION['accountId'];
        $isAdmin = Admin::isAdmin();

        echo $twig->render('events.html', [
            'rooms' => $user->getRooms(),
            "tournaments" => $user->getTournaments(),
            "assemblies" => $user->getUpcomingGeneralAssemblies(),
            "tables" => $user->getTables(),
            "accountId" => $accountId,
            "isAdmin" => $isAdmin,
            "canOrganizeTournaments" => $isAdmin || $user->canOrganizeTournaments($accountId),
        ]);
    }

    private function viewMyAccount()
    {
        global $twig;

        echo $twig->render('profile.html');
    }

    // Reservation

    private function makeMyReservation(): void
    {
        global $errors;

        $errors = [];
        $user = new User();
        $accountId = (int) $_SESSION['accountId'];

        $startDate = $this->readReservationStart($_POST['date'] ?? null, $_POST['time'] ?? null);
        $duration = Validation::validate_int($_POST['duration'] ?? null, 1, 24 * 60);
        $poolTableId = Validation::validate_int($_POST['pool_table_id'] ?? null, 1, Validation::INT_MAX);

        if ($startDate === null || $duration === null || $poolTableId === null) {
            $errors[] = "Réservation invalide : date, heure, durée et table sont obligatoires";
            $this->viewReservation();
            return;
        }

        try {
            $user->makeReservation($startDate, $duration, $poolTableId, $accountId);
        } catch (\DomainException $e) {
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

        // Only a page of this application is accepted
        $isValidPage = preg_match('#^/(admin|user)/[a-z0-9]+(?:-[a-z0-9]+)*$#', $page) === 1
            && $router->match($basePath . $page, 'GET') !== false;

        if (!$isValidPage) {
            redirectTo();
        }

        [, $pageController, $pageAction] = explode('/', $page);

        redirectTo($pageController, $pageAction);
    }

    // Authentication

    private function logout()
    {
        global $basePath;

        $user = new User();

        $user->logout();

        redirectTo('visitor', 'view-login');
    }

    // Rooms

    /**
     * Prepare the pool tables and the outline of a room for the SVG plan of the room view.
     *
     * @param array $tables The pool table rows of the room.
     * @param array $points The outline point rows of the room, in any order.
     *
     * @return array The `tables` (id, number, style, state, x, y), the `outline` (x, y) sorted by number,
     *               the `scale` of the table drawings and the SVG `viewBox` (x, y, width, height)
     *               that contains all of them.
     */
    private function buildRoomPlan(array $tables, array $points = []): array
    {
        $planTables = [];

        foreach (array_values($tables) as $index => $table) {
            $hasPosition = isset($table['x_position'], $table['y_position']);

            $planTables[] = [
                'id' => (int) $table['pool_table_id'],
                'number' => (int) $table['number'],
                'style' => (string) ($table['style'] ?? $table['type'] ?? ''),
                'state' => ($table['state'] ?? null) === 'out-of-service' ? 'out-of-service' : 'in-service',
                'x' => $hasPosition ? (int) $table['x_position'] : 110 + ($index % self::PLAN_COLUMNS) * self::PLAN_SPACING_X,
                'y' => $hasPosition ? (int) $table['y_position'] : 100 + intdiv($index, self::PLAN_COLUMNS) * self::PLAN_SPACING_Y,
            ];
        }

        // The outline is drawn in the order of the point numbers
        usort($points, fn(array $a, array $b): int => (int) $a['number'] <=> (int) $b['number']);
        $outline = array_map(
            fn(array $point): array => ['x' => (int) $point['x_position'], 'y' => (int) $point['y_position']],
            $points
        );

        // A polygon needs at least 3 points, otherwise the default rectangle is drawn
        if (count($outline) < 3) {
            $outline = [];
        }

        $coordinates = array_merge($planTables, $outline);

        if ($coordinates === []) {
            return [
                'tables' => [],
                'outline' => [],
                'scale' => 1,
                'viewBox' => ['x' => 0, 'y' => 0, 'width' => self::PLAN_MIN_WIDTH, 'height' => self::PLAN_MIN_HEIGHT],
            ];
        }

        $xs = array_column($coordinates, 'x');
        $ys = array_column($coordinates, 'y');

        // Large rooms are scaled down by the viewBox
        $scale = max(1, (max($xs) - min($xs)) / self::PLAN_MIN_WIDTH, (max($ys) - min($ys)) / self::PLAN_MIN_HEIGHT);
        $padding = (int) round(self::PLAN_PADDING * $scale);

        $minX = min($xs) - $padding;
        $minY = min($ys) - $padding;

        return [
            'tables' => $planTables,
            'outline' => $outline,
            'scale' => round($scale, 3),
            'viewBox' => [
                'x' => $minX,
                'y' => $minY,
                'width' => max(self::PLAN_MIN_WIDTH, max($xs) + $padding - $minX),
                'height' => max(self::PLAN_MIN_HEIGHT, max($ys) + $padding - $minY),
            ],
        ];
    }

    // Input

    /**
     * Read a query string parameter as text.
     *
     * @param string $field The name of the parameter.
     *
     * @return ?string The raw text, or `null` if the parameter is missing or is not a text.
     */
    private function readQuery(string $field): ?string
    {
        $value = filter_input(INPUT_GET, $field, FILTER_UNSAFE_RAW);

        return is_string($value) ? $value : null;
    }

    /**
     * Read the start of a reservation from the date and time fields of the form.
     *
     * @param mixed $date The date, format `Y-m-d` (HTML date input).
     * @param mixed $time The time, format `H:i` (HTML time input).
     *
     * @return ?\DateTimeImmutable The start of the reservation, or `null` if a field is missing or malformed.
     */
    private function readReservationStart(mixed $date, mixed $time): ?\DateTimeImmutable
    {
        if (!is_string($date) || !is_string($time)) {
            return null;
        }

        $value = trim($date) . ' ' . trim($time);
        $start = \DateTimeImmutable::createFromFormat('!Y-m-d H:i', $value);

        // The round trip rejects overflowing values such as 2026-02-31
        return ($start !== false && $start->format('Y-m-d H:i') === $value) ? $start : null;
    }
}
