<?php

declare(strict_types=1);

// Kebab-case action names
$router->addMatchTypes(['slug' => '[a-z0-9]++(?:-[a-z0-9]++)*']);

// Default routes (do not modify)
$router->map('GET|POST','/',array());
$router->map('GET|POST','',array());


// ADMIN ROUTES

// View members page
$router->map('GET|POST','/admin/view-members', [
    'role' => 'admin',
    'action' => 'view-members',
    'paramsName' => array()
]);

// View account page
$router->map('GET|POST','/admin/view-account/[i:adherentId]?', [
    'role' => 'admin',
    'action' => 'view-account',
    'paramsName' => array('adherentId')
]);

// View room management page
$router->map('GET|POST','/admin/view-room-management', [
    'role' => 'admin',
    'action' => 'view-room-management',
    'paramsName' => array()
]);

// View report page
$router->map('GET|POST','/admin/view-report', [
    'role' => 'admin',
    'action' => 'view-report',
    'paramsName' => array()
]);

// View inventory page
$router->map('GET|POST','/admin/view-inventory', [
    'role' => 'admin',
    'action' => 'view-inventory',
    'paramsName' => array()
]);

// Delete reservation
$router->map('POST','/admin/delete-reservation', [
    'role' => 'admin',
    'action' => 'delete-reservation',
    'paramsName' => array()
]);

// Create room
$router->map('POST','/admin/create-room', [
    'role' => 'admin',
    'action' => 'create-room',
    'paramsName' => array()
]);

// Update room
$router->map('POST','/admin/update-room', [
    'role' => 'admin',
    'action' => 'update-room',
    'paramsName' => array()
]);

// Delete room
$router->map('GET|POST', '/admin/delete-room/[i:id]?', [
    'role' => 'admin',
    'action' => 'delete-room',
    'paramsName' => ['id']
]);

// Update report status
$router->map('GET|POST','/admin/update-report-status/[i:id]/[a:status]', [
    'role' => 'admin',
    'action' => 'update-report-status',
    'paramsName' => ['id', 'status']
]);

// Create inventory item
$router->map('POST','/admin/create-inventory-item', [
    'role' => 'admin',
    'action' => 'create-inventory-item',
    'paramsName' => array()
]);

// Update inventory item
$router->map('POST','/admin/update-inventory-item/[i:id]', [
    'role' => 'admin',
    'action' => 'update-inventory-item',
    'paramsName' => ['id']
]);

// Delete inventory item
$router->map('POST','/admin/delete-inventory-item/[i:id]', [
    'role' => 'admin',
    'action' => 'delete-inventory-item',
    'paramsName' => ['id']
]);

// Delete tournament
$router->map('POST','/admin/delete-tournament', [
    'role' => 'admin',
    'action' => 'delete-tournament',
    'paramsName' => array()
]);

// Create general assembly
$router->map('POST','/admin/create-general-assembly', [
    'role' => 'admin',
    'action' => 'create-general-assembly',
    'paramsName' => array()
]);

// Delete general assembly
$router->map('POST','/admin/delete-general-assembly', [
    'role' => 'admin',
    'action' => 'delete-general-assembly',
    'paramsName' => array()
]);

// Update membership status
$router->map('POST','/admin/update-membership-status', [
    'role' => 'admin',
    'action' => 'update-membership-status',
    'paramsName' => array()
]);

// Update permissions
$router->map('POST','/admin/update-permissions', [
    'role' => 'admin',
    'action' => 'update-permissions',
    'paramsName' => array()
]);

// Delete user account
$router->map('POST','/admin/delete-user-account', [
    'role' => 'admin',
    'action' => 'delete-user-account',
    'paramsName' => array()
]);

// Default action (last route)
$router->map('GET|POST','/admin/[slug:action]?', [
    'role' => 'admin',
    'action' => NULL,
    'paramsName' => array()
]);



// USER ROUTES

// View reservation page
$router->map('GET|POST','/user/view-reservation', [
    'role' => 'user',
    'action' => 'view-reservation',
    'paramsName' => array()
]);

// View room page
$router->map('GET|POST','/user/view-room', [
    'role' => 'user',
    'action' => 'view-room',
    'paramsName' => array()
]);

// View calendar page
$router->map('GET|POST','/user/view-calendar', [
    'role' => 'user',
    'action' => 'view-calendar',
    'paramsName' => array()
]);

// View event page
$router->map('GET|POST','/user/view-event', [
    'role' => 'user',
    'action' => 'view-event',
    'paramsName' => array()
]);

// View my account page
$router->map('GET|POST','/user/view-my-account', [
    'role' => 'user',
    'action' => 'view-my-account',
    'paramsName' => array()
]);

// Make my reservation
$router->map('POST','/user/make-my-reservation', [
    'role' => 'user',
    'action' => 'make-my-reservation',
    'paramsName' => array()
]);

// Cancel my reservation
$router->map('POST','/user/cancel-my-reservation', [
    'role' => 'user',
    'action' => 'cancel-my-reservation',
    'paramsName' => array()
]);

// Report table issue
$router->map('POST','/user/report-table-issue', [
    'role' => 'user',
    'action' => 'report-table-issue',
    'paramsName' => array()
]);

// Create my tournament
$router->map('POST','/user/create-my-tournament', [
    'role' => 'user',
    'action' => 'create-my-tournament',
    'paramsName' => array()
]);

// Cancel my tournament
$router->map('POST','/user/cancel-my-tournament', [
    'role' => 'user',
    'action' => 'cancel-my-tournament',
    'paramsName' => array()
]);

// Update my account
$router->map('POST','/user/update-my-account', [
    'role' => 'user',
    'action' => 'update-my-account',
    'paramsName' => array()
]);

// Delete my account
$router->map('POST','/user/delete-my-account', [
    'role' => 'user',
    'action' => 'delete-my-account',
    'paramsName' => array()
]);

// Read notification
$router->map('POST','/user/read-notification', [
    'role' => 'user',
    'action' => 'read-notification',
    'paramsName' => array()
]);

// Logout
$router->map('POST','/user/logout', [
    'role' => 'user',
    'action' => 'logout',
    'paramsName' => array()
]);

// Default action (last route)
$router->map('GET|POST','/user/[slug:action]?', [
    'role' => 'user',
    'action' => NULL,
    'paramsName' => array()
]);



// VISITOR ROUTES

// View login page
$router->map('GET|POST', '/visitor/view-login', [
    'role' => 'visitor',
    'action' => 'view-login',
    'paramsName' => array()
]);

// View register page
$router->map('GET|POST', '/visitor/view-register', [
    'role' => 'visitor',
    'action' => 'view-register',
    'paramsName' => array()
]);

// View password forgotten page
$router->map('GET|POST', '/visitor/view-password-forgotten', [
    'role' => 'visitor',
    'action' => 'view-password-forgotten',
    'paramsName' => array()
]);

// Register
$router->map('POST', '/visitor/register', [
    'role' => 'visitor',
    'action' => 'register',
    'paramsName' => array()
]);

// Login
$router->map('POST', '/visitor/login', [
    'role' => 'visitor',
    'action' => 'login',
    'paramsName' => array()
]);

// Password forgotten
$router->map('POST', '/visitor/password-forgotten', [
    'role' => 'visitor',
    'action' => 'password-forgotten',
    'paramsName' => array()
]);

// Default action (last route)
$router->map('GET|POST','/visitor/[slug:action]?', [
    'role' => 'visitor',
    'action' => NULL,
    'paramsName' => array()
]);

?>
