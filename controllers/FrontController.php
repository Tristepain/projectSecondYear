<?php

declare(strict_types=1);

namespace controllers;

use models\role\Admin;
use models\role\User;
use controllers\ErrorMaker;
use controllers\AdminController;
use controllers\UserController;
use controllers\VisitorController;

class FrontController
{
    private array|false $match;

    public function __construct()
    {
        global $router, $action, $params, $twig;

        // Available actions for each role
        $actionAdmin = AdminController::getActions();
        $actionUser = UserController::getActions();
        $actionVisitor = VisitorController::getActions();

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->match = $router->match();

        // No matching route means the URL is incorrect
        if(!$this->match) {
            ErrorMaker::render(404, "Page not found");
        }

        // $res holds the requested action and the parameter names
        $res = $this->match["target"];

        // Defined by the session if the user is already logged in. Otherwise, 'visitor' if the user is not logged in.
        $role = isset($_SESSION['role']) ? $_SESSION['role'] : 'visitor';

        // Lets every view hide the administration links from non-admin accounts
        $twig->addGlobal('isAdmin', $role === 'admin');

        // Name and unread notifications of the logged in account
        $currentUser = null;
        $notifications = [];
        if (isset($_SESSION['accountId'])) {
            $user = new User();
            $currentUser = $user->getAccountName((int) $_SESSION['accountId']);
            $notifications = $user->getNotifications((int) $_SESSION['accountId']);
        }
        $twig->addGlobal('currentUser', $currentUser);
        $twig->addGlobal('notifications', $notifications);

        // Taken from the URL first, then from the route target.
        $action = isset($this->match['params']['action']) ?  $this->match['params']['action'] : ( isset($res['action']) ? $res['action'] : NULL );

        // $res['paramsName'] lists the parameter names to read from the route.
        $params = array();

        if(isset( $res['paramsName'])) {
            foreach($res['paramsName'] as $i) {
                $params[$i] = isset($this->match['params'][$i]) ? $this->match['params'][$i] : NULL ;
            }
        }

        switch($role) {
            case "admin":
                // An admin can run every admin and user action, NULL runs the admin default action
                if ($action !== NULL && !in_array($action, $actionAdmin, true) && !in_array($action, $actionUser, true)) {
                    ErrorMaker::render(404, "The requested action isn't valid");
                }

                if (!Admin::isAdmin()) {
                    ErrorMaker::render(403, "You don't have permission to access this page");
                }

                if (in_array($action, $actionAdmin, true)) {
                    $adminController = new AdminController();
                }
                else {
                    $userController = new UserController();
                }
                break;

            case "user":
                if ($action !== NULL && !in_array($action, $actionUser, true)) {
                    ErrorMaker::render(404, "The requested action isn't valid");
                }

                if (!User::isUser()) {
                    ErrorMaker::render(403, "You don't have permission to access this page");
                }

                $userController = new UserController();
                break;

            case "visitor":
                if ($action !== NULL && !in_array($action, $actionVisitor, true)) {
                    ErrorMaker::render(404, "The requested action isn't valid");
                }

                // A logged in account is sent to the default page of its role
                if (User::isUser()) {
                    $action = NULL;
                    $userController = new UserController();
                }
                else {
                    $visitorController = new VisitorController();
                }
                break;

            default:
                error_log("Server routing system error: unknown role '$role'");
                ErrorMaker::render(500, "Internal server error");
        }
    }
}
