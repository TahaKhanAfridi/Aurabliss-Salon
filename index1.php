<?php
require_once 'dbconnect.php';
require_once 'inventory.php';
require_once 'auth.php';

// Protect the entire admin area
requireLogin();           // redirects to login.php if not logged in
// requireAdmin();        // uncomment if ONLY admins should enter (optional)

$current_page = $_GET['page'] ?? 'dashboard';

// Optional: simple whitelist of allowed pages
$allowed_pages = ['dashboard', 'inventory', 'users', 'content', 'reports', 'profile', 'settings'];
if (!in_array($current_page, $allowed_pages)) {
    $current_page = 'dashboard';
}

// You can also use a switch or array→file mapping
$page_files = [
    'dashboard' => 'pages/dashboard.php',
    'inventory' => 'pages/inventory.php',
    'users'     => 'pages/users.php',
    'content'   => 'pages/content.php',
    'reports'   => 'pages/reports.php',
    // add more later
];

$page_title_map = [
    'dashboard' => 'Dashboard',
    'inventory' => 'Stock & Inventory',
    'users'     => 'User Accounts',
    'content'   => 'Content Updates',
    'reports'   => 'Reports & Analytics',
];

$page_title = $page_title_map[$current_page] ?? 'Admin Panel';
?>
