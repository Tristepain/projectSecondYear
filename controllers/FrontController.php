<?php

declare(strict_types=1);

namespace controllers;

use models\role\Admin;
use models\role\User;
use Twig\Environment;

class FrontController
{
    private array|false $match;

    public function __construct()
    {
        global $router, $action, $params, $twig;

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // $target holds the requested action and the parameter names
        $target = $this->findRouteTarget($router);

        // Defined by the session if the user is already logged in. Otherwise, 'visitor' if the user is not logged in.
        $role = (string) ($_SESSION['role'] ?? 'visitor');

        $this->shareSessionWithViews($twig, $role);

        // Taken from the URL first, then from the route target.
        $action = $this->match['params']['action'] ?? $target['action'] ?? null;
        $params = $this->readRouteParams($target);

        $this->dispatch($role, $action);
    }

    /**
     * Match the current URL with a route.
     *
     * @param \AltoRouter $router It is the router that knows every route.
     *
     * @return array The target of the matched route.
     */
    private function findRouteTarget(\AltoRouter $router): array
    {
        $this->match = $router->match();

        // No matching route means the URL is incorrect
        if (!$this->match) {
            ErrorMaker::render(404, "Page not found");
        }

        return $this->match['target'];
    }

    /**
     * Read the parameters listed by the route target from the matched URL.
     *
     * @param array $target It is the target of the matched route, `paramsName` lists the parameter names.
     *
     * @return array The parameters, `null` when a parameter is not in the URL.
     */
    private function readRouteParams(array $target): array
    {
        $params = [];

        foreach ($target['paramsName'] ?? [] as $name) {
            $params[$name] = $this->match['params'][$name] ?? null;
        }

        return $params;
    }

    /**
     * Give every view the role and the unread notifications of the logged in account.
     *
     * @param Environment $twig It is the template engine.
     * @param string $role It is the role of the current user.
     */
    private function shareSessionWithViews(Environment $twig, string $role): void
    {
        $currentUser = null;
        $notifications = [];

        if (isset($_SESSION['accountId'])) {
            $accountId = (int) $_SESSION['accountId'];
            $user = new User();

            $currentUser = $user->getAccountName($accountId);
            $notifications = $user->getNotifications($accountId);
        }

        // Lets every view hide the administration links from non-admin accounts
        $twig->addGlobal('isAdmin', $role === 'admin');
        $twig->addGlobal('currentUser', $currentUser);
        $twig->addGlobal('notifications', $notifications);
    }

    /**
     * Run the controller that matches the role of the current user.
     *
     * @param string $role It is the role of the current user.
     * @param string|null $action It is the requested action, `null` for the default action of the role.
     */
    private function dispatch(string $role, ?string $action): void
    {
        match ($role) {
            'admin'   => $this->dispatchAdmin($action),
            'user'    => $this->dispatchUser($action),
            'visitor' => $this->dispatchVisitor($action),
            default   => $this->failUnknownRole($role),
        };
    }

    private function dispatchAdmin(?string $action): void
    {
        $adminActions = AdminController::getActions();

        // An admin can run every admin and user action
        $this->requireValidAction($action, [...$adminActions, ...UserController::getActions()]);
        $this->requirePermission(Admin::isAdmin());

        if (in_array($action, $adminActions, true)) {
            new AdminController();
        } else {
            new UserController();
        }
    }

    private function dispatchUser(?string $action): void
    {
        $this->requirePermission(!in_array($action, AdminController::getActions(), true));
        $this->requireValidAction($action, UserController::getActions());
        $this->requirePermission(User::isUser());

        new UserController();
    }

    private function dispatchVisitor(?string $action): void
    {
        if (in_array($action, [...UserController::getActions(), ...AdminController::getActions()], true)) {
            redirectTo('visitor', 'view-login');
        }

        $this->requireValidAction($action, VisitorController::getActions());

        // A logged in account is sent to the default page of its role
        if (User::isUser()) {
            $GLOBALS['action'] = null;
            new UserController();
        } else {
            new VisitorController();
        }
    }

    private function failUnknownRole(string $role): never
    {
        error_log("Server routing system error: unknown role '$role'");
        ErrorMaker::render(500, "Internal server error");
    }

    /**
     * Stop with a 404 error if the action is not one of the allowed actions.
     * A `null` action is always valid, it runs the default action.
     *
     * @param string|null $action It is the requested action.
     * @param array $allowedActions They are the actions that the current role can run.
     */
    private function requireValidAction(?string $action, array $allowedActions): void
    {
        if ($action !== null && !in_array($action, $allowedActions, true)) {
            ErrorMaker::render(404, "The requested action isn't valid");
        }
    }

    /**
     * Stop with a 403 error if the current user does not have the permission.
     *
     * @param bool $hasPermission It is `true` when the current user can access the page.
     */
    private function requirePermission(bool $hasPermission): void
    {
        if (!$hasPermission) {
            ErrorMaker::render(403, "You don't have permission to access this page");
        }
    }
}
