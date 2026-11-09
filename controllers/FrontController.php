<?php

declare(strict_types=1);

namespace controllers;

use controllers\AdminController;
use controllers\ErrorController;
use controllers\UserController;
use controllers\VisitorController;
use models\role\Admin;
use models\role\User;

class FrontController
{
    private array|false $match;

    public function __construct()
    {
        global $router, $action, $params;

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
            ErrorController::render(404, "Page not found");
        }

        // $res holds the requested role, the requested action, the parameter names and a possible routing error
        $res = $this->match["target"];

        if(isset($res['error'])) {
            error_log($res['error']);
            ErrorController::render(500, "Internal server error");
        }

        /* EXPLANATION: role
            Defined by the route   => a role is requested
            Otherwise, from session => the user is already logged in
            Otherwise, 'visitor'   => the user is not logged in
        */
        $role = isset($res['role']) ? $res['role'] : ( isset($_SESSION['role']) ? $_SESSION['role'] : 'visitor' );

        /* EXPLANATION: action
            Taken from the URL first, then from the route target.
            NULL means the default action of the controller.
        */
        $action = isset($this->match['params']['action']) ?  $this->match['params']['action'] : ( isset($res['action']) ? $res['action'] : NULL );

        /* EXPLANATION: params
            $res['paramsName'] lists the parameter names to read from the route.
            A parameter missing from the URL is set to NULL.
        */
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
                    ErrorController::render(404, "The requested action isn't valid");
                }

                if (!Admin::isAdmin()) {
                    ErrorController::render(403, "You don't have permission to access this page");
                }

                if ($action === NULL || in_array($action, $actionAdmin, true)) {
                    $adminController = new AdminController();
                }
                else {
                    $userController = new UserController();
                }
                break;

            case "user":
                if ($action !== NULL && !in_array($action, $actionUser, true)) {
                    ErrorController::render(404, "The requested action isn't valid");
                }

                if (!User::isUser()) {
                    ErrorController::render(403, "You don't have permission to access this page");
                }

                $userController = new UserController();
                break;

            case "visitor":
                if ($action !== NULL && !in_array($action, $actionVisitor, true)) {
                    ErrorController::render(404, "The requested action isn't valid");
                }

                // A logged in account is sent to the default page of its role
                if (User::isUser()) {
                    $action = NULL;

                    if (Admin::isAdmin()) {
                        $adminController = new AdminController();
                    }
                    else {
                        $userController = new UserController();
                    }
                }
                else {
                    $visitorController = new VisitorController();
                }
                break;

            default:
                error_log("Server routing system error: unknown role '$role'");
                ErrorController::render(500, "Internal server error");
        }
    }
}

?>
