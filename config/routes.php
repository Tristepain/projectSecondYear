<?php

declare(strict_types=1);

// HTTP methods accepted by the routes that display a page or follow a redirect
const ANY_METHOD = 'GET|POST';

// Kebab-case action names
$router->addMatchTypes(['slug' => '[a-z0-9]++(?:-[a-z0-9]++)*']);

// Default routes (do not modify)
$router->map(ANY_METHOD,'/',[]);
$router->map(ANY_METHOD,'',[]);



// ADMIN ROUTES

// View members page
$router->map(ANY_METHOD,'/admin/view-members', [
    'action' => 'view-members',
    'paramsName' => []
]);

// View account page
$router->map(ANY_METHOD,'/admin/view-account/[i:adherentId]?', [
    'action' => 'view-account',
    'paramsName' => ['adherentId']
]);

// View room management page
$router->map(ANY_METHOD,'/admin/view-room-management', [
    'action' => 'view-room-management',
    'paramsName' => []
]);

// View room editor page
$router->map(ANY_METHOD,'/admin/view-room-editor', [
    'action' => 'view-room-editor',
    'paramsName' => []
]);

// View report page
$router->map(ANY_METHOD,'/admin/view-report/[:period]', [
    'action' => 'view-report',
    'paramsName' => ['period']
]);

// View inventory page
$router->map(ANY_METHOD,'/admin/view-inventory', [
    'action' => 'view-inventory',
    'paramsName' => []
]);

// Delete reservation
$router->map('POST','/admin/delete-reservation', [
    'action' => 'delete-reservation',
    'paramsName' => []
]);

// Create room
$router->map('POST','/admin/create-room', [
    'action' => 'create-room',
    'paramsName' => []
]);

// Update room
$router->map('POST','/admin/update-room', [
    'action' => 'update-room',
    'paramsName' => []
]);

// Delete room
$router->map(ANY_METHOD, '/admin/delete-room/[i:id]?', [
    'action' => 'delete-room',
    'paramsName' => ['id']
]);

// Update report status
$router->map(ANY_METHOD,'/admin/update-report-status/[i:id]/[:status]', [
    'action' => 'update-report-status',
    'paramsName' => ['id', 'status']
]);

// Create inventory item
$router->map('POST','/admin/create-inventory-item', [
    'action' => 'create-inventory-item',
    'paramsName' => []
]);

// Update inventory item
$router->map('POST','/admin/update-inventory-item/[i:id]', [
    'action' => 'update-inventory-item',
    'paramsName' => ['id']
]);

// Delete inventory item
$router->map('POST','/admin/delete-inventory-item/[i:id]', [
    'action' => 'delete-inventory-item',
    'paramsName' => ['id']
]);

// Create tournament
$router->map('POST','/admin/create-tournament', [
    'action' => 'create-tournament',
    'paramsName' => []
]);

// Delete tournament
$router->map('POST','/admin/delete-tournament', [
    'action' => 'delete-tournament',
    'paramsName' => []
]);

// Create general assembly
$router->map('POST','/admin/create-general-assembly', [
    'action' => 'create-general-assembly',
    'paramsName' => []
]);

// Delete general assembly
$router->map('POST','/admin/delete-general-assembly', [
    'action' => 'delete-general-assembly',
    'paramsName' => []
]);

// Update membership status
$router->map('POST','/admin/update-membership-status', [
    'action' => 'update-membership-status',
    'paramsName' => []
]);

// Update permissions
$router->map('POST','/admin/update-permissions', [
    'action' => 'update-permissions',
    'paramsName' => []
]);

// Delete user account
$router->map('POST','/admin/delete-user-account', [
    'action' => 'delete-user-account',
    'paramsName' => []
]);

// Default action (last route)
$router->map(ANY_METHOD,'/admin/[slug:action]?', [
    'action' => NULL,
    'paramsName' => []
]);



// USER ROUTES

// View reservation page
$router->map(ANY_METHOD,'/user/view-reservation', [
    'action' => 'view-reservation',
    'paramsName' => []
]);

// View room page
$router->map(ANY_METHOD,'/user/view-room', [
    'action' => 'view-room',
    'paramsName' => []
]);

// View calendar page
$router->map(ANY_METHOD,'/user/view-calendar', [
    'action' => 'view-calendar',
    'paramsName' => []
]);

// View event page
$router->map(ANY_METHOD,'/user/view-event', [
    'action' => 'view-event',
    'paramsName' => []
]);

// View my account page
$router->map(ANY_METHOD,'/user/view-my-account', [
    'action' => 'view-my-account',
    'paramsName' => []
]);

// Make my reservation
$router->map('POST','/user/make-my-reservation', [
    'action' => 'make-my-reservation',
    'paramsName' => []
]);

// Cancel my reservation
$router->map('POST','/user/cancel-my-reservation', [
    'action' => 'cancel-my-reservation',
    'paramsName' => []
]);

// Report table issue
$router->map('POST','/user/report-table-issue', [
    'action' => 'report-table-issue',
    'paramsName' => []
]);

// Create my tournament
$router->map('POST','/user/create-my-tournament', [
    'action' => 'create-my-tournament',
    'paramsName' => []
]);

// Cancel my tournament
$router->map('POST','/user/cancel-my-tournament', [
    'action' => 'cancel-my-tournament',
    'paramsName' => []
]);

// Update my account
$router->map('POST','/user/update-my-account', [
    'action' => 'update-my-account',
    'paramsName' => []
]);

// Delete my account
$router->map('POST','/user/delete-my-account', [
    'action' => 'delete-my-account',
    'paramsName' => []
]);

// Read notification
$router->map('POST','/user/read-notification', [
    'action' => 'read-notification',
    'paramsName' => []
]);

// Logout
$router->map(ANY_METHOD,'/user/logout', [
    'action' => 'logout',
    'paramsName' => []
]);

// Default action (last route)
$router->map(ANY_METHOD,'/user/[slug:action]?', [
    'action' => NULL,
    'paramsName' => []
]);



// VISITOR ROUTES

// View login page
$router->map(ANY_METHOD, '/visitor/view-login', [
    'action' => 'view-login',
    'paramsName' => []
]);

// View register page
$router->map(ANY_METHOD, '/visitor/view-register', [
    'action' => 'view-register',
    'paramsName' => []
]);

// View password forgotten page
$router->map(ANY_METHOD, '/visitor/view-password-forgotten', [
    'action' => 'view-password-forgotten',
    'paramsName' => []
]);

// Register
$router->map('POST', '/visitor/register', [
    'action' => 'register',
    'paramsName' => []
]);

// Login
$router->map('POST', '/visitor/login', [
    'action' => 'login',
    'paramsName' => []
]);

// Password forgotten
$router->map('POST', '/visitor/password-forgotten', [
    'action' => 'password-forgotten',
    'paramsName' => []
]);

// Default action (last route)
$router->map(ANY_METHOD,'/visitor/[slug:action]?', [
    'action' => NULL,
    'paramsName' => []
]);
